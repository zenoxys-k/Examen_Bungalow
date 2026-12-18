<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/outil.php';

use Bungalows\Base;
use Bungalows\Disponibilite;

$db = Base::enMemoire();
$seed = file_get_contents(__DIR__ . '/../seed.sql');
if ($seed === false) {
    throw new RuntimeException('Impossible de lire seed.sql.');
}
$db->exec($seed);

controle(
    'Ylang 2027-01-14 → 2027-01-16 chevauche le séjour de Rasoa',
    false,
    Disponibilite::estLibre($db, 1, '2027-01-14', '2027-01-16')
);
controle(
    'Ylang 2027-01-13 → 2027-01-15 partage une nuit avec Rasoa',
    false,
    Disponibilite::estLibre($db, 1, '2027-01-13', '2027-01-15')
);
controle(
    'Ylang 2027-01-12 → 2027-01-16 chevauche les séjours existants',
    false,
    Disponibilite::estLibre($db, 1, '2027-01-12', '2027-01-16')
);
controle(
    'Ylang 2027-01-16 → 2027-01-18 arrive le jour du départ de Rasoa',
    true,
    Disponibilite::estLibre($db, 1, '2027-01-16', '2027-01-18')
);
controle(
    'Ylang 2027-01-08 → 2027-01-10 part le jour de l’arrivée de Rakoto',
    true,
    Disponibilite::estLibre($db, 1, '2027-01-08', '2027-01-10')
);

$idRakoto = (int) $db->query(
    "SELECT id FROM reservation
     WHERE nom_client = 'Rakoto Andrianina'
       AND arrivee = '2027-01-10' AND depart = '2027-01-14'"
)->fetchColumn();
controle(
    'ignorer la réservation de Rakoto sur les dates demandées',
    true,
    Disponibilite::estLibre($db, 1, '2027-01-10', '2027-01-14', $idRakoto)
);

$idRasoa = (int) $db->query(
    "SELECT id FROM reservation
     WHERE nom_client = 'Rasoa Miora'
       AND arrivee = '2027-01-14' AND depart = '2027-01-16'"
)->fetchColumn();
$annuler = $db->prepare("UPDATE reservation SET statut = 'ANNULEE' WHERE id = :id");
$annuler->execute([':id' => $idRasoa]);
controle(
    'un séjour de Rasoa annulé ne bloque plus Ylang',
    true,
    Disponibilite::estLibre($db, 1, '2027-01-14', '2027-01-16')
);

controle(
    'Vanille 2027-03-02 → 2027-03-04 est bloqué par la fermeture',
    false,
    Disponibilite::estLibre($db, 2, '2027-03-02', '2027-03-04')
);
controle(
    'Vanille 2027-02-27 → 2027-03-01 part le jour de la fermeture',
    true,
    Disponibilite::estLibre($db, 2, '2027-02-27', '2027-03-01')
);
controle(
    'Vanille 2027-03-08 → 2027-03-10 arrive le jour de la réouverture',
    true,
    Disponibilite::estLibre($db, 2, '2027-03-08', '2027-03-10')
);
controle(
    'Vanille 2027-02-28 → 2027-03-10 englobe la fermeture',
    false,
    Disponibilite::estLibre($db, 2, '2027-02-28', '2027-03-10')
);

bilan();
