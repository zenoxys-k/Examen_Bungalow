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

bilan();
