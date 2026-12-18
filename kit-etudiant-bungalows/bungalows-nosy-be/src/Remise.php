<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Remise
{
    /**
     * Retourne le pourcentage de remise pour un long séjour (R8).
     *
     * @return int Pourcentage : 0, 10 ou 15.
     */
    public static function longueDuree(int $nuits): int
    {
        throw new \LogicException('À implémenter');
    }

    /**
     * Calcule le taux de fidélité à partir des séjours terminés (R9).
     *
     * @return int Pourcentage : 0, 5 ou 8, sans tenir compte de la haute saison.
     */
    public static function fidelite(PDO $db, string $email, string $jour): int
    {
        throw new \LogicException('À implémenter');
    }

    /**
     * Choisit une remise sans cumul et départage les égalités (R9, R10).
     *
     * @return array{type: 'aucune'|'longue durée'|'fidélité', pct: int} Type et pourcentage retenus.
     */
    public static function choisir(int $nuits, int $pctFidelite, bool $hauteSaison): array
    {
        throw new \LogicException('À implémenter');
    }

    /**
     * Calcule le montant d'une remise avec l'arrondi prévu (R10).
     *
     * @return int Montant de la remise en ariary.
     */
    public static function montant(int $sousTotal, int $pct): int
    {
        throw new \LogicException('À implémenter');
    }
}
