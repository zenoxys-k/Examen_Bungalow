# Journal d'usage de l'IA individuel (exemple rempli)

**Nom et prénom :** TIANARIVO Ndroso Zanaky Ny Aina
**Numéro étudiant :** ETU004331
**Binôme avec :** RAMERISON Kiady Ny Avotra (ETU004145)

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 13h14 | ChatGPT Codex | Ajouter les fermetures au contrôle de disponibilité et créer les tests des bornes | Gardée | Rien | `php tests/disponibilite.php` : 11 contrôles réussis | `3b7f8e1` |
| 2 | 13h18 | ChatGPT Codex | Compter les réservations confirmées en conflit et permettre d'ignorer un identifiant | Gardée | Rien | `php tests/disponibilite.php` : chevauchements, bornes, réservation ignorée et annulation | `370b3cd` |
| 3 | 13h37 | ChatGPT Codex | Implémenter la remise longue durée et son arrondi entier, avec tests | Gardée | Rien | `php tests/remise.php` : 22 contrôles réussis, dont seuils et arrondis | `9fd7569` |
| 4 | 13h43 | ChatGPT Codex | Calculer l’acompte R12 en entiers, au millier supérieur et plafonné au net | Gardée | Rien | `php tests/tarif.php` : 16 contrôles réussis, dont 7 jours, 6 jours et net de 500 Ar | `9e2fa80` |
| 5 | 14h09 | ChatGPT Codex | Assembler le devis avec les classes métier et créer les tests A à H | Gardée | Rien | `php tests/devis.php` : 74 contrôles réussis | `256bfe3` |
| 6 | 14h14 | ChatGPT Codex | Afficher le devis dans la branche sans erreur de la route POST /devis | Gardée | Rien | `php -l public/index.php` réussi ; pas de test HTTP dédié | `0d9b204` |
| 7 | 14h58 | ChatGPT Codex | Réserver dans une transaction BEGIN IMMEDIATE et créer les tests | Gardée | Rien | `php tests/reservation.php` : 13 contrôles réussis, dont doublon, refus et nouvelle réservation après échec | `8c46a9a` |
| 8 | 15h12 | ChatGPT Codex | Ajouter la route POST /reserver en déléguant à Reservation::reserver | Gardée | Rien | `php -l public/index.php` réussi ; pas de test HTTP dédié | `5a4bd15` |
| 9 | 15h14 | ChatGPT Codex | Créer des scénarios de bout en bout réservation, annulation et fidélité | Gardée | Rien | `php tests/niveau3_scenarios.php` : réservation et doublon vérifiés, puis arrêt sur `Annulation::annuler()` non implémentée | `cdc4e67` |
| 10 | 15h18 | ChatGPT Codex | Écrire concurrence.php pour comparer les réservations avec et sans verrou | Gardée | Rien | `php concurrence.php` : 8 contrôles réussis, double réservation sans verrou et une seule avec verrou | `dbf10fd` |

## Bilan personnel

1.
2.
3.

## Déclaration=

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [] Je peux expliquer l'ensemble du code livré.
