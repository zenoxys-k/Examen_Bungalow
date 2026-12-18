<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Recherche
{
    /** Cherche une arrivée dont tout le séjour tient dans l'horizon annuel (R2). */
    public static function prochaineArrivee(PDO $db, int $idBungalow, int $nuits, string $debut): ?string
    {
        if ($nuits < 1 || $nuits > 365 || Dates::lire($debut) === null) {
            return null;
        }

        for ($decalage = 0; $decalage + $nuits <= 365; $decalage++) {
            $arrivee = Dates::ajouter($debut, $decalage);
            $depart = Dates::ajouter($arrivee, $nuits);
            if (Disponibilite::estLibre($db, $idBungalow, $arrivee, $depart)) {
                return $arrivee;
            }
        }

        return null;
    }
}
