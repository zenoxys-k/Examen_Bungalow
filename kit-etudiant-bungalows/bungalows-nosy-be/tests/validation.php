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

$demande['id_bungalow'] = 1;
$demande['arrivee'] = '2027-02-10';
$demande['depart'] = '2027-02-13';
$demande['adultes'] = 2;
$demande['enfants'] = 1;
controle(
    'capacité Ylang dépassée par un enfant',
    ['Capacité dépassée : 3 places demandées pour 2.'],
    Validation::verifier($db, $demande, $jour)
);

$demande['id_bungalow'] = 2;
$demande['enfants'] = 4;
controle('capacité Vanille atteinte exactement', [], Validation::verifier($db, $demande, $jour));

$demande['enfants'] = 5;
controle(
    'capacité Vanille dépassée par cinq enfants',
    ['Capacité dépassée : 5 places demandées pour 4.'],
    Validation::verifier($db, $demande, $jour)
);

$demande['adultes'] = 0;
$demande['enfants'] = 1;
controle(
    'adulte obligatoire sans autre refus',
    ['Il faut au moins un adulte.'],
    Validation::verifier($db, $demande, $jour)
);

$demande['adultes'] = 2;
$demande['enfants'] = 0;
$demande['depart'] = '2027-03-13';
controle(
    'refus d’un séjour de 31 nuits',
    ['Un séjour dure 30 nuits au plus.'],
    Validation::verifier($db, $demande, $jour)
);

$demande['depart'] = '2027-03-12';
controle('séjour de 30 nuits accepté', [], Validation::verifier($db, $demande, $jour));

$demande['adultes'] = 0;
$demande['enfants'] = 20;
$demande['depart'] = '2027-03-13';
controle(
    'accumulation durée, adulte et capacité',
    [
        'Un séjour dure 30 nuits au plus.',
        'Il faut au moins un adulte.',
        'Capacité dépassée : 10 places demandées pour 4.',
    ],
    Validation::verifier($db, $demande, $jour)
);

$demande['id_bungalow'] = 99;
controle(
    'bungalow inconnu refusé seul',
    ['Ce bungalow n\'existe pas.'],
    Validation::verifier($db, $demande, $jour)
);

bilan();
