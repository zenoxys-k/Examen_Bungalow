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
        $requete = $db->prepare('SELECT capacite FROM bungalow WHERE id = :id');
        $requete->execute(['id' => $demande['id_bungalow']]);
        $capacite = $requete->fetchColumn();
        if ($capacite === false) {
            return ['Ce bungalow n\'existe pas.'];
        }

        $erreurs = self::verifierDates($demande, $jour);
        if ($erreurs !== []) {
            return $erreurs;
        }

        if (Dates::ecartJours($demande['arrivee'], $demande['depart']) > 30) {
            $erreurs[] = 'Un séjour dure 30 nuits au plus.';
        }
        if ($demande['adultes'] < 1) {
            $erreurs[] = 'Il faut au moins un adulte.';
        }

        $places = $demande['adultes'] + intdiv($demande['enfants'] + 1, 2);
        if ($places > (int) $capacite) {
            $erreurs[] = "Capacité dépassée : {$places} places demandées pour {$capacite}.";
        }

        return $erreurs;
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
