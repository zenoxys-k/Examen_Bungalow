<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/outil.php';

use Bungalows\Base;
use Bungalows\Controle;

$db = Base::enMemoire();
$seed = file_get_contents(__DIR__ . '/../seed.sql');
if ($seed === false) {
    throw new RuntimeException('Impossible de lire seed.sql.');
}
$db->exec($seed);

$jour = '2026-12-18';
$demande = [
    'id_bungalow' => 2,
    'nom_client' => 'Test',
    'email' => 'test@exemple.mg',
    'arrivee' => '2027-12-24',
    'depart' => '2027-12-27',
    'adultes' => 2,
    'enfants' => 0,
];

controle(
    'minimum de cinq nuits à Noël',
    ['Séjour minimal : 5 nuits pour cette période.'],
    Controle::erreurs($db, $demande, $jour)
);

$demande['arrivee'] = '2027-07-14';
$demande['depart'] = '2027-07-16';
controle(
    'minimum de trois nuits en haute saison',
    ['Séjour minimal : 3 nuits pour cette période.'],
    Controle::erreurs($db, $demande, $jour)
);

$demande['arrivee'] = '2027-12-20';
$demande['depart'] = '2027-12-23';
controle(
    'séjour de trois nuits en haute saison accepté',
    [],
    Controle::erreurs($db, $demande, $jour)
);

$demande['arrivee'] = '2027-03-02';
$demande['depart'] = '2027-03-03';
controle(
    'fermeture en basse saison : refus d’occupation uniquement',
    ['Le bungalow est occupé ou fermé sur cette période.'],
    Controle::erreurs($db, $demande, $jour)
);

$ajouterFermeture = $db->prepare(
    'INSERT INTO fermeture (id_bungalow, debut, fin, motif)
     VALUES (:id_bungalow, :debut, :fin, :motif)'
);
$ajouterFermeture->execute([
    'id_bungalow' => 2,
    'debut' => '2027-07-15',
    'fin' => '2027-07-16',
    'motif' => 'Fermeture de test',
]);

$demande['arrivee'] = '2027-07-15';
$demande['depart'] = '2027-07-16';
controle(
    'haute saison et fermeture : deux refus',
    [
        'Séjour minimal : 3 nuits pour cette période.',
        'Le bungalow est occupé ou fermé sur cette période.',
    ],
    Controle::erreurs($db, $demande, $jour)
);

$demande['arrivee'] = '2027-02-30';
$demande['depart'] = '2027-03-04';
controle(
    'demande invalide : seuls les refus de validation',
    ["La date d'arrivée n'est pas une date valide (AAAA-MM-JJ)."],
    Controle::erreurs($db, $demande, $jour)
);

bilan();
