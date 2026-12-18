<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/outil.php';

use Bungalows\Remise;

foreach ([6 => 0, 7 => 10, 13 => 10, 14 => 15, 30 => 15] as $nuits => $pct) {
    controle("longue durée : $nuits nuit(s)", $pct, Remise::longueDuree($nuits));
}

foreach ([
    [1332000, 10, 133200],
    [3700000, 15, 555000],
    [936000, 8, 74880],
    [936000, 5, 46800],
    [1010, 5, 51],
    [1001, 5, 50],
    [0, 10, 0],
] as [$sousTotal, $pct, $attendu]) {
    controle(
        "remise de $pct % sur $sousTotal Ar",
        $attendu,
        Remise::montant($sousTotal, $pct)
    );
}

bilan();
