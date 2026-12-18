<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Devis
{
    /**
     * Calcule le détail et les montants du devis (R5 à R12).
     *
     * @return array{nuits: int, sousTotal: int, remiseType: string, remisePct: int, remise: int, net: int, taxe: int, total: int, acompte: int, detail: list<array{0: string, 1: int}>, haute: bool} Montants en ariary et détail par nuit.
     */
    public static function calculer(PDO $db, array $demande, string $jour): array
    {
        throw new \LogicException('À implémenter');
    }

    /**
     * Prépare les lignes lisibles par la vue à partir du devis (R5 à R12).
     *
     * @return list<array{0: string, 1: string|int}> Paires [libellé, valeur].
     */
    public static function lignes(array $devis): array
    {
        throw new \LogicException('À implémenter');
    }
}
