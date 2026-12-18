<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/outil.php';

use Bungalows\Base;
use Bungalows\Recherche;

$db = Base::enMemoire();
$seed = file_get_contents(__DIR__ . '/../seed.sql');
if ($seed === false) {
    throw new RuntimeException('Impossible de lire seed.sql.');
}
$db->exec($seed);

controle(
    'Ylang trouve une arrivée après les séjours de Rakoto et Rasoa',
    '2027-01-16',
    Recherche::prochaineArrivee($db, 1, 3, '2027-01-10')
);
controle(
    'Vanille trouve une arrivée après la fermeture',
    '2027-03-08',
    Recherche::prochaineArrivee($db, 2, 3, '2027-02-27')
);
controle(
    'Vanille accepte un départ le jour du début de la fermeture',
    '2027-02-27',
    Recherche::prochaineArrivee($db, 2, 2, '2027-02-27')
);
controle(
    'aucune recherche pour un séjour plus long que l’horizon',
    null,
    Recherche::prochaineArrivee($db, 1, 400, '2027-01-10')
);

bilan();
