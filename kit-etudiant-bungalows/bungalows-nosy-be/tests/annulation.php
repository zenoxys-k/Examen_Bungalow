<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/outil.php';

use Bungalows\Annulation;
use Bungalows\Base;
use Bungalows\Disponibilite;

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

$db = Base::enMemoire();
$seed = file_get_contents(__DIR__ . '/../seed.sql');
if ($seed === false) {
    throw new RuntimeException('Impossible de lire seed.sql.');
}
$db->exec($seed);

$refus = Annulation::annuler($db, 999, '2027-02-30');
controle('date invalide prioritaire sur la réservation inconnue', false, $refus['ok']);
controle('message pour une date invalide', "La date d'annulation est invalide.", $refus['texte']);

$refus = Annulation::annuler($db, 999, '2026-12-27');
controle('réservation inconnue refusée', false, $refus['ok']);
controle('message pour une réservation inconnue', 'Réservation introuvable.', $refus['texte']);

$rechercheRakoto = $db->prepare(
    'SELECT id FROM reservation
     WHERE nom_client = :nom_client AND arrivee = :arrivee AND depart = :depart'
);
$rechercheRakoto->execute([
    ':nom_client' => 'Rakoto Andrianina',
    ':arrivee' => '2027-01-10',
    ':depart' => '2027-01-14',
]);
$idRakoto = (int) $rechercheRakoto->fetchColumn();
$resultat = Annulation::annuler($db, $idRakoto, '2027-01-03');
controle('annulation de Rakoto acceptée', true, $resultat['ok']);
controle(
    'message de confirmation formaté en milliers',
    "Réservation n° $idRakoto annulée. Pénalité : 136 800 Ar. Remboursement : 200 Ar. Reste dû : 0 Ar.",
    $resultat['texte']
);

$lectureRakoto = $db->prepare(
    'SELECT id, statut, penalite, remboursement, annulee_le
     FROM reservation WHERE id = :id'
);
$lectureRakoto->execute([':id' => $idRakoto]);
$rakotoAnnule = $lectureRakoto->fetch(PDO::FETCH_ASSOC);
controle('ligne de Rakoto conservée', true, $rakotoAnnule !== false);
controle('statut ANNULEE conservé', 'ANNULEE', $rakotoAnnule['statut'] ?? null);
controle('pénalité enregistrée', 136800, (int) ($rakotoAnnule['penalite'] ?? 0));
controle('remboursement enregistré', 200, (int) ($rakotoAnnule['remboursement'] ?? 0));
controle('date d’annulation enregistrée', '2027-01-03', $rakotoAnnule['annulee_le'] ?? null);
controle(
    'la ligne annulée ne bloque plus Ylang',
    true,
    Disponibilite::estLibre($db, 1, '2027-01-10', '2027-01-14')
);

$refus = Annulation::annuler($db, $idRakoto, '2027-01-03');
controle('seconde annulation de Rakoto refusée', false, $refus['ok']);
controle('message pour une réservation déjà annulée', 'Cette réservation est déjà annulée.', $refus['texte']);

$rechercheRasoa = $db->prepare(
    'SELECT id FROM reservation
     WHERE nom_client = :nom_client AND arrivee = :arrivee AND depart = :depart'
);
$rechercheRasoa->execute([
    ':nom_client' => 'Rasoa Miora',
    ':arrivee' => '2027-01-14',
    ':depart' => '2027-01-16',
]);
$idRasoa = (int) $rechercheRasoa->fetchColumn();
foreach (['2027-01-16', '2027-01-17'] as $jour) {
    $refus = Annulation::annuler($db, $idRasoa, $jour);
    controle("annulation de Rasoa refusée le $jour", false, $refus['ok']);
    controle(
        "message séjour terminé le $jour",
        'Séjour terminé : annulation impossible.',
        $refus['texte']
    );
}

$resultatRasoa = Annulation::annuler($db, $idRasoa, '2027-01-15');
controle('annulation de Rasoa avant son départ acceptée', true, $resultatRasoa['ok']);
$lectureRasoa = $db->prepare('SELECT penalite FROM reservation WHERE id = :id');
$lectureRasoa->execute([':id' => $idRasoa]);
controle('arrivée dépassée : pénalité de 100 %', 264000, (int) $lectureRasoa->fetchColumn());

bilan();
