<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/outil.php';

use Bungalows\Tarif;

foreach ([
    [2, 3, 12000],
    [2, 7, 28000],
    [2, 10, 28000],
    [3, 5, 30000],
    [2, 0, 0],
] as [$adultes, $nuits, $attendu]) {
    controle(
        "taxe pour $adultes adulte(s) et $nuits nuit(s)",
        $attendu,
        Tarif::taxe($adultes, $nuits)
    );
}

$jour = '2026-12-18';
foreach ([
    [612000, '2027-02-04', 184000],
    [1198800, '2027-02-08', 360000],
    [861120, '2027-02-08', 259000],
    [889200, '2027-02-08', 267000],
    [1350000, '2027-07-13', 405000],
    [3145000, '2027-03-01', 944000],
    [1728000, '2027-12-28', 519000],
] as [$net, $arrivee, $attendu]) {
    controle(
        "acompte sur $net Ar, arrivée le $arrivee",
        $attendu,
        Tarif::acompte($net, $arrivee, $jour)
    );
}

controle(
    'arrivée dans moins de 7 jours : net entier',
    2340000,
    Tarif::acompte(2340000, '2027-03-01', '2027-02-26')
);
controle(
    'arrivée dans exactement 7 jours : 30 %',
    300000,
    Tarif::acompte(1000000, '2027-03-01', '2027-02-22')
);
controle(
    'arrivée dans 6 jours : net entier',
    1000000,
    Tarif::acompte(1000000, '2027-03-01', '2027-02-23')
);
controle(
    'l’acompte arrondi ne dépasse pas le net',
    500,
    Tarif::acompte(500, '2027-02-04', $jour)
);

bilan();
