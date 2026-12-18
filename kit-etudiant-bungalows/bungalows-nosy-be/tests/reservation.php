<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/outil.php';

use Bungalows\Base;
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

$premier = Reservation::reserver($db, $demande, $jour);
controle('première réservation acceptée', true, $premier['ok']);
controle('première réservation sans erreur', [], $premier['erreurs']);

$ligne = $db->prepare('SELECT statut, net, taxe, verse, cree_le FROM reservation WHERE id = :id');
$ligne->execute([':id' => $premier['id']]);
$enregistree = $ligne->fetch();
controle('statut enregistré', 'CONFIRMEE', $enregistree['statut']);
controle('net enregistré', 1458000, (int) $enregistree['net']);
controle('taxe enregistrée', 20000, (int) $enregistree['taxe']);
controle('acompte enregistré comme somme versée', 438000, (int) $enregistree['verse']);
controle('date de création enregistrée', $jour, $enregistree['cree_le']);

$seconde = Reservation::reserver($db, $demande, $jour);
controle('seconde réservation du même séjour refusée', false, $seconde['ok']);
controle('une seule réservation identique en base', 1, (int) $db->query(
    "SELECT COUNT(*) FROM reservation
     WHERE id_bungalow = 2 AND arrivee = '2027-08-10' AND depart = '2027-08-15'"
)->fetchColumn());

$invalide = $demande;
$invalide['adultes'] = 0;
$refus = Reservation::reserver($db, $invalide, $jour);
controle('demande sans adulte refusée', false, $refus['ok']);
controle('aucune insertion pour la demande invalide', 1, (int) $db->query(
    "SELECT COUNT(*) FROM reservation
     WHERE id_bungalow = 2 AND arrivee = '2027-08-10' AND depart = '2027-08-15'"
)->fetchColumn());
controle('transaction fermée après refus', false, $db->inTransaction());

$nouvelleDemande = [
    'id_bungalow' => 1,
    'nom_client' => 'Autre Client',
    'email' => 'autre@exemple.mg',
    'arrivee' => '2027-01-20',
    'depart' => '2027-01-22',
    'adultes' => 2,
    'enfants' => 0,
];
$apresEchec = Reservation::reserver($db, $nouvelleDemande, $jour);
controle('nouvelle réservation acceptée après un échec', true, $apresEchec['ok']);

bilan();
