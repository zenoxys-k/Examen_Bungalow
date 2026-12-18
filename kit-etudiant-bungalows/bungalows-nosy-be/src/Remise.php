<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Remise
{
    private const LONGUE_DUREE_SEUIL_7_NUITS = 7;
    private const LONGUE_DUREE_TAUX_7_NUITS = 10;
    private const LONGUE_DUREE_SEUIL_14_NUITS = 14;
    private const LONGUE_DUREE_TAUX_14_NUITS = 15;
    private const FIDELITE_SEUIL_2_SEJOURS = 2;
    private const FIDELITE_TAUX_2_SEJOURS = 5;
    private const FIDELITE_SEUIL_5_SEJOURS = 5;
    private const FIDELITE_TAUX_5_SEJOURS = 8;

    /**
     * Retourne le pourcentage de remise pour un long séjour (R8).
     *
     * @return int Pourcentage : 0, 10 ou 15.
     */
    public static function longueDuree(int $nuits): int
    {
        // R8 : le taux augmente à partir de 7 puis de 14 nuits.
        if ($nuits >= self::LONGUE_DUREE_SEUIL_14_NUITS) {
            return self::LONGUE_DUREE_TAUX_14_NUITS;
        }
        if ($nuits >= self::LONGUE_DUREE_SEUIL_7_NUITS) {
            return self::LONGUE_DUREE_TAUX_7_NUITS;
        }

        return 0;
    }

    /**
     * Calcule le taux de fidélité à partir des séjours terminés (R9).
     *
     * @return int Pourcentage : 0, 5 ou 8, sans tenir compte de la haute saison.
     */
    public static function fidelite(PDO $db, string $email, string $jour): int
    {
        $requete = $db->prepare(
            "SELECT COUNT(*)
             FROM reservation
             WHERE statut = 'CONFIRMEE'
               AND depart <= :jour
               AND LOWER(TRIM(email)) = LOWER(TRIM(:email))"
        );
        $requete->execute([
            'jour' => $jour,
            'email' => $email,
        ]);
        $sejoursTermines = (int) $requete->fetchColumn();

        if ($sejoursTermines >= self::FIDELITE_SEUIL_5_SEJOURS) {
            return self::FIDELITE_TAUX_5_SEJOURS;
        }
        if ($sejoursTermines >= self::FIDELITE_SEUIL_2_SEJOURS) {
            return self::FIDELITE_TAUX_2_SEJOURS;
        }

        return 0;
    }

    /**
     * Choisit une remise sans cumul et départage les égalités (R9, R10).
     *
     * @return array{type: 'aucune'|'longue durée'|'fidélité', pct: int} Type et pourcentage retenus.
     */
    public static function choisir(int $nuits, int $pctFidelite, bool $hauteSaison): array
    {
        $pctLongueDuree = self::longueDuree($nuits);
        if ($hauteSaison) {
            $pctFidelite = 0;
        }

        if ($pctLongueDuree >= $pctFidelite) {
            if ($pctLongueDuree > 0) {
                return ['type' => 'longue durée', 'pct' => $pctLongueDuree];
            }

            return ['type' => 'aucune', 'pct' => 0];
        }

        return ['type' => 'fidélité', 'pct' => $pctFidelite];
    }

    /**
     * Calcule le montant d'une remise avec l'arrondi prévu (R10).
     *
     * @return int Montant de la remise en ariary.
     */
    public static function montant(int $sousTotal, int $pct): int
    {
        // R10 : l'ajout de 50 avant intdiv arrondit les demi-ariary vers le haut.
        return intdiv($sousTotal * $pct + 50, 100);
    }
}
