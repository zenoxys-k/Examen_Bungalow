<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Reservation
{
    /**
     * Vérifie puis enregistre une réservation de façon sûre (R9, R15).
     *
     * @return array{ok: bool, erreurs: list<string>, id: int|null, devis: array|null} Résultat, refus, identifiant et devis éventuel.
     */
    public static function reserver(PDO $db, array $demande, string $jour): array
    {
        throw new \LogicException('À implémenter');
    }
}
