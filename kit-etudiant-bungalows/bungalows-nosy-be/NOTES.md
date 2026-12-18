# Notes du binôme

**Binôme :** RAMERISON Kiady Ny Avotra et TIANARIVO Ndroso Zanaky Ny Aina
**Groupe / classe :** P18 A / P18 A

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | Kiady : `Validation` (R1, R3, R4), `Controle`, route `POST /devis` | Ndroso : `Disponibilite` (R2), jeux d'essai de disponibilité |
| 2 | Kiady : `Saison` (R5 à R7), branchement du séjour minimal dans `Controle` | Ndroso : remises, taxe, acompte et assemblage du devis (R8 à R12) |
| 3 | Kiady : annulation (R13, R14), route `POST /annuler/@id` | Ndroso : réservation sûre (R9, R15), route `POST /reserver` et concurrence |

## Architecture choisie

Classes de `src/` et rôle de chacune :

- `Base` : ouvre la base SQLite de l'application ou une base en mémoire pour les tests.
- `Dates` : lit strictement les dates et fournit les écarts, ajouts et nuits d'un séjour.
- `Validation` : vérifie l'existence du bungalow, les dates, la durée maximale, les adultes et la capacité.
- `Controle` : applique la validation, puis le séjour minimal et la disponibilité.
- `Disponibilite` : détecte les chevauchements avec les réservations confirmées et les fermetures.
- `Saison` : calcule la saison, les prix par nuit et la durée minimale du séjour.
- `Remise` : calcule les remises de durée et de fidélité, puis choisit la plus avantageuse.
- `Tarif` : calcule la taxe de séjour et l'acompte.
- `Devis` : assemble les nuits, remises, taxe, total et acompte sans dupliquer les règles.
- `Reservation` : contrôle puis enregistre une réservation dans une transaction sûre.
- `Annulation` : calcule la pénalité, le remboursement et le reste dû, puis annule logiquement.
- `Recherche` : cherche la première arrivée libre en réutilisant `Disponibilite`.

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R1 | `$jour` est invalide | Refus dédié « La date du jour est invalide. » avant tout calcul d'écart | `tests/validation.php` |
| 2 | R6 | Nuit du vendredi 16 juillet, en haute saison | Multiplier les coefficients saison (150 %) et week-end (120 %) : 180 000 Ar devient 324 000 Ar, en entiers | `tests/saison.php` |
| 3 | R7 | Séjour du 22 au 25 décembre : la nuit du 24 arrive après des nuits déjà hautes | Examiner toutes les nuits ; la nuit du 24 impose le minimum de 5 nuits | `tests/saison.php` |
| 4 | R2 | Le séjour demandé commence le jour du départ d'une réservation ou finit le jour du début d'une fermeture | Les bornes strictes excluent le jour de départ/de fin ; réservations et fermetures sont interrogées séparément, sans jointure qui multiplie les lignes | `tests/disponibilite.php` |
| 5 | R12 | Arrivée exactement 7 jours après le jour de référence | Appliquer 30 % du net ; le net entier n'est exigé que si l'écart est strictement inférieur à 7 jours | `tests/tarif.php` |
| 6 | R15 | `BEGIN IMMEDIATE` échoue car un autre client détient le verrou | Retourner le refus « Le système est occupé » sans tenter `ROLLBACK`, puisqu'aucune transaction n'a commencé | `src/Reservation.php`, `concurrence.php` |
| 7 | R13 | Annulation après l'arrivée mais avant le départ (Rasoa, 15 janvier) | Un nombre de jours négatif impose 100 % de pénalité ; la réservation reste en historique | `tests/annulation.php` |
| 8 | Bonus A | Recherche de 2 nuits à Vanille le 27 février, départ le jour du début de la fermeture | Le jour du départ n'étant pas une nuit, cette arrivée reste libre | `tests/recherche.php` |

## Table de décision de l'annulation

| Pénalité (%) | Hors haute saison | Haute saison |
|---|---|---|
| 0 % | 14 jours ou plus | 28 jours ou plus |
| 30 % | 7 à 13 jours | 14 à 27 jours |
| 70 % | 2 à 6 jours | 4 à 13 jours |
| 100 % | 0 ou 1 jour, ou arrivée dépassée | 0 à 3 jours, ou arrivée dépassée |

## Réponses aux questions

