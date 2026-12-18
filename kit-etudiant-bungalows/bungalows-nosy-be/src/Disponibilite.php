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
        // Les bornes sont strictes : un départ le jour d'une arrivée ne partage aucune nuit.
        $sql = "SELECT COUNT(*) FROM reservation
                WHERE id_bungalow = :id_bungalow
                  AND statut = 'CONFIRMEE'
                  AND arrivee < :depart
                  AND depart > :arrivee";

        if ($ignorerId !== null) {
            $sql .= ' AND id <> :ignorer';
        }

        $requete = $db->prepare($sql);
        $parametres = [
            ':id_bungalow' => $idBungalow,
            ':arrivee' => $arrivee,
            ':depart' => $depart,
        ];
        if ($ignorerId !== null) {
            $parametres[':ignorer'] = $ignorerId;
        }
        $requete->execute($parametres);

        return (int) $requete->fetchColumn() === 0;
    }
}
