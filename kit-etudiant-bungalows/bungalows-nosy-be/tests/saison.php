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

$prixNuits = [
    ['2027-02-04', 180000],
    ['2027-02-05', 216000],
    ['2027-02-06', 216000],
    ['2027-07-16', 324000],
];
foreach ($prixNuits as [$nuit, $prixAttendu]) {
    controle("prix de la nuit $nuit", $prixAttendu, Saison::prixNuit(180000, $nuit));
}
controle('samedi avec un autre prix de base', 144000, Saison::prixNuit(120000, '2027-02-06'));
controle('arrondi de 0,5 ariary vers le haut', 2, Saison::prixNuit(1, '2027-07-15'));

$detail = Saison::detail(180000, '2027-02-04', '2027-02-07');
controle(
    'détail nuit par nuit',
    [
        ['2027-02-04', 180000],
        ['2027-02-05', 216000],
        ['2027-02-06', 216000],
    ],
    $detail
);
controle('somme du détail', 612000, array_sum(array_column($detail, 1)));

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
    'pas de haute saison avant le 15 juillet',
    false,
    Saison::contientHauteSaison('2027-07-14', '2027-07-15')
);
controle(
    'haute saison incluse le 15 juillet',
    true,
    Saison::contientHauteSaison('2027-07-14', '2027-07-16')
);

bilan();
