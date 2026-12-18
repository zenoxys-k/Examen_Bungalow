<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Annulation
{
    private const SEUILS = [
        'standard' => [
            'sans_penalite' => 14,
            'penalite_30' => 7,
            'penalite_70' => 2,
        ],
        'haute' => [
            'sans_penalite' => 28,
            'penalite_30' => 14,
            'penalite_70' => 4,
        ],
    ];
    private const TAUX = [
        'aucune' => 0,
        'penalite_30' => 30,
        'penalite_70' => 70,
        'penalite_100' => 100,
    ];
    private const DIVISEUR_POURCENTAGE = 100;
    private const MOITIE_DIVISEUR_POURCENTAGE = 50;

    /**
     * Détermine le taux de pénalité selon le délai et la saison (R13, R14).
     *
     * @return int Pourcentage : 0, 30, 70 ou 100.
     */
    public static function pourcentage(int $joursAvant, bool $hauteSaison): int
    {
        $bareme = self::SEUILS[$hauteSaison ? 'haute' : 'standard'];

        if ($joursAvant >= $bareme['sans_penalite']) {
            return self::TAUX['aucune'];
        }
        if ($joursAvant >= $bareme['penalite_30']) {
            return self::TAUX['penalite_30'];
        }
        if ($joursAvant >= $bareme['penalite_70']) {
            return self::TAUX['penalite_70'];
        }

        return self::TAUX['penalite_100'];
    }

    /**
     * Calcule pénalité, remboursement et reste dû (R13, R14).
     *
     * @return array{joursAvant: int, pct: int, penalite: int, remboursement: int, resteDu: int} Délais, taux et montants en ariary.
     */
    public static function calculer(array $reservation, string $jour): array
    {
        $arrivee = (string) $reservation['arrivee'];
        $net = (int) $reservation['net'];
        $verse = (int) $reservation['verse'];
        $joursAvant = Dates::ecartJours($jour, $arrivee);
        $pct = self::pourcentage($joursAvant, Saison::estHaute($arrivee));
        $penalite = intdiv(
            $net * $pct + self::MOITIE_DIVISEUR_POURCENTAGE,
            self::DIVISEUR_POURCENTAGE
        );

        return [
            'joursAvant' => $joursAvant,
            'pct' => $pct,
            'penalite' => $penalite,
            'remboursement' => max(0, $verse - $penalite),
            'resteDu' => max(0, $penalite - $verse),
        ];
    }

    /**
     * Annule une réservation et retourne le résultat destiné à l'appelant (R13, R14).
     *
     * @return array{ok: bool, texte: string} Résultat et message d'annulation.
     */
    public static function annuler(PDO $db, int $id, string $jour): array
    {
        if (Dates::lire($jour) === null) {
            return ['ok' => false, 'texte' => "La date d'annulation est invalide."];
        }

        $lecture = $db->prepare(
            'SELECT id, arrivee, depart, net, verse, statut
             FROM reservation
             WHERE id = :id'
        );
        $lecture->execute([':id' => $id]);
        $reservation = $lecture->fetch(PDO::FETCH_ASSOC);

        if ($reservation === false) {
            return ['ok' => false, 'texte' => 'Réservation introuvable.'];
        }
        if ($reservation['statut'] === 'ANNULEE') {
            return ['ok' => false, 'texte' => 'Cette réservation est déjà annulée.'];
        }
        if ($jour >= (string) $reservation['depart']) {
            return ['ok' => false, 'texte' => 'Séjour terminé : annulation impossible.'];
        }

        $calcul = self::calculer($reservation, $jour);
        $miseAJour = $db->prepare(
            "UPDATE reservation
             SET statut = 'ANNULEE',
                 penalite = :penalite,
                 remboursement = :remboursement,
                 annulee_le = :annulee_le
             WHERE id = :id AND statut = 'CONFIRMEE'"
        );
        $miseAJour->execute([
            ':penalite' => $calcul['penalite'],
            ':remboursement' => $calcul['remboursement'],
            ':annulee_le' => $jour,
            ':id' => $id,
        ]);

        if ($miseAJour->rowCount() !== 1) {
            return [
                'ok' => false,
                'texte' => "La réservation a changé pendant l'annulation. Veuillez réessayer.",
            ];
        }

        $texte = \sprintf(
            'Réservation n° %d annulée. Pénalité : %s Ar. Remboursement : %s Ar. Reste dû : %s Ar.',
            $id,
            self::formaterMontant($calcul['penalite']),
            self::formaterMontant($calcul['remboursement']),
            self::formaterMontant($calcul['resteDu'])
        );

        return ['ok' => true, 'texte' => $texte];
    }

    /** Formate un montant en ariary sans conversion flottante (R13). */
    private static function formaterMontant(int $montant): string
    {
        $texte = (string) $montant;
        $groupes = [];

        while (\strlen($texte) > 3) {
            $groupes[] = substr($texte, -3);
            $texte = substr($texte, 0, -3);
        }
        $groupes[] = $texte;

        return implode(' ', array_reverse($groupes));
    }
}
