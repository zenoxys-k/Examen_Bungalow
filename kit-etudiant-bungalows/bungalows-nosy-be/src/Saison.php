<?php
declare(strict_types=1);

namespace Bungalows;

final class Saison
{
    private const HAUTE_JUILLET_DEBUT = '07-15';
    private const HAUTE_SEPTEMBRE_FIN = '09-15';
    private const HAUTE_DECEMBRE_DEBUT = '12-15';
    private const HAUTE_JANVIER_FIN = '01-05';
    private const MOYENNE_MAI_DEBUT = '05-01';
    private const MOYENNE_JUILLET_FIN = '07-14';
    private const MOYENNE_SEPTEMBRE_DEBUT = '09-16';
    private const MOYENNE_NOVEMBRE_FIN = '11-30';
    private const COEFFICIENT_STANDARD = 100;
    private const COEFFICIENT_MAJORE = 120;
    private const COEFFICIENT_HAUTE = 150;
    private const DIVISEUR_PRIX = 10000;
    private const MOITIE_DIVISEUR_PRIX = 5000;
    private const NOEL_DEBUT = '12-24';
    private const NOEL_FIN = '01-01';
    private const SEJOUR_MIN_STANDARD = 1;
    private const SEJOUR_MIN_HAUTE = 3;
    private const SEJOUR_MIN_NOEL = 5;

    /**
     * Retourne le coefficient saisonnier d'une nuit (R5).
     *
     * @return int 100, 120 ou 150.
     */
    public static function coefficient(string $nuit): int
    {
        $moisJour = substr($nuit, 5);

        if (
            ($moisJour >= self::HAUTE_JUILLET_DEBUT && $moisJour <= self::HAUTE_SEPTEMBRE_FIN)
            || $moisJour >= self::HAUTE_DECEMBRE_DEBUT
            || $moisJour <= self::HAUTE_JANVIER_FIN
        ) {
            return self::COEFFICIENT_HAUTE;
        }

        if (
            ($moisJour >= self::MOYENNE_MAI_DEBUT && $moisJour <= self::MOYENNE_JUILLET_FIN)
            || ($moisJour >= self::MOYENNE_SEPTEMBRE_DEBUT && $moisJour <= self::MOYENNE_NOVEMBRE_FIN)
        ) {
            return self::COEFFICIENT_MAJORE;
        }

        return self::COEFFICIENT_STANDARD;
    }

    /**
     * Indique si une nuit est en haute saison (R5).
     *
     * @return bool true si le coefficient est 150.
     */
    public static function estHaute(string $nuit): bool
    {
        return self::coefficient($nuit) === self::COEFFICIENT_HAUTE;
    }

    /**
     * Calcule le prix d'une nuit selon la saison et le week-end (R5, R6).
     *
     * @return int Prix de la nuit en ariary.
     */
    public static function prixNuit(int $prixBase, string $nuit): int
    {
        $date = Dates::lire($nuit);
        if ($date === null) {
            throw new \InvalidArgumentException('Date de nuit invalide.');
        }

        $jourSemaine = (int) $date->format('N');
        $weekend = in_array($jourSemaine, [5, 6], true)
            ? self::COEFFICIENT_MAJORE
            : self::COEFFICIENT_STANDARD;

        return intdiv(
            $prixBase * self::coefficient($nuit) * $weekend + self::MOITIE_DIVISEUR_PRIX,
            self::DIVISEUR_PRIX
        );
    }

    /**
     * Détaille le prix de chaque nuit du séjour (R5, R6).
     *
     * @return list<array{0: string, 1: int}> Paires [date de nuit, prix en ariary].
     */
    public static function detail(int $prixBase, string $arrivee, string $depart): array
    {
        $detail = [];
        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $detail[] = [$nuit, self::prixNuit($prixBase, $nuit)];
        }

        return $detail;
    }

    /**
     * Indique si au moins une nuit du séjour est en haute saison (R5, R7, R9).
     *
     * @return bool true si le séjour contient une nuit haute.
     */
    public static function contientHauteSaison(string $arrivee, string $depart): bool
    {
        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            if (self::estHaute($nuit)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Retourne le nombre minimal de nuits à réserver (R7).
     *
     * @return int Durée minimale : 1, 3 ou 5 nuits.
     */
    public static function sejourMinimal(string $arrivee, string $depart): int
    {
        $contientNoel = false;
        $contientHauteSaison = false;

        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $moisJour = substr($nuit, 5);
            if ($moisJour >= self::NOEL_DEBUT || $moisJour <= self::NOEL_FIN) {
                $contientNoel = true;
            }
            if (self::estHaute($nuit)) {
                $contientHauteSaison = true;
            }
        }

        if ($contientNoel) {
            return self::SEJOUR_MIN_NOEL;
        }
        if ($contientHauteSaison) {
            return self::SEJOUR_MIN_HAUTE;
        }

        return self::SEJOUR_MIN_STANDARD;
    }
}