1. **Chevauchement de deux séjours.** Pour deux intervalles `[a1, d1)` et `[a2, d2)`, il y a chevauchement si `a1 < d2` **et** `d1 > a2`. Les bornes sont strictes : le départ est exclu des nuits.

   ```text
   10 → 14 : [10,14)       14 → 16 : [14,16)    pas de chevauchement
   10 → 14 : [10,14)       13 → 15 :    [13,15) chevauchement [13,14)
   10 → 20 : [10,20)       12 → 13 :   [12,13)  chevauchement
   10 → 12 : [10,12)       10 → 12 : [10,12)    chevauchement
   ```

   *Réponse préparatoire à faire valider par Ndroso, à qui Q1 est attribuée dans `todo.md`.*

2. **Arrivée le jour d'un départ.** Le départ n'est pas une nuit du séjour sortant. Par exemple, un client qui part le 14 janvier a occupé les nuits du 10 au 13 ; un nouveau client peut arriver le 14 et occuper la nuit du 14. Cela permet le ménage et la rotation des clients le même jour sans louer deux fois la même nuit.

   *Réponse préparatoire à faire valider par Ndroso, à qui Q2 est attribuée dans `todo.md`.*

3. **Remise non cumulable et remise non applicable.** « Non cumulable » signifie que les deux remises peuvent être calculées, mais qu'on ne les additionne pas : on retient le pourcentage le plus élevé et, en cas d'égalité, la remise de longue durée. « Non applicable » signifie que la remise de fidélité est écartée en haute saison avant la comparaison ; la remise de longue durée peut toutefois rester applicable.

4. **Taxe de 14 nuits.** Pour deux adultes, seules les sept premières nuits sont taxées : `2 adultes × 2 000 Ar × min(14, 7) nuits = 28 000 Ar`. Les nuits suivantes ne sont pas taxées et les enfants sont exonérés.

5. **Annulation 13 jours avant l'arrivée : 14 juillet contre 15 juillet.** La règle R14 regarde uniquement la nuit d'arrivée. Le 14 juillet est en saison moyenne, donc le barème hors haute saison s'applique : 13 jours avant l'arrivée donne 30 %. Le 15 juillet est en haute saison ; les seuils sont doublés et 13 jours avant l'arrivée se trouve dans le palier 4 à 13 jours, donc la pénalité est de 70 %.

   Cas de test aux bornes retenus pour `pourcentage()` : `(13, false) = 30`, `(14, false) = 0`, `(6, false) = 70`, `(7, false) = 30`, `(27, true) = 30`, `(28, true) = 0`, `(3, true) = 100`, `(4, true) = 70`.

6. **Pourquoi ne pas supprimer une réservation annulée ?** Un `DELETE` ferait perdre deux catégories d'informations : d'abord l'historique du séjour (client, bungalow, dates et montants enregistrés), ensuite les données comptables de l'annulation (date, pénalité et remboursement). Le changement de statut à `ANNULEE` conserve ces informations et permet à la disponibilité d'ignorer la réservation.

7. **Double réservation et verrou.** Sans verrou, les deux vérifications précèdent les insertions :

   | Étape | Client A | Base | Client B |
   |---|---|---|---|
   | 1 | Vérifie : libre | Libre | |
   | 2 | | Libre | Vérifie : libre |
   | 3 | Insère | 1 réservation | |
   | 4 | | 2 réservations | Insère |

   `BEGIN IMMEDIATE` prend le verrou avant le contrôle : B ne peut pas commencer en même temps. Après le commit de A, la vérification de B voit la réservation et la refuse. *Réponse à faire valider par Ndroso.*

**Question bonus.** Non. Le déclencheur protège les insertions contre les chevauchements, mais ne gère ni les fermetures, ni la validation, ni le calcul du devis. `BEGIN IMMEDIATE` sérialise le contrôle et l'insertion et permet un refus applicatif compréhensible ; le déclencheur reste une défense complémentaire.

## Bogue le plus instructif

**Kiady — R7 non appliquée par le contrôleur**

- **Symptôme :** un séjour trop court en haute saison ou à Noël pouvait passer la procédure de demande.
- **Cause :** le contrôle s'arrêtait à la validation et à la disponibilité sans comparer la durée au minimum saisonnier.
- **Correction :** après validation, comparer les nuits à `Saison::sejourMinimal()` avant de vérifier la disponibilité.
- **Vérification :** `tests/niveau2_minimal.php` couvre les minima de 3 et 5 nuits et le cumul avec un refus de disponibilité.
- **Leçon :** respecter l'ordre de contrôle : les règles R7 et R2 ne s'exécutent qu'après une demande valide.
