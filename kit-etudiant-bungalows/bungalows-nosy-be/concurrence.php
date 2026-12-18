<?php
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Bungalows\Disponibilite;
use Bungalows\Reservation;

$fichier = sys_get_temp_dir() . '/concurrence.sqlite';
if (file_exists($fichier)) {
    unlink($fichier);
}

$schema = file_get_contents(__DIR__ . '/schema.sql');
$seed = file_get_contents(__DIR__ . '/seed.sql');
if ($schema === false || $seed === false) {
    throw new RuntimeException('Impossible de lire schema.sql ou seed.sql.');
}

$preparation = new PDO('sqlite:' . $fichier);
$preparation->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$preparation->exec($schema);
$preparation->exec($seed);
unset($preparation);

// R15 : chaque client de test utilise une connexion configurée pour refuser immédiatement un verrou.
function ouvrirConnexion(string $fichier): PDO
{
    $db = new PDO('sqlite:' . $fichier);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $db->exec('PRAGMA busy_timeout = 0');

    return $db;
}

// Affiche le résultat d'une vérification du scénario.
function verifier(string $nom, mixed $attendu, mixed $obtenu): void
{
    global $total, $echecs;

    $total++;
    $ok = $attendu === $obtenu;
    if (!$ok) {
        $echecs++;
    }
    printf("%s - %s\n", $ok ? 'OK' : 'ÉCHEC', $nom);
}

// R15 : insère directement une réservation confirmée pour simuler un client.
function insererReservation(PDO $db, string $nom): int
{
    $requete = $db->prepare(
        "INSERT INTO reservation
            (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
             statut, net, taxe, verse, cree_le)
         VALUES
            (:id_bungalow, :nom_client, :email, :arrivee, :depart, :adultes, :enfants,
             'CONFIRMEE', :net, :taxe, :verse, :cree_le)"
    );
    $requete->execute([
        ':id_bungalow' => 2,
        ':nom_client' => $nom,
        ':email' => strtolower(str_replace(' ', '.', $nom)) . '@exemple.mg',
        ':arrivee' => '2027-08-10',
        ':depart' => '2027-08-15',
        ':adultes' => 2,
        ':enfants' => 0,
        ':net' => 100000,
        ':taxe' => 10000,
        ':verse' => 30000,
        ':cree_le' => '2026-12-18',
    ]);

    return (int) $db->lastInsertId();
}

// R2 : compte les réservations confirmées sur la période testée.
function compterReservations(PDO $db): int
{
    $requete = $db->prepare(
        "SELECT COUNT(*) FROM reservation
         WHERE id_bungalow = :id_bungalow
           AND arrivee = :arrivee AND depart = :depart
           AND statut = 'CONFIRMEE'"
    );
    $requete->execute([
        ':id_bungalow' => 2,
        ':arrivee' => '2027-08-10',
        ':depart' => '2027-08-15',
    ]);

    return (int) $requete->fetchColumn();
}

$total = 0;
$echecs = 0;
$c1 = ouvrirConnexion($fichier);
$c2 = ouvrirConnexion($fichier);
$demande = [
    'id_bungalow' => 2,
    'nom_client' => 'Client B',
    'email' => 'client-b@exemple.mg',
    'arrivee' => '2027-08-10',
    'depart' => '2027-08-15',
    'adultes' => 2,
    'enfants' => 0,
];

echo "(a) Sans verrou\n";
$libre1 = Disponibilite::estLibre($c1, 2, '2027-08-10', '2027-08-15');
$libre2 = Disponibilite::estLibre($c2, 2, '2027-08-10', '2027-08-15');
verifier('c1 constate que Vanille est libre', true, $libre1);
verifier('c2 constate aussi que Vanille est libre', true, $libre2);

// La séquence vérifier, vérifier, insérer, insérer laisse passer les deux demandes.
$id1 = insererReservation($c1, 'Client A');
$id2 = insererReservation($c2, 'Client B');
$nombre = compterReservations($c1);
verifier('deux réservations confirmées sont comptées', 2, $nombre);
echo "Réservations confirmées : $nombre → ";
echo $nombre === 2 ? "DOUBLE RÉSERVATION !\n" : "Résultat inattendu.\n";

$supprimer = $c1->prepare('DELETE FROM reservation WHERE id = :id');
$supprimer->execute([':id' => $id1]);
$supprimer->execute([':id' => $id2]);
verifier('les réservations du premier scénario sont supprimées', 0, compterReservations($c1));

echo "(b) Avec BEGIN IMMEDIATE\n";
$c1->exec('BEGIN IMMEDIATE');
$refusVerrou = Reservation::reserver($c2, $demande, '2026-12-18');
verifier('c2 est refusé pendant que c1 tient le verrou', false, $refusVerrou['ok']);
verifier(
    'le refus indique que le système est occupé',
    true,
    str_contains($refusVerrou['erreurs'][0], 'Le système est occupé')
);

insererReservation($c1, 'Client A');
$c1->exec('COMMIT');

$refusOccupe = Reservation::reserver($c2, $demande, '2026-12-18');
verifier('c2 est refusé après insertion de la première réservation', false, $refusOccupe['ok']);
verifier(
    'le refus indique que le bungalow est occupé',
    true,
    str_contains($refusOccupe['erreurs'][0], 'occupé')
);
$nombre = compterReservations($c1);
verifier('une seule réservation confirmée reste en base', 1, $nombre);
echo "Réservations confirmées : $nombre → ";
echo $nombre === 1 ? "Une seule réservation : protégé\n" : "Résultat inattendu.\n";

printf("Bilan : %d vérification(s), %d échec(s).\n", $total, $echecs);
echo $echecs === 0
    ? "OK - Démonstration de concurrence terminée.\n"
    : "ÉCHEC - La démonstration a rencontré un problème.\n";
exit($echecs === 0 ? 0 : 1);
