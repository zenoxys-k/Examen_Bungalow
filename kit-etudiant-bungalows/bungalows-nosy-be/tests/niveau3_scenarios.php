<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/outil.php';

use Bungalows\Annulation;
use Bungalows\Base;
use Bungalows\Remise;
use Bungalows\Reservation;

$db = Base::enMemoire();
$seed = file_get_contents(__DIR__ . '/../seed.sql');
if ($seed === false) {
    throw new RuntimeException('Impossible de lire seed.sql.');
}
$db->exec($seed);

$jour = '2026-12-18';
$demande = [
    'id_bungalow' => 2,
    'nom_client' => 'Client Inconnu',
    'email' => 'inconnu@exemple.mg',
    'arrivee' => '2027-08-10',
    'depart' => '2027-08-15',
    'adultes' => 2,
    'enfants' => 0,
];

// Scénario 1 : le premier séjour disponible de Vanille est accepté.
$premiere = Reservation::reserver($db, $demande, $jour);
controle('première réservation acceptée', true, $premiere['ok']);

// Scénario 2 : la même période confirmée bloque une seconde demande.
$seconde = Reservation::reserver($db, $demande, $jour);
controle('seconde réservation refusée car occupée', false, $seconde['ok']);

// Scénario 3 : l’annulation à 13 jours applique 70 %, rembourse zéro et conserve la ligne.
$annulation = Annulation::annuler($db, (int) $premiere['id'], '2027-07-28');
controle('annulation acceptée', true, $annulation['ok']);
$ligneAnnulee = $db->prepare(
    'SELECT statut, penalite, remboursement FROM reservation WHERE id = :id'
);
$ligneAnnulee->execute([':id' => $premiere['id']]);
$annulee = $ligneAnnulee->fetch();
controle('pénalité de 70 % enregistrée', 1020600, (int) $annulee['penalite']);
controle('remboursement nul enregistré', 0, (int) $annulee['remboursement']);
controle('ligne conservée avec statut annulé', 'ANNULEE', $annulee['statut']);

// Scénario 4 : l’annulation libère les mêmes dates pour une nouvelle réservation.
$recreation = Reservation::reserver($db, $demande, '2027-07-28');
controle('même séjour accepté après annulation', true, $recreation['ok']);

// Scénario 5 : les deux séjours terminés de Rakoto donnent 5 % de fidélité.
controle('fidélité Rakoto avant annulation', 5, Remise::fidelite($db, 'rakoto@exemple.mg', $jour));

// Scénario 5 suite : une réservation terminée annulée ne compte plus, et le séjour futur reste exclu.
$sejourTermine = $db->prepare(
    "SELECT id FROM reservation
     WHERE email = :email AND arrivee = :arrivee AND statut = 'CONFIRMEE'"
);
$sejourTermine->execute([
    ':email' => 'rakoto@exemple.mg',
    ':arrivee' => '2026-03-02',
]);
$idTermine = (int) $sejourTermine->fetchColumn();
$annulerDirectement = $db->prepare("UPDATE reservation SET statut = 'ANNULEE' WHERE id = :id");
$annulerDirectement->execute([':id' => $idTermine]);
controle('fidélité Rakoto après annulation directe', 0, Remise::fidelite($db, 'rakoto@exemple.mg', $jour));

bilan();
