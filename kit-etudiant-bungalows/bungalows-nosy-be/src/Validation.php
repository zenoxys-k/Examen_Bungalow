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
        throw new \LogicException('À implémenter');
    }
}
