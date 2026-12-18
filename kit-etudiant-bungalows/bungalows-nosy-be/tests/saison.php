<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/outil.php';

use Bungalows\Saison;

$cas = [
    ['2027-04-30', 100],
    ['2027-05-01', 120],
    ['2027-07-14', 120],
    ['2027-07-15', 150],
    ['2027-09-15', 150],
    ['2027-09-16', 120],
    ['2027-11-30', 120],
    ['2027-12-01', 100],
    ['2027-12-14', 100],
    ['2027-12-15', 150],
    ['2028-01-05', 150],
    ['2028-01-06', 100],
];

foreach ($cas as [$nuit, $coefficient]) {
    controle("coefficient de $nuit", $coefficient, Saison::coefficient($nuit));
}

controle('haute saison détectée', true, Saison::estHaute('2027-12-15'));
controle('hors haute saison détecté', false, Saison::estHaute('2027-12-14'));

foreach ([
    ['2027-12-24', '2027-12-27', 5],
    ['2027-12-20', '2027-12-23', 3],
    ['2027-07-14', '2027-07-16', 3],
    ['2027-02-10', '2027-02-12', 1],
    ['2027-12-22', '2027-12-25', 5],
    ['2027-12-31', '2028-01-02', 5],
    ['2028-01-01', '2028-01-03', 5],
    ['2028-01-02', '2028-01-04', 3],
] as [$arrivee, $depart, $minimum]) {
    controle(
        "séjour minimal de $arrivee à $depart",
        $minimum,
        Saison::sejourMinimal($arrivee, $depart)
    );
}

controle(
    'séjour sans nuit haute avant le 15 juillet',
    false,
    Saison::contientHauteSaison('2027-07-14', '2027-07-15')
);
controle(
    'séjour avec nuit haute le 15 juillet',
    true,
    Saison::contientHauteSaison('2027-07-14', '2027-07-16')
);

bilan();
