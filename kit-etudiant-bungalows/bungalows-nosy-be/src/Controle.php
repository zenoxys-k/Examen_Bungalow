<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Controle
{
    /**
     * Applique la procédure de contrôle de la demande (§2.4, R1 à R4, R7 et R2).
     *
     * @return list<string> Liste des refus à afficher.
     */
    public static function erreurs(PDO $db, array $demande, string $jour, ?int $ignorerId = null): array
    {
        throw new \LogicException('À implémenter');
    }
}
