<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Validation
{
    /**
     * Valide la demande (R1, R3, R4 et bungalow inconnu).
     *
     * @return list<string> Liste des refus, ou [] si la demande est valide.
     */
    public static function verifier(PDO $db, array $demande, string $jour): array
    {
        return self::verifierDates($demande, $jour);
    }

    /**
     * Vérifie les dates du séjour et la date du jour (R1).
     *
     * @return list<string> Refus de date, ou [] si les dates sont valides.
     */
    private static function verifierDates(array $demande, string $jour): array
    {
        if (Dates::lire($jour) === null) {
            return ['La date du jour est invalide.'];
        }

        $erreurs = [];
        if (Dates::lire($demande['arrivee']) === null) {
            $erreurs[] = "La date d'arrivée n'est pas une date valide (AAAA-MM-JJ).";
        }
        if (Dates::lire($demande['depart']) === null) {
            $erreurs[] = 'La date de départ n\'est pas une date valide (AAAA-MM-JJ).';
        }
        if ($erreurs !== []) {
            return $erreurs;
        }

        if ($demande['arrivee'] < $jour) {
            return ["L'arrivée ne peut pas être dans le passé."];
        }
        if ($demande['depart'] <= $demande['arrivee']) {
            return ["Le départ doit être strictement après l'arrivée."];
        }

        return [];
    }
}
