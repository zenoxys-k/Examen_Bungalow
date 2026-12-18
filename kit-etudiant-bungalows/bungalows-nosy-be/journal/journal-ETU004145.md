# Journal de bord individuel

**Nom et prénom :** RAMERISON Kiady Ny Avotra
**Numéro étudiant :** ETU004145
**Binôme avec :** TIANARIVO Ndroso Zanaky Ny Aina (ETU004331)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12 12h06 | 0 | Projet de départ (K0.1) | `dcbaeaf` | — (initialisation) | Base du TP ajoutée au dépôt |
| 2 | 18/12 12h10 | 0 | Ajout du plan de travail todo.md (K0.1) | `8e7fed3` | — (documentation) | Répartition et jalons du binôme consignés |
| 3 | 18/12 12h55 | 0 | Squelette des classes et zones de routes (K0.3) | `d748dbc` | `tests/exemple.php` : 2 contrôles OK ; page d'accueil affichée | Signatures communes posées ; aucune règle métier ajoutée |
| 4 | 18/12 13h07 | 1 | Validation stricte des dates (R1, K1.1) | `bbd4ee8` | `tests/validation.php` : 7 contrôles OK | 30 février, format `2027-2-5`, arrivée passée et jour invalide refusés ; première version : `1b13d6f` |
| 5 | 18/12 13h13 | 1 | Capacité, adulte, durée et bungalow inconnu (R3, R4, K1.2) | `941708b` | `tests/validation.php` : 15 contrôles OK | Arrondi des enfants par `intdiv`, refus cumulés ; première version : `57545f7` |
| 6 | 18/12 13h18 | 1 | Orchestration et route `POST /devis` (K1.3) | `af97e63` | POST valide : « Demande acceptable. » | Route courte ; disponibilité encore provisoire ; première version : `aedb093` |
| 7 | 18/12 13h21 | 1 | Jeux d'essai de validation (K1.4) | `4876ef3` | `tests/niveau1_validation.php` : 15 contrôles OK | 8 scénarios, dont date invalide via `curl` ; première version : `a70aabb` |
| 8 | 18/12 13h46 | 2 | Coefficient de saison par nuit (R5, K2.1) | `ce1e42b` | `tests/saison.php` : 14 contrôles OK | Bornes inclusives ; fin d'année testée avec « ou » |
| 9 | 18/12 13h55 | 2 | Prix nuit par nuit, week-end et arrondi entier (R6, K2.2) | `00a48d2` | `tests/saison.php` : 23 contrôles OK | Vendredi haute saison : 324 000 Ar ; détail et somme vérifiés |
| 10 | 18/12 14h06 | 2 | Détection de haute saison et séjour minimal (R7, K2.3) | `5779e32` | `tests/saison.php` : 24 contrôles OK | Toutes les nuits examinées ; Noël prévaut sur la haute saison |
| 11 | 18/12 14h09 | 2 | Contrôle R7 dans la procédure de demande (K2.4) | `3708cf9` | `tests/niveau2_minimal.php` : 6 contrôles OK | R7 et R2 peuvent se cumuler ; validation invalide arrêtée en amont |
| 12 | 18/12 14h26 | 2 | Relecture R2.K et corrections des remises/tarifs | `34efedc` | `remise.php` : 22 ; `tarif.php` : 16 ; `devis.php` : 74 contrôles OK | Fidélité normalisée, taxe plafonnée, remises non cumulées ; arrondis entiers |
| 13 | 18/12 14h35 | 2 | Suite à la relecture R2.N : corrections saison et contrôle | `ef4a689` | `tests/saison.php` : 32 contrôles OK ; contrôle R7/R2 vérifié en mémoire | Noël après une nuit haute, demande invalide et refus combinés vérifiés |
| 14 | 18/12 15h31 | 0 | Création du journal individuel (K0.2) | `092bafa` | — (document) | Journal individuel créé ; son remplissage rétrospectif est dans `c6fba30` |
| 15 | 18/12 15h42 | 2 | Mise à jour des notes et du journal jusqu'à Q5 | `c6fba30` | — (documentation) | Répartition, architecture, cas limites et réponses Q1 à Q5 consignés |
| 16 | 18/12 15h52 | 3 | Calcul de la pénalité d'annulation (R13, R14, K3.2) | `9c33ae6` | `tests/annulation.php` : 24 contrôles OK | Seuils centralisés, arrondi entier et saison déterminée par la nuit d'arrivée |
| 17 | 18/12 15h55 | 3 | Annulation logique en base et refus (K3.3) | `f0b61eb` | `tests/annulation.php` : 44 ; `tests/niveau3_scenarios.php` : 9 contrôles OK | Ligne conservée avec pénalité, remboursement et date d'annulation |
| 18 | 18/12 15h57 | 3 | Route `POST /annuler/@id` (K3.4) | `2f2b5c3` | `php -l public/index.php` et POST invalide vérifiés avec `curl` | Route courte ; les contrôles restent dans `Annulation` |
| 19 | 18/12 16h06 | 3 | Réponse à Q6 et notes de niveau 3 | `794b516` | — (documentation) | Motifs de conservation de l'historique et des montants résumés |
| 20 | 18/12 16h06–16h19 | 3 | Relecture R3.K : réservation sûre | `8c46a9a`, `5a4bd15`, `dbf10fd` | `tests/reservation.php` : 13 contrôles OK ; concurrence relue | Catches trop larges, test d'exception absent, fichier temporaire fixe |
| 21 | 18/12 16h19 | 3 | Relecture R3.N : annulation et table de décision | `e4f79b6` | `tests/annulation.php` : 44 contrôles OK | Règles conformes ; en-tête de la table corrigé |
| 22 | 18/12 16h36 | Bonus | Formulaire et route de recherche (KB.2) | `4653df9` | `tests/recherche.php` : 4 contrôles ; POST HTTP vérifié | Première arrivée libre affichée dans la page |
| 23 | 18/12 16h40 | 3 | Vérification finale de `concurrence.php` | `7000306` | 9 contrôles OK | Deux réservations sans verrou ; une seule avec verrou |
| 24 | 18/12 16h44 | Livraison | Vérification globale, Q7 et question bonus | — (à noter après commit) | 257 contrôles, lint PHP complet | NOTES et tag niveau 3 mis à jour |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | — | R1.K (relecture de la disponibilité) non documentée dans les commits consultés | — |
| 2 | `9fd7569`, `9e2fa80`, `256bfe3` ; `00a48d2`, `5779e32`, `3708cf9` | R2.K : fidélité/choix et taxe incomplets ; R2.N : R7 et son branchement incomplets | `34efedc`, `ef4a689` |
| 3.K | `8c46a9a`, `5a4bd15`, `dbf10fd` | Catches trop larges, pas de test d'exception, chemin temporaire partagé dans `concurrence.php` | Aucune correction de code documentée |
| 3.N | `9c33ae6`, `f0b61eb`, `2f2b5c3` | Calculs et refus conformes ; en-tête de la table de décision rectifié | `e4f79b6` |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | Absente |
| 2 | `niveau-2` | `ef4a689` |
| 3 | `niveau-3` | `7000306` |
