<?php
declare(strict_types=1);

namespace Bungalows;

final class Tarif
{
    private const POURCENTAGE_ACOMPTE = 30;
    private const SEUIL_ACOMPTE_JOURS = 7;
    private const MILLIER = 1000;
    private const TAXE_PAR_ADULTE_PAR_NUIT = 2000;
    private const NUITS_TAXABLES_MAX = 7;

    /**
     * Calcule la taxe de séjour des adultes, limitée aux sept premières nuits (R11).
     *
     * @return int Taxe en ariary, à payer sur place.
     */
    public static function taxe(int $adultes, int $nuits): int
    {
        return $adultes * min($nuits, self::NUITS_TAXABLES_MAX) * self::TAXE_PAR_ADULTE_PAR_NUIT;
    }

    /**
     * Calcule l'acompte dû à la réservation (R12).
     *
     * @return int Acompte en ariary, plafonné au net.
     */
    public static function acompte(int $net, string $arrivee, string $jour): int
    {
        // R12 : à moins de 7 jours, le net entier est exigé.
        if (Dates::ecartJours($jour, $arrivee) < self::SEUIL_ACOMPTE_JOURS) {
            return $net;
        }

        $diviseur = self::MILLIER * 100;
        $acompte = intdiv(
            $net * self::POURCENTAGE_ACOMPTE + $diviseur - 1,
            $diviseur
        ) * self::MILLIER;

        return min($acompte, $net);
    }
}
