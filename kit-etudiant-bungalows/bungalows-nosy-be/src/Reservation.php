<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Reservation
{
    /**
     * Vérifie puis enregistre une réservation de façon sûre (R9, R15).
     *
     * @return array{ok: bool, erreurs: list<string>, id: int|null, devis: array|null} Résultat, refus, identifiant et devis éventuel.
     */
    public static function reserver(PDO $db, array $demande, string $jour): array
    {
        // R15 : BEGIN IMMEDIATE verrouille la base avant le contrôle de disponibilité.
        try {
            $db->exec('BEGIN IMMEDIATE');
        } catch (\Throwable $e) {
            return [
                'ok' => false,
                'erreurs' => ['Le système est occupé, réessayez dans un instant.'],
                'id' => null,
                'devis' => null,
            ];
        }

        $ouverte = true;
        try {
            // R1 à R4 et R2 : refait les contrôles dans la transaction verrouillée.
            $erreurs = Controle::erreurs($db, $demande, $jour);
            if ($erreurs !== []) {
                $db->exec('ROLLBACK');
                $ouverte = false;

                return ['ok' => false, 'erreurs' => $erreurs, 'id' => null, 'devis' => null];
            }

            // R5 à R12 : calcule le devis utilisé pour enregistrer les montants.
            $devis = Devis::calculer($db, $demande, $jour);

            // R15 : insère la réservation confirmée avant de libérer le verrou.
            $requete = $db->prepare(
                "INSERT INTO reservation
                    (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
                     statut, net, taxe, verse, cree_le)
                 VALUES
                    (:id_bungalow, :nom_client, :email, :arrivee, :depart, :adultes, :enfants,
                     'CONFIRMEE', :net, :taxe, :verse, :cree_le)"
            );
            $requete->execute([
                ':id_bungalow' => $demande['id_bungalow'],
                ':nom_client' => $demande['nom_client'],
                ':email' => $demande['email'],
                ':arrivee' => $demande['arrivee'],
                ':depart' => $demande['depart'],
                ':adultes' => $demande['adultes'],
                ':enfants' => $demande['enfants'],
                ':net' => $devis['net'],
                ':taxe' => $devis['taxe'],
                ':verse' => $devis['acompte'],
                ':cree_le' => $jour,
            ]);
            $id = (int) $db->lastInsertId();

            // R15 : valide l'insertion puis marque la transaction comme terminée.
            $db->exec('COMMIT');
            $ouverte = false;

            return ['ok' => true, 'erreurs' => [], 'id' => $id, 'devis' => $devis];
        } catch (\Throwable $e) {
            // R15 : toute erreur inattendue annule la réservation.
            return [
                'ok' => false,
                'erreurs' => ['Erreur interne, réservation non enregistrée.'],
                'id' => null,
                'devis' => null,
            ];
        } finally {
            // R15 : ferme la transaction si un retour ou une exception l'a laissée ouverte.
            if ($ouverte) {
                $db->exec('ROLLBACK');
            }
        }
    }
}
