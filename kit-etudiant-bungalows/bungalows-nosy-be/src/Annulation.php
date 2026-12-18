<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Annulation
{
    /**
     * Détermine le taux de pénalité selon le délai et la saison (R13, R14).
     *
     * @return int Pourcentage : 0, 30, 70 ou 100.
     */
    public static function pourcentage(int $joursAvant, bool $hauteSaison): int
    {
        throw new \LogicException('À implémenter');
    }

    /**
     * Calcule pénalité, remboursement et reste dû (R13, R14).
     *
     * @return array{joursAvant: int, pct: int, penalite: int, remboursement: int, resteDu: int} Délais, taux et montants en ariary.
     */
    public static function calculer(array $reservation, string $jour): array
    {
        throw new \LogicException('À implémenter');
    }

    /**
     * Annule une réservation et retourne le résultat destiné à l'appelant (R13, R14).
     *
     * @return array{ok: bool, texte: string} Résultat et message d'annulation.
     */
    public static function annuler(PDO $db, int $id, string $jour): array
    {
        throw new \LogicException('À implémenter');
    }
}
