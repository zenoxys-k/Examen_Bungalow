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

$prixNuit = [
    ['2027-02-04', 180000],
    ['2027-02-05', 216000],
    ['2027-02-06', 216000],
    ['2027-07-16', 324000],
];
foreach ($prixNuit as [$nuit, $prixAttendu]) {
    controle("prix de la nuit $nuit", $prixAttendu, Saison::prixNuit(180000, $nuit));
}
controle('prix week-end sur une autre base', 144000, Saison::prixNuit(120000, '2027-02-06'));

$detailFevrier = Saison::detail(180000, '2027-02-04', '2027-02-07');
controle(
    'détail des nuits de février',
    [
        ['2027-02-04', 180000],
        ['2027-02-05', 216000],
        ['2027-02-06', 216000],
    ],
    $detailFevrier
);
controle('somme du détail de février', 612000, array_sum(array_column($detailFevrier, 1)));

$detailNouvelAn = Saison::detail(180000, '2027-12-28', '2028-01-03');
controle('nuits dans le détail du Nouvel An', 6, count($detailNouvelAn));
controle('somme du détail du Nouvel An', 1728000, array_sum(array_column($detailNouvelAn, 1)));

bilan();
