# Journal de bord individuel (exemple rempli)

**Nom et prénom :** TIANARIVO Ndroso Zanaky Ny Aina
**Numéro étudiant :** ETU004331
**Binôme avec :** RAMERISON Kiady Ny Avotra (ETU004145)

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12 13h14 | 1 | Fermetures dans la disponibilité (R2) | `3b7f8e1` | Vanille 2→4 mars refusé ; 27 fév→1 mars et 8→10 mars acceptés | Les bornes de fermeture suivent la règle des nuits communes |
| 2 | 18/12 13h18 | 1 | Disponibilité des réservations et exclusion par identifiant (R2) | `370b3cd` | Ylang 13→15 jan refusé ; 16→18 jan libre ; réservation de Rakoto ignorée | Les réservations annulées ne bloquent pas ; départ et arrivée le même jour sont compatibles |
| 3 | 18/12 13h37 | 2 | Remise de longue durée et arrondi (R8, R10) | `9fd7569` | 6, 7, 13, 14 et 30 nuits ; 1 010 Ar × 5 % donne 51 Ar | Seuils de remise vérifiés et demi-ariary arrondi vers le haut |
| 4 | 18/12 13h43 | 2 | Acompte (R12) | `9e2fa80` | Exemples G et H ; arrivée à 7 jours puis à 6 jours ; net de 500 Ar | Moins de 7 jours, le net entier est demandé ; sinon arrondi au millier sans dépasser le net |
| 5 | 18/12 13h48 | 1–2 | Fusion des corrections de validation et de saison | `d50018b` | `tests/validation.php` et `tests/saison.php` : 15 et 32 contrôles réussis | Commit de fusion signé Ndroso ; les changements intégrés provenaient de la branche `dev` |
| 6 | 18/12 14h09 | 2 | Calcul du devis (R5 à R12) | `256bfe3` | Exemples A à H : 74 contrôles réussis | Détail des nuits, remises, taxe et acompte assemblés dans le devis |
| 7 | 18/12 14h14 | 2 | Affichage du devis dans la route POST /devis | `0d9b204` | Aucun test HTTP dédié ; syntaxe de `public/index.php` vérifiée | Le devis s’affiche seulement après une demande sans erreur |
| 8 | 18/12 14h58 | 3 | Réservation protégée par transaction (R15) | `8c46a9a` | Première réservation, doublon, adulte manquant, puis nouvelle réservation : 13 contrôles réussis | `BEGIN IMMEDIATE` verrouille avant les contrôles ; les refus ferment la transaction |
| 9 | 18/12 15h12 | 3 | Route POST /reserver | `5a4bd15` | Aucun test HTTP dédié ; syntaxe de `public/index.php` vérifiée | La route délègue la réservation à `Reservation::reserver()` |
| 10 | 18/12 15h14 | 3 | Scénarios de bout en bout | `cdc4e67` | Réservation initiale et doublon refusé ; exécution arrêtée à l’annulation | `Annulation::annuler()` n’est pas encore implémentée dans la version testée |
| 11 | 18/12 15h18 | 3 | Démonstration de concurrence | `dbf10fd` | `php concurrence.php` : 2 insertions sans verrou, 1 avec verrou ; 8 contrôles réussis | `BEGIN IMMEDIATE` refuse le client concurrent, puis la disponibilité refuse le doublon |

Les heures sont celles de Git en heure locale (UTC+03:00).

## Relectures croisées

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| — | —| — | — |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` |  |
| 2 | `niveau-2` | `ef4a689` |
| 3 | `niveau-3` | `e4f79b6` |
