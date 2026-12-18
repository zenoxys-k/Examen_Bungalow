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
        // R5 à R12 : assemble les calculs des classes métier sans en dupliquer les règles.
        $requete = $db->prepare('SELECT prix_base FROM bungalow WHERE id = :id');
        $requete->execute([':id' => $demande['id_bungalow']]);
        $prixBase = (int) $requete->fetchColumn();

        $detail = Saison::detail($prixBase, $demande['arrivee'], $demande['depart']);
        $nuits = count($detail);
        $sousTotal = array_sum(array_column($detail, 1));
        $haute = Saison::contientHauteSaison($demande['arrivee'], $demande['depart']);
        $pctFidelite = Remise::fidelite($db, $demande['email'], $jour);
        $choix = Remise::choisir($nuits, $pctFidelite, $haute);
        $remise = Remise::montant($sousTotal, $choix['pct']);
        $net = $sousTotal - $remise;
        $taxe = Tarif::taxe($demande['adultes'], $nuits);

        return [
            'nuits' => $nuits,
            'sousTotal' => $sousTotal,
            'remiseType' => $choix['type'],
            'remisePct' => $choix['pct'],
            'remise' => $remise,
            'net' => $net,
            'taxe' => $taxe,
            'total' => $net + $taxe,
            'acompte' => Tarif::acompte($net, $demande['arrivee'], $jour),
            'detail' => $detail,
            'haute' => $haute,
        ];
    }

    /**
     * Prépare les lignes lisibles par la vue à partir du devis (R5 à R12).
     *
     * @return list<array{0: string, 1: string|int}> Paires [libellé, valeur].
     */
    public static function lignes(array $devis): array
    {
        // R5 à R12 : les valeurs non monétaires restent du texte pour la vue.
        return [
            ['Nombre de nuits', (string) $devis['nuits']],
            ['Sous-total', $devis['sousTotal']],
            ["Remise ({$devis['remiseType']}, {$devis['remisePct']} %)", $devis['remise']],
            ['Net', $devis['net']],
            ['Taxe de séjour (payée sur place)', $devis['taxe']],
            ['Total', $devis['total']],
            ['Acompte à verser en ligne', $devis['acompte']],
        ];
    }
}
