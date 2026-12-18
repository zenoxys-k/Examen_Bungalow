<?php
declare(strict_types=1);

namespace Bungalows;

final class Saison
{
    /**
     * Retourne le coefficient saisonnier d'une nuit (R5).
     *
     * @return int 100, 120 ou 150.
     */
    public static function coefficient(string $nuit): int
    {
        throw new \LogicException('À implémenter');
    }

    /**
     * Indique si une nuit est en haute saison (R5).
     *
     * @return bool true si le coefficient est 150.
     */
    public static function estHaute(string $nuit): bool
    {
        throw new \LogicException('À implémenter');
    }

    /**
     * Calcule le prix d'une nuit selon la saison et le week-end (R5, R6).
     *
     * @return int Prix de la nuit en ariary.
     */
    public static function prixNuit(int $prixBase, string $nuit): int
    {
        throw new \LogicException('À implémenter');
    }

    /**
     * Détaille le prix de chaque nuit du séjour (R5, R6).
     *
     * @return list<array{0: string, 1: int}> Paires [date de nuit, prix en ariary].
     */
    public static function detail(int $prixBase, string $arrivee, string $depart): array
    {
        throw new \LogicException('À implémenter');
    }

    /**
     * Indique si au moins une nuit du séjour est en haute saison (R5, R7, R9).
     *
     * @return bool true si le séjour contient une nuit haute.
     */
    public static function contientHauteSaison(string $arrivee, string $depart): bool
    {
        throw new \LogicException('À implémenter');
    }

    /**
     * Retourne le nombre minimal de nuits à réserver (R7).
     *
     * @return int Durée minimale : 1, 3 ou 5 nuits.
     */
    public static function sejourMinimal(string $arrivee, string $depart): int
    {
        throw new \LogicException('À implémenter');
    }
}
