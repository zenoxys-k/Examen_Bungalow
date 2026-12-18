<?php
declare(strict_types=1);

namespace Bungalows;

final class Tarif
{
    /**
     * Calcule la taxe de séjour des adultes, limitée aux sept premières nuits (R11).
     *
     * @return int Taxe en ariary, à payer sur place.
     */
    public static function taxe(int $adultes, int $nuits): int
    {
        throw new \LogicException('À implémenter');
    }

    /**
     * Calcule l'acompte dû à la réservation (R12).
     *
     * @return int Acompte en ariary, plafonné au net.
     */
    public static function acompte(int $net, string $arrivee, string $jour): int
    {
        throw new \LogicException('À implémenter');
    }
}
