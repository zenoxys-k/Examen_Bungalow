<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Disponibilite
{
    /**
     * Indique si le bungalow est libre pour tout le séjour (R2).
     *
     * @return bool true si libre, false si une nuit est bloquée.
     */
    public static function estLibre(PDO $db, int $idBungalow, string $arrivee, string $depart, ?int $ignorerId = null): bool
    {
        // provisoire, remplacé par Ndroso
        return true;
    }
}
