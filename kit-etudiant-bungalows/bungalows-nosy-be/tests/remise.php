<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/outil.php';

use Bungalows\Base;
use Bungalows\Remise;

$db = Base::enMemoire();
$seed = file_get_contents(__DIR__ . '/../seed.sql');
if ($seed === false) {
    throw new RuntimeException('Impossible de lire seed.sql.');
}
$db->exec($seed);

foreach ([6 => 0, 7 => 10, 13 => 10, 14 => 15, 30 => 15] as $nuits => $pct) {
    controle("longue durée : $nuits nuit(s)", $pct, Remise::longueDuree($nuits));
}

$ajouterReservation = $db->prepare(
    "INSERT INTO reservation
        (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut, net, taxe, verse, cree_le)
     VALUES
        (2, 'Test', :email, :arrivee, :depart, 1, 0, :statut, 1000, 0, 0, '2026-01-01')"
);
foreach ([
    ['futur@exemple.mg', '2026-12-18', '2026-12-19', 'CONFIRMEE'],
    ['futur@exemple.mg', '2026-12-19', '2026-12-20', 'CONFIRMEE'],
    ['annule@exemple.mg', '2026-12-15', '2026-12-17', 'ANNULEE'],
    ['annule@exemple.mg', '2026-12-16', '2026-12-18', 'ANNULEE'],
    ['termine@exemple.mg', '2026-12-15', '2026-12-17', 'CONFIRMEE'],
    ['termine@exemple.mg', '2026-12-16', '2026-12-18', 'CONFIRMEE'],
] as [$email, $arrivee, $depart, $statut]) {
    $ajouterReservation->execute([
        'email' => $email,
        'arrivee' => $arrivee,
        'depart' => $depart,
        'statut' => $statut,
    ]);
}

controle(
    'fidélité normalisée au taux maximal',
    8,
    Remise::fidelite($db, '  FALY@EXEMPLE.MG  ', '2026-12-18')
);
controle(
    'fidélité normalisée au taux intermédiaire',
    5,
    Remise::fidelite($db, ' RAKOTO@EXEMPLE.MG ', '2026-12-18')
);
controle(
    'les séjours futurs ne comptent pas',
    0,
    Remise::fidelite($db, 'futur@exemple.mg', '2026-12-18')
);
controle(
    'les séjours annulés ne comptent pas',
    0,
    Remise::fidelite($db, 'annule@exemple.mg', '2026-12-18')
);
controle(
    'un départ le jour même compte comme séjour terminé',
    5,
    Remise::fidelite($db, 'termine@exemple.mg', '2026-12-18')
);

foreach ([
    [5, 0, false, ['type' => 'aucune', 'pct' => 0]],
    [5, 8, false, ['type' => 'fidélité', 'pct' => 8]],
    [14, 8, false, ['type' => 'longue durée', 'pct' => 15]],
    [7, 10, false, ['type' => 'longue durée', 'pct' => 10]],
    [5, 8, true, ['type' => 'aucune', 'pct' => 0]],
] as [$nuits, $pctFidelite, $hauteSaison, $attendu]) {
    controle(
        "choix de remise pour $nuits nuit(s)",
        $attendu,
        Remise::choisir($nuits, $pctFidelite, $hauteSaison)
    );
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
