<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/outil.php';

use Bungalows\Base;
use Bungalows\Devis;

$db = Base::enMemoire();
$seed = file_get_contents(__DIR__ . '/../seed.sql');
if ($seed === false) {
    throw new RuntimeException('Impossible de lire seed.sql.');
}
$db->exec($seed);

$jour = '2026-12-18';
$cas = [
    'A' => [
        ['id_bungalow' => 2, 'arrivee' => '2027-02-04', 'depart' => '2027-02-07', 'email' => 'inconnu@exemple.mg', 'adultes' => 2],
        [3, 612000, 'aucune', 0, 612000, 12000, 184000],
    ],
    'B' => [
        ['id_bungalow' => 2, 'arrivee' => '2027-02-08', 'depart' => '2027-02-15', 'email' => 'inconnu@exemple.mg', 'adultes' => 2],
        [7, 1332000, 'longue durée', 10, 1198800, 28000, 360000],
    ],
    'C' => [
        ['id_bungalow' => 2, 'arrivee' => '2027-02-08', 'depart' => '2027-02-15', 'email' => 'faly@exemple.mg', 'adultes' => 2],
        [7, 1332000, 'longue durée', 10, 1198800, 28000, 360000],
    ],
    'D' => [
        ['id_bungalow' => 2, 'arrivee' => '2027-02-08', 'depart' => '2027-02-13', 'email' => 'faly@exemple.mg', 'adultes' => 3, 'enfants' => 1],
        [5, 936000, 'fidélité', 8, 861120, 30000, 259000],
    ],
    'D2' => [
        ['id_bungalow' => 2, 'arrivee' => '2027-02-08', 'depart' => '2027-02-13', 'email' => 'rakoto@exemple.mg', 'adultes' => 2],
        [5, 936000, 'fidélité', 5, 889200, 20000, 267000],
    ],
    'E' => [
        ['id_bungalow' => 2, 'arrivee' => '2027-07-13', 'depart' => '2027-07-18', 'email' => 'faly@exemple.mg', 'adultes' => 2],
        [5, 1350000, 'aucune', 0, 1350000, 20000, 405000],
    ],
    'F' => [
        ['id_bungalow' => 3, 'arrivee' => '2027-03-01', 'depart' => '2027-03-15', 'email' => 'inconnu@exemple.mg', 'adultes' => 2],
        [14, 3700000, 'longue durée', 15, 3145000, 28000, 944000],
    ],
    'G' => [
        ['id_bungalow' => 3, 'arrivee' => '2027-03-01', 'depart' => '2027-03-11', 'email' => 'inconnu@exemple.mg', 'adultes' => 2],
        [10, 2600000, 'longue durée', 10, 2340000, 28000, 2340000],
        '2027-02-26',
    ],
    'H' => [
        ['id_bungalow' => 2, 'arrivee' => '2027-12-28', 'depart' => '2028-01-03', 'email' => 'inconnu@exemple.mg', 'adultes' => 2, 'enfants' => 2],
        [6, 1728000, 'aucune', 0, 1728000, 24000, 519000],
    ],
];

foreach ($cas as $nom => $donnees) {
    [$demande, $attendu] = $donnees;
    $jourCas = $donnees[2] ?? $jour;
    $devis = Devis::calculer($db, $demande, $jourCas);
    [$nuits, $sousTotal, $type, $pct, $net, $taxe, $acompte] = $attendu;

    foreach ([
        'nuits' => $nuits,
        'sousTotal' => $sousTotal,
        'remiseType' => $type,
        'remisePct' => $pct,
        'remise' => $sousTotal - $net,
        'net' => $net,
        'taxe' => $taxe,
        'acompte' => $acompte,
    ] as $cle => $valeur) {
        controle("cas $nom : $cle", $valeur, $devis[$cle]);
    }
}

$lignes = Devis::lignes([
    'nuits' => 3,
    'sousTotal' => 612000,
    'remiseType' => 'aucune',
    'remisePct' => 0,
    'remise' => 0,
    'net' => 612000,
    'taxe' => 12000,
    'total' => 624000,
    'acompte' => 184000,
]);
controle('les nuits sont du texte pour la vue', '3', $lignes[0][1]);
controle('le pourcentage est présenté dans le libellé', 'Remise (aucune, 0 %)', $lignes[2][0]);

bilan();
