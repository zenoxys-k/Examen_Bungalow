<?php
declare(strict_types=1);

// curl -X POST http://localhost:8000/devis -d "id_bungalow=2&nom_client=Test&email=t@exemple.mg&arrivee=2027-02-30&depart=2027-03-04&adultes=2&enfants=0&jour=2026-12-18"
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/outil.php';

use Bungalows\Base;
use Bungalows\Controle;

$db = Base::enMemoire();
$seed = file_get_contents(__DIR__ . '/../seed.sql');
if ($seed === false) {
    throw new RuntimeException('Impossible de lire seed.sql.');
}
$db->exec($seed);

$demandeBase = [
    'id_bungalow' => 2,
    'nom_client' => 'Test',
    'email' => 't@exemple.mg',
    'arrivee' => '2027-02-10',
    'depart' => '2027-02-13',
    'adultes' => 2,
    'enfants' => 0,
];
$cas = [
    [
        'nom' => 'Ylang, capacité dépassée',
        'demande' => array_replace($demandeBase, ['id_bungalow' => 1, 'enfants' => 1]),
        'accepte' => false,
        'motCle' => 'Capacité',
    ],
    [
        'nom' => 'Vanille, capacité exacte',
        'demande' => array_replace($demandeBase, ['enfants' => 4]),
        'accepte' => true,
        'motCle' => null,
    ],
    [
        'nom' => 'Vanille, capacité dépassée',
        'demande' => array_replace($demandeBase, ['enfants' => 5]),
        'accepte' => false,
        'motCle' => 'Capacité',
    ],
    [
        'nom' => 'Vanille, adulte obligatoire',
        'demande' => array_replace($demandeBase, ['adultes' => 0, 'enfants' => 1]),
        'accepte' => false,
        'motCle' => 'au moins un adulte',
    ],
    [
        'nom' => 'Vanille, date invalide',
        'demande' => array_replace($demandeBase, ['arrivee' => '2027-02-30', 'depart' => '2027-03-04']),
        'accepte' => false,
        'motCle' => 'date valide',
    ],
    [
        'nom' => 'Vanille, départ égal à arrivée',
        'demande' => array_replace($demandeBase, ['depart' => '2027-02-10']),
        'accepte' => false,
        'motCle' => 'strictement après',
    ],
    [
        'nom' => 'Vanille, séjour de 31 nuits',
        'demande' => array_replace($demandeBase, ['depart' => '2027-03-13']),
        'accepte' => false,
        'motCle' => '30 nuits',
    ],
    [
        'nom' => 'Ylang, arrivée dans le passé',
        'demande' => array_replace($demandeBase, [
            'id_bungalow' => 1,
            'arrivee' => '2026-12-10',
            'depart' => '2026-12-12',
        ]),
        'accepte' => false,
        'motCle' => 'passé',
    ],
];

foreach ($cas as $index => $essai) {
    $erreurs = Controle::erreurs($db, $essai['demande'], '2026-12-18');
    controle(
        'Cas ' . ($index + 1) . ' - statut',
        $essai['accepte'],
        $erreurs === []
    );

    if ($essai['motCle'] !== null) {
        controle(
            'Cas ' . ($index + 1) . ' - motif attendu',
            true,
            str_contains(implode(' ', $erreurs), $essai['motCle'])
        );
    }
}

bilan();
