<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/outil.php';

use Bungalows\Annulation;

foreach ([
    [13, false, 30],
    [14, false, 0],
    [6, false, 70],
    [7, false, 30],
    [1, false, 100],
    [2, false, 70],
    [-2, false, 100],
    [27, true, 30],
    [28, true, 0],
    [13, true, 70],
    [14, true, 30],
    [3, true, 100],
    [4, true, 70],
    [-2, true, 100],
] as [$joursAvant, $hauteSaison, $pct]) {
    controle(
        "pénalité à $joursAvant jour(s), haute saison=" . ($hauteSaison ? 'oui' : 'non'),
        $pct,
        Annulation::pourcentage($joursAvant, $hauteSaison)
    );
}

$rakoto = [
    'arrivee' => '2027-01-10',
    'net' => 456000,
    'verse' => 137000,
];
foreach ([
    [
        '2026-12-27',
        ['joursAvant' => 14, 'pct' => 0, 'penalite' => 0, 'remboursement' => 137000, 'resteDu' => 0],
    ],
    [
        '2027-01-03',
        ['joursAvant' => 7, 'pct' => 30, 'penalite' => 136800, 'remboursement' => 200, 'resteDu' => 0],
    ],
    [
        '2027-01-05',
        ['joursAvant' => 5, 'pct' => 70, 'penalite' => 319200, 'remboursement' => 0, 'resteDu' => 182200],
    ],
] as [$jour, $attendu]) {
    controle(
        "calcul Rakoto pour le $jour",
        $attendu,
        Annulation::calculer($rakoto, $jour)
    );
}

$hauteSaison = [
    'arrivee' => '2027-08-10',
    'net' => 1458000,
    'verse' => 438000,
];
foreach ([
    [
        '2027-07-13',
        ['joursAvant' => 28, 'pct' => 0, 'penalite' => 0, 'remboursement' => 438000, 'resteDu' => 0],
    ],
    [
        '2027-07-28',
        ['joursAvant' => 13, 'pct' => 70, 'penalite' => 1020600, 'remboursement' => 0, 'resteDu' => 582600],
    ],
    [
        '2027-08-06',
        ['joursAvant' => 4, 'pct' => 70, 'penalite' => 1020600, 'remboursement' => 0, 'resteDu' => 582600],
    ],
    [
        '2027-08-07',
        ['joursAvant' => 3, 'pct' => 100, 'penalite' => 1458000, 'remboursement' => 0, 'resteDu' => 1020000],
    ],
] as [$jour, $attendu]) {
    controle(
        "calcul haute saison pour le $jour",
        $attendu,
        Annulation::calculer($hauteSaison, $jour)
    );
}

$reservationMoyenne = ['arrivee' => '2027-07-14', 'net' => 100000, 'verse' => 30000];
$reservationHaute = ['arrivee' => '2027-07-15', 'net' => 100000, 'verse' => 30000];
controle(
    'R14 : arrivée moyenne, annulation 13 jours avant',
    ['joursAvant' => 13, 'pct' => 30, 'penalite' => 30000, 'remboursement' => 0, 'resteDu' => 0],
    Annulation::calculer($reservationMoyenne, '2027-07-01')
);
controle(
    'R14 : arrivée haute, annulation 13 jours avant',
    ['joursAvant' => 13, 'pct' => 70, 'penalite' => 70000, 'remboursement' => 0, 'resteDu' => 40000],
    Annulation::calculer($reservationHaute, '2027-07-02')
);
controle(
    'arrondi de la pénalité : 31,5 Ar vers 32 Ar',
    ['joursAvant' => 7, 'pct' => 30, 'penalite' => 32, 'remboursement' => 0, 'resteDu' => 32],
    Annulation::calculer(
        ['arrivee' => '2027-02-10', 'net' => 105, 'verse' => 0],
        '2027-02-03'
    )
);

bilan();
