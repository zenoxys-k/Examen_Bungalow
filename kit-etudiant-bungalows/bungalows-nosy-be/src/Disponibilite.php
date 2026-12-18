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
        // R2 : bornes strictes, car le jour du départ ou de fin n'est pas une nuit occupée.
        $conflitReservation = "SELECT COUNT(*) FROM reservation
                              WHERE id_bungalow = :id_bungalow
                                AND statut = 'CONFIRMEE'
                                AND arrivee < :depart
                                AND depart > :arrivee";

        if ($ignorerId !== null) {
            $conflitReservation .= ' AND id <> :ignorer';
        }

        $sql = "SELECT ($conflitReservation) +
                       (SELECT COUNT(*) FROM fermeture
                        WHERE id_bungalow = :id_bungalow
                          AND debut < :depart
                          AND fin > :arrivee)";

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
