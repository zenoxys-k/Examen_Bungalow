<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/outil.php';

use Bungalows\Base;

$db = Base::enMemoire();
$seed = file_get_contents(__DIR__ . '/../seed.sql');
if ($seed === false) {
    throw new RuntimeException('Impossible de lire seed.sql.');
}
$db->exec($seed);

controle('nombre de bungalows', 3, (int) $db->query('SELECT COUNT(*) FROM bungalow')->fetchColumn());
controle('nombre de réservations', 10, (int) $db->query('SELECT COUNT(*) FROM reservation')->fetchColumn());
bilan();
