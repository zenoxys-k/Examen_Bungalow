<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Annulation;
use Bungalows\Controle;
use Bungalows\Devis;
use Bungalows\Recherche;
use Bungalows\Reservation;

Flight::set('flight.views.path', __DIR__ . '/../app/views');

/**
 * Affiche la page. Variables transmises à la vue (toutes facultatives) :
 *   saisie    : tableau des champs du formulaire, pour les réafficher
 *   resultat  : ['erreurs' => [textes], 'lignes' => [[libellé, valeur], ...],
 *                'detail' => [[nuit, prix], ...], 'reservable' => true|false]
 *   message   : ['type' => 'ok' | 'erreur', 'texte' => '...']
 */
function page(array $extra = []): void
{
    $db = Base::ouvrir();
    Flight::render('accueil', $extra + [
        'bungalows' => $db->query('SELECT * FROM bungalow ORDER BY id')->fetchAll(),
        'reservations' => $db->query('SELECT r.*, b.nom AS bungalow FROM reservation r JOIN bungalow b ON b.id = r.id_bungalow ORDER BY r.arrivee, r.id')->fetchAll(),
        'jour' => jourDuFormulaire(),
        'saisie' => [],
        'resultat' => null,
        'message' => null,
    ]);
}

/** Lit les champs du formulaire de demande de séjour. */
function demande(): array
{
    $d = Flight::request()->data;
    return [
        'id_bungalow' => (int) $d->id_bungalow,
        'nom_client' => trim((string) $d->nom_client),
        'email' => trim((string) $d->email),
        'arrivee' => (string) $d->arrivee,
        'depart' => (string) $d->depart,
        'adultes' => (int) $d->adultes,
        'enfants' => (int) $d->enfants,
    ];
}

/** Date du jour du formulaire (simulation). Par défaut : la vraie date du jour. */
function jourDuFormulaire(): string
{
    $jour = (string) (Flight::request()->data->jour ?: Flight::request()->query->jour);
    return $jour !== '' ? $jour : date('Y-m-d');
}

Flight::route('GET /', fn () => page());

// ===== ROUTE POST /devis (Kiady niveau 1, Ndroso niveau 2) =====

Flight::route('POST /devis', function (): void {
    $db = Base::ouvrir();
    $demande = demande();
    $jour = jourDuFormulaire();
    $erreurs = Controle::erreurs($db, $demande, $jour);

    if ($erreurs !== []) {
        page([
            'saisie' => $demande,
            'resultat' => ['erreurs' => $erreurs, 'lignes' => [], 'detail' => [], 'reservable' => false],
            'message' => null,
        ]);
        return;
    }

    $devis = Devis::calculer($db, $demande, $jour);
    page([
        'saisie' => $demande,
        'resultat' => ['erreurs' => [], 'lignes' => Devis::lignes($devis), 'detail' => $devis['detail'], 'reservable' => true],
        'message' => null,
    ]);
});

// ===== ROUTE POST /reserver (Ndroso niveau 3) =====

Flight::route('POST /reserver', function (): void {
    $db = Base::ouvrir();
    $d = demande();
    $jour = jourDuFormulaire();
    $r = Reservation::reserver($db, $d, $jour);

    if ($r['ok']) {
        $acompte = number_format($r['devis']['acompte'], 0, ',', ' ');
        $taxe = number_format($r['devis']['taxe'], 0, ',', ' ');
        page(['message' => [
            'type' => 'ok',
            'texte' => "Réservation n° {$r['id']} enregistrée. Acompte versé : {$acompte} Ar. Taxe de séjour à payer sur place : {$taxe} Ar.",
        ]]);
        return;
    }

    page([
        'saisie' => $d,
        'resultat' => ['erreurs' => $r['erreurs'], 'lignes' => [], 'detail' => [], 'reservable' => false],
    ]);
});

// ===== ROUTE POST /annuler/@id (Kiady niveau 3) =====

// R13, R14 : la route délègue les contrôles et calculs à Annulation.
Flight::route('POST /annuler/@id', function ($id): void {
    $db = Base::ouvrir();
    $jour = jourDuFormulaire();
    $r = Annulation::annuler($db, (int) $id, $jour);
    page(['message' => ['type' => $r['ok'] ? 'ok' : 'erreur', 'texte' => $r['texte']]]);
});

Flight::route('POST /prochaine-arrivee', function (): void {
    $db = Base::ouvrir();
    $d = Flight::request()->data;
    $arrivee = Recherche::prochaineArrivee(
        $db,
        (int) $d->id_bungalow,
        (int) $d->nuits,
        (string) $d->debut
    );
    page([
        'message' => [
            'type' => $arrivee === null ? 'erreur' : 'ok',
            'texte' => $arrivee === null
                ? "Aucune arrivée libre dans l'année."
                : "Première arrivée libre : $arrivee",
        ],
    ]);
});

Flight::start();
