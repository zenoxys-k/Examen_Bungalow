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
        $erreurs = Validation::verifier($db, $demande, $jour);
        if ($erreurs !== []) {
            return $erreurs;
        }

        $nuits = Dates::ecartJours($demande['arrivee'], $demande['depart']);
        $minimum = Saison::sejourMinimal($demande['arrivee'], $demande['depart']);
        if ($nuits < $minimum) {
            $erreurs[] = "Séjour minimal : {$minimum} nuits pour cette période.";
        }

        if (!Disponibilite::estLibre(
            $db,
            $demande['id_bungalow'],
            $demande['arrivee'],
            $demande['depart'],
            $ignorerId
        )) {
            $erreurs[] = 'Le bungalow est occupé ou fermé sur cette période.';
        }

        return $erreurs;
    }
}
