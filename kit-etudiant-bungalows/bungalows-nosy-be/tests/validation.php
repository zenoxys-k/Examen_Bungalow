<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/outil.php';

use Bungalows\Base;
use Bungalows\Validation;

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
    'arrivee' => '',
    'depart' => '',
    'adultes' => 2,
    'enfants' => 0,
];

$demande['arrivee'] = '2027-02-30';
$demande['depart'] = '2027-03-04';
controle(
    'refus d’une date d’arrivée invalide',
    ["La date d'arrivée n'est pas une date valide (AAAA-MM-JJ)."],
    Validation::verifier($db, $demande, $jour)
);

$demande['arrivee'] = '2027-2-5';
$demande['depart'] = '2027-02-08';
controle(
    'refus du format non strict',
    ["La date d'arrivée n'est pas une date valide (AAAA-MM-JJ)."],
    Validation::verifier($db, $demande, $jour)
);

$demande['arrivee'] = '2027-02-10';
$demande['depart'] = '2027-02-10';
controle(
    'refus du départ égal à l’arrivée',
    ["Le départ doit être strictement après l'arrivée."],
    Validation::verifier($db, $demande, $jour)
);

$demande['arrivee'] = '2026-12-10';
$demande['depart'] = '2026-12-12';
controle(
    'refus d’une arrivée dans le passé',
    ["L'arrivée ne peut pas être dans le passé."],
    Validation::verifier($db, $demande, $jour)
);

$demande['arrivee'] = '2026-12-18';
$demande['depart'] = '2026-12-20';
controle('arrivée le jour même acceptée', [], Validation::verifier($db, $demande, $jour));

$demande['arrivee'] = '2027-02-10';
$demande['depart'] = '2027-02-13';
controle('dates valides acceptées', [], Validation::verifier($db, $demande, $jour));

controle(
    'refus d’une date du jour invalide',
    ['La date du jour est invalide.'],
    Validation::verifier($db, $demande, '2026-2-18')
);

bilan();
