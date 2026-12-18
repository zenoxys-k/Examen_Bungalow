# Journal d'usage de l'IA individuel

**Nom et prénom :** RAMERISON Kiady Ny Avotra
**Numéro étudiant :** ETU004145
**Binôme avec :** TIANARIVO Ndroso Zanaky Ny Aina (ETU004331)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 12h55–13h21 | Copilot SDK, modèle non consigné | Squelette, validation et route devis | Intégrée après relecture | Code et jeux d'essai ajustés | Exemple, validation et niveau 1 passés | `d748dbc`, `bbd4ee8`, `941708b`, `af97e63`, `4876ef3` |
| 2 | 13h46–14h09 | Copilot SDK, modèle non consigné | Saisons, tarifs par nuit et séjour minimal | Intégrée puis corrigée après revue | Cas de bornes ajoutés | `saison.php`, `niveau2_minimal.php` | `ce1e42b`, `00a48d2`, `5779e32`, `3708cf9`, `ef4a689` |
| 3 | 14h26–14h35 | Copilot SDK, modèle non consigné | Relecture des remises/tarifs et correction R7 | Corrections intégrées | Notes Q3–Q5 complétées | `remise.php`, `tarif.php`, `devis.php`, `saison.php` | `34efedc`, `ef4a689`, `c6fba30` |
| 4 | 15h42–16h06 | Copilot SDK, modèle non consigné | Calcul et enregistrement des annulations, route et Q6 | Intégrée après tests | Règles, tests et notes complétés | `tests/annulation.php` : 44 ; scénarios : 9 | `9c33ae6`, `f0b61eb`, `2f2b5c3`, `794b516` |
| 5 | 16h06–16h19 | Copilot SDK, modèle non consigné | Relecture de la réservation transactionnelle | Constats gardés, code non modifié | Revue et test ciblés | `tests/reservation.php` : 13 OK ; concurrence relue | `8c46a9a`, `5a4bd15`, `dbf10fd` |
| 6 | 16h19–16h21 | Copilot SDK, modèle non consigné | Relecture de l'annulation et de sa table | Règles confirmées ; en-tête rectifié | Correction documentaire | `tests/annulation.php` : 44 OK | `e4f79b6` |
| 7 | 16h36 | Copilot SDK, modèle non consigné | Ajouter le formulaire et la route de recherche | Intégrée | Interface ajoutée selon les styles existants | `tests/recherche.php` : 4 OK ; POST HTTP vérifié | `4653df9` |
| 8 | 16h40 | Copilot SDK, modèle non consigné | Vérifier et compléter la démonstration de concurrence | Intégrée après test | Nettoyage vérifié, verdict final ajouté | `php concurrence.php` : 9 OK | `7000306` |
| 9 | 16h44 | Copilot SDK, modèle non consigné | Vérification globale, compléments Q7/bonus et tag | Intégrée | Notes, journaux et tag local actualisés | 257 contrôles, lint complet | — (à noter après commit) |

## Bilan personnel (trois à cinq lignes)

1. Une première recherche HTTP semblait vide à cause du filtre HTML ; un second contrôle a confirmé le devis.
2. R14 : seule la nuit d'arrivée détermine le barème de pénalité.
3. R13 : pénalité, remboursement et reste dû se calculent en entiers.

## Déclaration

- [ ] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [ ] Je peux expliquer l'ensemble du code livré.
