# TODO.md — Bungalows de Nosy Be (TP Flight PHP, SQLite)

**Binôme :** Kiady (ETU004145) = **Personne A** · Ndroso (ETU004331) = **Personne B**
**Outils IA autorisés :** Codex Desktop ou GitHub Copilot (à déclarer dans le journal IA de chacun)

---

## 0. Comment lire ce fichier

| Symbole | Sens |
|---|---|
| 👤 **K** / 👤 **N** | tâche de **K**iady / de **N**droso (`K1.2` = Kiady, niveau 1, sous-tâche 2) |
| 📝 **Prompt** | à copier-coller dans Codex Desktop ou Copilot (mode agent) |
| ✅ **Vérifier** | jeux d'essai de l'énoncé à passer **avant** le commit |
| 🧠 **À comprendre** | ce que tu dois savoir expliquer en séance (le TP l'exige) |
| 💾 **Commit** | message proposé (court, en français) |
| 🔁 **Synchro** | point où l'un attend l'autre |

### La boucle à répéter pour CHAQUE sous-tâche

```
1. git pull --rebase                      (récupérer le travail de l'autre)
2. Copier le prompt dans l'IA              (après le « prompt de contexte », section 4)
3. Relire le code produit, le comprendre   (🧠)
4. Lancer les tests / jeux d'essai         (✅)
5. git add . && git commit -m "..."        (💾)  puis  git push
6. git log --oneline -1  → copier les 7 premiers caractères du hash
7. Noter une ligne dans TON journal de bord ET dans TON journal IA (section 2.4)
```

> Le hash n'est connu qu'**après** le commit : écris-le dans le journal, il partira avec le commit suivant (ou un petit commit `Mise à jour du journal`).

---

## 1. Vue d'ensemble : qui fait quoi

| Niveau | 👤 Kiady (A) | 👤 Ndroso (B) |
|---|---|---|
| **0** Mise en place | Dépôt, squelette des classes, contrat d'interface | Clone, installation, ses deux journaux |
| **1** Disponibilité et validation | **Validation** R1, R3, R4 + route `POST /devis` | **Disponibilité** R2 (SQL de chevauchement) |
| **2** Tarification | **Saisons, week-end, séjour minimal** R5, R6, R7 | **Remises, taxe, acompte** R8 à R12 + assemblage du devis |
| **3** Annulation et réservation sûre | **Annulation** R13, R14 + route `POST /annuler/@id` | **Réservation sûre** R9, R15 + route `POST /reserver` + `concurrence.php` |
| **Bonus** | A (prochaine arrivée libre) et B (déclencheur SQL) | — (déjà plus chargé aux niveaux 2 et 3) |
| **Questions** | Q3, Q4, Q5, Q6, question bonus | Q1, Q2, Q7 |
| **Étiquettes Git** | `niveau-1` et `niveau-3` | `niveau-2` |

> Répartition conforme à la section 1.4 de `tp-etudiant.md` (A : validation, saisons, annulation ; B : disponibilité, remises/taxe/acompte, réservation sûre). Les noms des étiquettes sont **uniques** dans le dépôt, d'où le partage `niveau-1` / `niveau-2` / `niveau-3` comme dans les journaux d'exemple. Si vous voulez rééquilibrer les bonus, échangez-les, mais notez-le dans `NOTES.md`.

### Ordre de travail et points de synchronisation

```
Étape 0 (Kiady)  ─────────────────────────────────────────────────────────────┐
                                                                               ▼
NIVEAU 1   K1.1 → K1.2 → K1.3 → K1.4        en parallèle        N1.1 → N1.2 → N1.3 → N1.4
           relectures croisées + tag niveau-1 (Kiady)
NIVEAU 2   K2.1 → K2.2 → K2.3 → K2.4        en parallèle        N2.1 → N2.2 → N2.3 → N2.4 → N2.5
                       🔁 N2.6 attend K2.2 (Saison::detail)  →  N2.6 → N2.7
           relectures croisées + tag niveau-2 (Ndroso)
NIVEAU 3   K3.1 → K3.2 → K3.3                en parallèle        N3.1 → N3.2 → N3.3 → N3.4
                       🔁 K3.4 attend N3.2 (route /reserver)
           relectures croisées + tag niveau-3 (Kiady)
BONUS (Kiady) → LIVRAISON
```

| 🔁 Synchro | Qui attend qui |
|---|---|
| Après l'étape 0 | Ndroso attend K0.3 (squelette) avant son premier prompt |
| N2.6 (assemblage du devis) | attend que Kiady ait **poussé** K2.2 (`Saison::detail`, `Saison::estHaute`) |
| K3.4 (test « recréer après annulation ») | attend que Ndroso ait poussé N3.2 (`POST /reserver`) |
| N3.3 (R9 après annulation) | attend que Kiady ait poussé K3.3 (`Annulation::annuler`) |

---

## 2. Règles de travail à deux

### 2.1 Git

1. **Toujours** `git pull --rebase` avant de commencer et avant de pousser. Jamais de `git push --force`.
2. **Un commit au minimum par sous-tâche**, poussé tout de suite (`git push`).
3. Chacun modifie **ses** fichiers. Fichiers partagés :
   - `public/index.php` : trois blocs balisés (`/devis`, `/reserver`, `/annuler`) créés à l'étape 0. Ne touche qu'au tien.
   - `NOTES.md` : chacun écrit ses sections (voir 2.3).
   - `app/views/accueil.php` : seulement Kiady (bonus A).
4. En cas de conflit : ouvre le fichier, garde **les deux** versions, `git add <fichier>`, `git rebase --continue`.
5. Dépôt **public** : aucun mot de passe, aucune clé, aucune donnée réelle.

### 2.2 Qui possède quel fichier

| Fichier | Propriétaire | Niveau |
|---|---|---|
| `src/Validation.php`, `src/Controle.php` | 👤 Kiady | 1, 2 |
| `src/Disponibilite.php` | 👤 Ndroso | 1 |
| `src/Saison.php` | 👤 Kiady | 2 |
| `src/Remise.php`, `src/Tarif.php`, `src/Devis.php` | 👤 Ndroso | 2 |
| `src/Annulation.php` | 👤 Kiady | 3 |
| `src/Reservation.php`, `concurrence.php` | 👤 Ndroso | 3 |
| `src/Recherche.php`, `bonus-declencheur.sql` | 👤 Kiady | Bonus |
| `tests/*.php` | l'auteur de la classe testée | tous |
| `journal/journal-ETU…md`, `journal/journal-ia-ETU…md` | chacun le sien | tous |

### 2.3 Qui écrit quoi dans `NOTES.md`

| Section | Qui |
|---|---|
| Répartition du travail | Kiady |
| Architecture choisie (une ligne par classe) | chacun ses classes |
| Cas limites (au moins 5) | Kiady lignes 1 à 3, Ndroso lignes 4 à 6 |
| Table de décision de l'annulation | Kiady (K3.1) |
| Réponses aux questions | Q1, Q2, Q7 : Ndroso · Q3, Q4, Q5, Q6, bonus : Kiady |
| Bogue le plus instructif | chacun le sien (5 lignes, sous son nom) |

### 2.4 Lignes de journal à copier

Journal de bord (`journal/journal-ETU004145.md` ou `journal/journal-ETU004331.md`, copié depuis `journal/modele-journal.md`) :

```
| 3 | 18/12 12h05 | 1 | Contrôle de capacité (R3) | `a1b2c3d` | Vanille 2/5 : refus | Arrondi supérieur oublié, corrigé |
```

Journal IA (`journal/journal-ia-ETU004145.md` ou `journal/journal-ia-ETU004331.md`, copié depuis `journal/modele-journal-ia.md`) :

```
| 3 | 12h00 | Copilot / Codex, modèle … | Contrôle de capacité R3 | Modifiée | Arrondi des enfants refait à la main | tests/validation.php, cas 1 à 3 | `a1b2c3d` |
```

> Si ton numéro officiel s'écrit autrement (ex. `ETU4331`), utilise-le pour les noms de fichiers.

---

## 3. Contrat d'interface (signatures communes)

C'est la réponse à « convenez ensemble des noms des méthodes avant de commencer » (TP §1.4). **Ne changez jamais ces signatures** sans en parler à l'autre.

Forme de `$demande` (fournie par `demande()` dans `public/index.php`) :
`['id_bungalow'=>int, 'nom_client'=>string, 'email'=>string, 'arrivee'=>string, 'depart'=>string, 'adultes'=>int, 'enfants'=>int]`

```php
// ---- Niveau 1 -------------------------------------------------------------
// src/Validation.php   (Kiady)
Validation::verifier(PDO $db, array $demande, string $jour): array     // liste de textes de refus (R1, R3, R4, bungalow inconnu) ; [] = valide
// src/Controle.php     (Kiady) : applique la procédure du §2.4 de l'énoncé
Controle::erreurs(PDO $db, array $demande, string $jour, ?int $ignorerId = null): array
// src/Disponibilite.php (Ndroso)
Disponibilite::estLibre(PDO $db, int $idBungalow, string $arrivee, string $depart, ?int $ignorerId = null): bool

// ---- Niveau 2 -------------------------------------------------------------
// src/Saison.php       (Kiady)
Saison::coefficient(string $nuit): int                                   // 100 | 120 | 150
Saison::estHaute(string $nuit): bool                                     // coefficient == 150
Saison::prixNuit(int $prixBase, string $nuit): int                       // R5 + R6, entier
Saison::detail(int $prixBase, string $arrivee, string $depart): array    // [[nuit, prix], ...]
Saison::contientHauteSaison(string $arrivee, string $depart): bool       // au moins une nuit haute
Saison::sejourMinimal(string $arrivee, string $depart): int              // R7 : 1 | 3 | 5
// src/Remise.php       (Ndroso)
Remise::longueDuree(int $nuits): int                                     // % : 0 | 10 | 15
Remise::fidelite(PDO $db, string $email, string $jour): int              // % : 0 | 5 | 8 (sans la règle haute saison)
Remise::choisir(int $nuits, int $pctFidelite, bool $hauteSaison): array  // ['type'=>'aucune'|'longue durée'|'fidélité', 'pct'=>int]
Remise::montant(int $sousTotal, int $pct): int                           // arrondi 0,5 vers le haut
// src/Tarif.php        (Ndroso)
Tarif::taxe(int $adultes, int $nuits): int                               // R11
Tarif::acompte(int $net, string $arrivee, string $jour): int             // R12
// src/Devis.php        (Ndroso)
Devis::calculer(PDO $db, array $demande, string $jour): array
//   -> ['nuits'=>int, 'sousTotal'=>int, 'remiseType'=>string, 'remisePct'=>int, 'remise'=>int,
//       'net'=>int, 'taxe'=>int, 'total'=>int, 'acompte'=>int, 'detail'=>[[nuit,prix],...], 'haute'=>bool]
Devis::lignes(array $devis): array                                       // paires [libellé, valeur] pour la vue

// ---- Niveau 3 -------------------------------------------------------------
// src/Annulation.php   (Kiady)
Annulation::pourcentage(int $joursAvant, bool $hauteSaison): int         // 0 | 30 | 70 | 100
Annulation::calculer(array $reservation, string $jour): array            // ['joursAvant','pct','penalite','remboursement','resteDu']
Annulation::annuler(PDO $db, int $id, string $jour): array              // ['ok'=>bool, 'texte'=>string]
// src/Reservation.php  (Ndroso)
Reservation::reserver(PDO $db, array $demande, string $jour): array     // ['ok'=>bool, 'erreurs'=>string[], 'id'=>?int, 'devis'=>?array]
```

---

## 4. Prompt de contexte (à coller au début de CHAQUE nouvelle conversation IA)

```text
CONTEXTE DU PROJET (valable pour toute la session)
Projet PHP 8.1+ « Bungalows de Nosy Be » : Flight PHP 3 + SQLite (PDO). Dossier du projet = celui qui contient composer.json.
Avant de coder, lis : tp-etudiant.md (règles R1 à R15), schema.sql, seed.sql, public/index.php, src/Base.php, src/Dates.php, app/views/accueil.php, et les classes déjà présentes dans src/ (leurs signatures font foi : ne les change pas).

Règles de code :
- Code simple, minimal, propre, commenté en français (un commentaire court par méthode, et la règle Rn appliquée).
- namespace Bungalows ; classes « final » dans src/ (chargées par Composer) ; declare(strict_types=1) en tête de fichier.
- Dates = texte AAAA-MM-JJ. Utilise Dates::lire, Dates::ecartJours, Dates::ajouter, Dates::nuits. Une nuit = la date du soir ; le jour du départ n'est PAS une nuit.
- Montants = entiers (ariary). JAMAIS de float. Arrondi au plus proche (0,5 vers le haut) : intdiv(valeur * pourcentage + moitié_du_diviseur, diviseur).
- La date du jour est toujours un PARAMÈTRE ($jour). Aucun date() dans une règle métier.
- SQL : PDO avec paramètres liés, jamais de variable concaténée dans la requête.
- Ne modifie QUE les fichiers que je te cite. Ne casse pas le code des autres classes.
- À la fin, résume en 5 lignes ce que tu as fait et liste les cas limites que tu as gérés.
```

---

## 5. Étape 0 : mise en place (avant le niveau 1)

### 👤 K0.1 — Créer le dépôt (Kiady, sans IA)

- [ ] Le **dossier du projet** est `kit-etudiant-bungalows/bungalows-nosy-be/` (celui qui contient `composer.json`) : c'est lui qui devient le dépôt.
- [ ] Créer sur GitHub/GitLab un dépôt **public, vide, sans fichier d'initialisation**, et ajouter Ndroso en collaborateur avec droit d'écriture.
- [ ] Dans le dossier du projet (vérifier que `.gitignore` existe : il doit exclure `vendor/` et la base SQLite) :

```bash
composer install
php -S localhost:8000 -t public      # vérifier que la page s'affiche
git init
git add .
git commit -m "Projet de départ"
git remote add origin <adresse-du-dépôt>
git push -u origin main
```

- [ ] Vérifier que le dépôt s'ouvre en navigation privée.
- [ ] **Copier ce fichier** à la racine du dépôt sous le nom `TODO.md` (il sert de référence aux deux et aux IA).

💾 **Commit :** `Ajout du plan de travail TODO.md` → `git push`

### 👤 N0.1 — Cloner et préparer (Ndroso, sans IA)

- [ ] `git clone <adresse-du-dépôt>` puis `composer install` puis `php -S localhost:8000 -t public` : la page s'affiche avec 3 bungalows et 10 réservations.
- [ ] Copier `journal/modele-journal.md` en `journal/journal-ETU004331.md` et `journal/modele-journal-ia.md` en `journal/journal-ia-ETU004331.md`, remplir l'en-tête (nom, numéro, binôme avec Kiady ETU004145).
- [ ] 🔁 Attendre que Kiady ait poussé **K0.3** avant le niveau 1.

💾 **Commit :** `Ajout de mes journaux` → `git pull --rebase` → `git push`

### 👤 K0.2 — Ses journaux (Kiady, sans IA)

- [ ] Copier les deux modèles en `journal/journal-ETU004145.md` et `journal/journal-ia-ETU004145.md`, remplir l'en-tête (binôme avec Ndroso ETU004331).

💾 **Commit :** `Ajout de mes journaux`

### 👤 K0.3 — Squelette des classes et zones de routes (Kiady)

📝 **Prompt :**

```text
[Colle d'abord le prompt de contexte de la section 4]

TÂCHE : préparer le squelette du projet pour que deux personnes travaillent en parallèle sans conflit. N'implémente AUCUNE règle métier.

1. Lis la section 3 « Contrat d'interface » de TODO.md. Crée dans src/ une classe par fichier : Validation, Controle, Disponibilite, Saison, Remise, Tarif, Devis, Annulation, Reservation. Chaque classe : namespace Bungalows, final, declare(strict_types=1), méthodes public static avec EXACTEMENT les signatures et types de retour du contrat. Chaque méthode a un docblock en français (rôle, règle Rn concernée, forme exacte de la valeur retournée).
2. Corps des méthodes : throw new \LogicException('À implémenter'); SAUF Disponibilite::estLibre qui retourne provisoirement true (commentaire « provisoire, remplacé par Ndroso »).
3. Dans public/index.php, juste avant Flight::start(), remplace le commentaire « À AJOUTER PAR VOUS » par trois blocs séparés par DEUX lignes vides, avec ces marqueurs en commentaire :
   // ===== ROUTE POST /devis (Kiady niveau 1, Ndroso niveau 2) =====
   // ===== ROUTE POST /reserver (Ndroso niveau 3) =====
   // ===== ROUTE POST /annuler/@id (Kiady niveau 3) =====
   Ajoute aussi « use » pour les classes que les routes utiliseront (Controle, Devis, Reservation, Annulation).
4. Crée tests/outil.php : fonction controle(string $nom, mixed $attendu, mixed $obtenu): void qui compare avec === et affiche « OK » ou « ÉCHEC » avec attendu/obtenu, et compte les échecs ; fonction bilan(): void qui affiche le total et fait exit(1) s'il y a un échec. Chaque futur test fera : require __DIR__ . '/../vendor/autoload.php'; require __DIR__ . '/outil.php';
5. Crée tests/exemple.php qui ouvre Base::enMemoire(), exécute seed.sql, et vérifie avec controle() qu'il y a 3 bungalows et 10 réservations.
Vérifie que `php tests/exemple.php` passe et que la page d'accueil s'affiche toujours.
```

✅ **Vérifier :** `php tests/exemple.php` affiche OK ; `http://localhost:8000` s'affiche toujours.
🧠 **À comprendre :** pourquoi on fixe les signatures avant de coder (chacun peut appeler la classe de l'autre dès maintenant).
💾 **Commit :** `Ajout du squelette des classes et des zones de routes` → `git push`

- [ ] 🔁 Prévenir Ndroso : le niveau 1 peut commencer.

---

# NIVEAU 1 — Disponibilité et validation

> Mme Voahangy : « Louer deux fois le même bungalow, c'est mon cauchemar. Et je reçois des demandes absurdes. »
> Rappel de la procédure (§2.4) : date invalide → **seul** ce refus s'affiche · durée, adulte et capacité s'affichent **ensemble** · séjour minimal et indisponibilité ne sont contrôlés que si la demande est **valide**.

## 👤 Fonctionnalité F1.A — Validation de la demande (R1, R3, R4) — **Kiady**

### K1.1 — Valider les dates (R1)

**Fichier :** `src/Validation.php`

📝 **Prompt :**

```text
[Colle d'abord le prompt de contexte de la section 4]

TÂCHE : dans src/Validation.php, ajoute la méthode privée (ou publique) verifierDates() qui applique la règle R1, et branche-la dans Validation::verifier(). Ne traite PAS encore la capacité ni la durée.

R1 :
- arrivée et départ sont de VRAIES dates au format AAAA-MM-JJ strict (« 2027-02-30 » et « 2027-2-5 » sont refusées). Utilise Dates::lire(), qui retourne null si la date est invalide.
- l'arrivée n'est pas dans le passé : arrivée >= $jour (arriver le jour même est permis). Compare les textes avec < et >=.
- le départ est STRICTEMENT après l'arrivée.
Garde-fou : si $jour lui-même n'est pas une vraie date, retourne le refus « La date du jour est invalide. » (sinon Dates::ecartJours plante sur null).

Contrat : Validation::verifier(PDO $db, array $demande, string $jour): array retourne une liste de textes de refus, [] si tout va bien.
Règle d'affichage : si UNE date est invalide, ne retourne QUE le refus de date (pas d'autres refus). Un message clair par cas : « La date d'arrivée n'est pas une date valide (AAAA-MM-JJ). », « La date de départ… », « L'arrivée ne peut pas être dans le passé. », « Le départ doit être strictement après l'arrivée. »

Crée tests/validation.php (require autoload + tests/outil.php) avec Base::enMemoire() + seed.sql, et vérifie avec controle() ces cas, $jour = '2026-12-18', bungalow 2 (Vanille), 2 adultes, 0 enfant :
- 2027-02-30 → 2027-03-04 : un refus de date ;
- 2027-2-5 → 2027-02-08 : un refus de date ;
- 2027-02-10 → 2027-02-10 : refus « départ pas après l'arrivée » ;
- 2026-12-10 → 2026-12-12 : refus « arrivée dans le passé » ;
- 2026-12-18 → 2026-12-20 : accepté (arrivée le jour même) ;
- 2027-02-10 → 2027-02-13 : accepté.
```

✅ **Vérifier :** `php tests/validation.php` → tout OK. Le 30 février doit aussi être refusé via `curl` (voir K1.4).
🧠 **À comprendre :** pourquoi `Dates::lire('2027-2-5')` renvoie `null` ; pourquoi comparer deux textes `AAAA-MM-JJ` avec `<` fonctionne.
🗒️ **NOTES.md :** cas limite n°1 → R1, « `$jour` invalide », décision « refus dédié », vérifié par `tests/validation.php`.
💾 **Commit :** `Ajout de la validation des dates (R1)`
- [ ] Terminé (testé, commit poussé, journaux à jour)

### K1.2 — Capacité, au moins un adulte, durée maximale, bungalow inconnu (R3, R4)

**Fichier :** `src/Validation.php` (même fichier, nouvelle partie)

📝 **Prompt :**

```text
[Colle d'abord le prompt de contexte de la section 4]

TÂCHE : complète Validation::verifier() dans src/Validation.php (les dates R1 sont déjà gérées : ne les modifie pas).

Ordre dans verifier() :
1. Le bungalow existe (SELECT dans la table bungalow, requête préparée). Sinon retourne UNIQUEMENT « Ce bungalow n'existe pas. ».
2. Dates (R1, déjà fait) : si refus de date, retourne seulement ceux-là.
3. Sinon, contrôle ENSEMBLE et accumule tous les refus qui se cumulent :
   - R4 durée : plus de 30 nuits (Dates::ecartJours(arrivee, depart) > 30) → « Un séjour dure 30 nuits au plus. »
   - R4 adulte : adultes < 1 → « Il faut au moins un adulte. »
   - R3 capacité : places = adultes + enfants/2 ARRONDI À L'ENTIER SUPÉRIEUR (deux enfants = une place ; 5 enfants = 3 places). Calcul entier : adultes + intdiv(enfants + 1, 2). Si places > capacité du bungalow → « Capacité dépassée : X places demandées pour Y. »
   Pas de float.

Complète tests/validation.php, $jour = '2026-12-18' :
- Ylang(1), séjour 2027-02-10 → 2027-02-13, 2 adultes / 1 enfant → refus capacité (3 places pour 2)
- Vanille(2) même séjour, 2 / 4 → accepté (2 + 2 = 4 places)
- Vanille 2 / 5 → refus capacité (2 + 3 = 5 pour 4)
- Vanille 0 / 1 → UN SEUL refus : au moins un adulte
- Vanille 2027-02-10 → 2027-03-13, 2 / 0 → refus plus de 30 nuits
- Vanille 2027-02-10 → 2027-03-12 (30 nuits), 2 / 0 → accepté
- Vanille 0 / 20 sur 31 nuits → trois refus en même temps (durée, adulte, capacité)
- id_bungalow = 99 → « Ce bungalow n'existe pas. »
```

✅ **Vérifier :** jeux d'essai 1 à 4, 7 de l'énoncé (voir K1.4). `php tests/validation.php` tout OK.
🧠 **À comprendre :** l'arrondi supérieur sans float (`intdiv($e + 1, 2)`) ; pourquoi les refus de capacité/durée/adulte s'affichent ensemble mais pas avec une date invalide.
💾 **Commit :** `Ajout du contrôle de capacité, d'adulte et de durée (R3, R4)`
- [ ] Terminé (testé, commit poussé, journaux à jour)

### K1.3 — Orchestration `Controle::erreurs` et route `POST /devis` (version niveau 1)

**Fichiers :** `src/Controle.php`, `public/index.php` (bloc `/devis`)

📝 **Prompt :**

```text
[Colle d'abord le prompt de contexte de la section 4]

TÂCHE 1 — src/Controle.php : implémente Controle::erreurs(PDO $db, array $demande, string $jour, ?int $ignorerId = null): array, qui applique la procédure du §2.4 de tp-etudiant.md :
a) $erreurs = Validation::verifier($db, $demande, $jour). Si non vide, retourne-la tout de suite (la demande n'est pas valide).
b) Sinon (demande valide), vérifie la disponibilité avec Disponibilite::estLibre($db, id_bungalow, arrivee, depart, $ignorerId). Si false → « Le bungalow est occupé ou fermé sur cette période. »
c) (Le séjour minimal R7 sera ajouté plus tard, au niveau 2 : laisse un commentaire « R7 ici ».)
Retourne la liste des refus ([] si acceptable). Aucune logique de règle dans la route.

TÂCHE 2 — public/index.php, dans le bloc balisé « ROUTE POST /devis » : écris la route Flight::route('POST /devis', ...) COURTE : ouvre la base avec Base::ouvrir(), lit demande() et jourDuFormulaire(), appelle Controle::erreurs(). Puis appelle page([...]) en passant :
- 'saisie' => la demande (pour réafficher le formulaire),
- 'resultat' => ['erreurs' => $erreurs, 'lignes' => [], 'detail' => [], 'reservable' => false],
- 'message' => si aucune erreur : ['type' => 'ok', 'texte' => 'Demande acceptable.'], sinon null.
Ne touche pas aux deux autres blocs de routes.
```

✅ **Vérifier :** lancer le serveur, remplir le formulaire : un refus de capacité s'affiche en rouge ; un séjour valide affiche « Demande acceptable. » (la disponibilité est provisoire à `true` tant que Ndroso n'a pas poussé N1.2).
🧠 **À comprendre :** pourquoi la route reste courte et où vit la règle ; ce que fait `$extra + [...]` dans `page()`.
💾 **Commit :** `Ajout de la route POST /devis et du contrôle de la demande`
- [ ] Terminé (testé, commit poussé, journaux à jour)

### K1.4 — Jeux d'essai complets du niveau 1 (partie validation + `curl`)

📝 **Prompt :**

```text
[Colle d'abord le prompt de contexte de la section 4]

TÂCHE : écris tests/niveau1_validation.php qui exécute Controle::erreurs() sur Base::enMemoire() + seed.sql avec $jour = '2026-12-18' et vérifie, pour chaque ligne, si la liste d'erreurs est vide (accepté) ou non (refus) et que le refus contient le bon mot-clé :
1. Ylang(1), 2027-02-10 → 2027-02-13, 2 ad / 1 enf : refus capacité
2. Vanille(2), idem, 2 / 4 : accepté
3. Vanille, idem, 2 / 5 : refus capacité
4. Vanille, idem, 0 / 1 : refus « au moins un adulte »
5. Vanille, 2027-02-30 → 2027-03-04, 2 / 0 : refus date invalide
6. Vanille, 2027-02-10 → 2027-02-10, 2 / 0 : refus départ pas après l'arrivée
7. Vanille, 2027-02-10 → 2027-03-13, 2 / 0 : refus plus de 30 nuits
8. Ylang, 2026-12-10 → 2026-12-12, 2 / 0 : refus arrivée dans le passé
Ajoute en commentaire en haut du fichier la commande curl pour le cas 5 :
curl -X POST http://localhost:8000/devis -d "id_bungalow=2&nom_client=Test&email=t@exemple.mg&arrivee=2027-02-30&depart=2027-03-04&adultes=2&enfants=0&jour=2026-12-18"
(Les cas 9 à 15 de l'énoncé, sur la disponibilité, sont testés par Ndroso.)
```

✅ **Vérifier :** `php tests/niveau1_validation.php` tout OK, et le `curl` renvoie une page contenant « pas une date valide ».
💾 **Commit :** `Ajout des jeux d'essai du niveau 1 (validation)`
- [ ] Terminé (testé, commit poussé, journaux à jour)

---

## 👤 Fonctionnalité F1.B — Disponibilité (R2) — **Ndroso**

### N1.1 — Le tableau et la condition de chevauchement (à la main, sans code)

> Le TP demande de compléter ce tableau **à la main** et de dessiner deux segments sur une droite avant de coder.

- [ ] Compléter (O/N) :

| Période 1 | Période 2 | Chevauchement ? |
|---|---|---|
| 10 → 14 janvier | 14 → 16 janvier | |
| 10 → 14 janvier | 13 → 15 janvier | |
| 10 → 20 janvier | 12 → 13 janvier | |
| 10 → 12 janvier | 10 → 12 janvier | |

- [ ] **Question 1** : trouver la condition unique à **deux comparaisons** qui couvre les 4 cas. L'écrire dans `NOTES.md` (réponse Q1) avec le dessin des segments (en ASCII).
- [ ] *(Optionnel)* faire vérifier ta réponse par l'IA **sans qu'elle te donne la solution** :

📝 **Prompt de vérification :**

```text
Je fais un TP et je dois trouver moi-même la condition de chevauchement de deux séjours [a1, d1) et [a2, d2) (nuits : l'arrivée est incluse, le départ est exclu). Voici ma condition : « <COLLE ICI TA CONDITION> ». Teste-la sur ces 4 cas : (10→14 vs 14→16), (10→14 vs 13→15), (10→20 vs 12→13), (10→12 vs 10→12). Dis-moi seulement pour chaque cas si ma condition donne le bon résultat (chevauchement attendu : non, oui, oui, oui) et, si elle est fausse, pose-moi une question qui me met sur la voie. Ne me donne pas la condition complète.
```

🧠 **À comprendre :** un départ le jour J et une arrivée le jour J ne se chevauchent pas ; les bornes sont strictes (`<`, `>`).
💾 **Commit :** `Ajout de la condition de chevauchement et de la réponse Q1 dans NOTES.md`
- [ ] Terminé

### N1.2 — Disponibilité sur les réservations confirmées (R2, SQL)

**Fichier :** `src/Disponibilite.php`

📝 **Prompt :**

```text
[Colle d'abord le prompt de contexte de la section 4]

TÂCHE : implémente Disponibilite::estLibre(PDO $db, int $idBungalow, string $arrivee, string $depart, ?int $ignorerId = null): bool dans src/Disponibilite.php (remplace le corps provisoire). Dans cette étape, seulement les RÉSERVATIONS (les fermetures viennent à l'étape suivante).

Règle R2 : deux séjours se chevauchent s'ils ont au moins une nuit en commun. Condition de chevauchement que j'ai trouvée (à utiliser telle quelle) : « <COLLE ICI TA CONDITION DE N1.1, ex. arrivee_existante < depart_demandé ET depart_existant > arrivee_demandée > ». Seules les réservations de statut 'CONFIRMEE' comptent (une réservation 'ANNULEE' ne bloque pas).

Contraintes :
- UNE seule requête SQL qui COMPTE (COUNT(*)) les réservations en conflit, avec paramètres liés. AUCUNE boucle PHP sur toutes les réservations.
- Si $ignorerId n'est pas null, la réservation portant cet id est ignorée (utile pour modifier un séjour existant). Écris-le proprement (ex. condition « id <> :ignorer » ajoutée seulement si besoin, ou « (:ignorer IS NULL OR id <> :ignorer) »).
- Retourne true si le compteur vaut 0.
- Commentaire expliquant pourquoi on utilise < et > et non <= et >=.

Crée tests/disponibilite.php (autoload + outil.php, Base::enMemoire() + seed.sql) :
- Ylang(1) 2027-01-14 → 2027-01-16 : false (séjour de Rasoa)
- Ylang 2027-01-13 → 2027-01-15 : false (une nuit en commun)
- Ylang 2027-01-12 → 2027-01-16 : false
- Ylang 2027-01-16 → 2027-01-18 : true (arrivée le jour d'un départ)
- Ylang 2027-01-08 → 2027-01-10 : true (départ le jour d'une arrivée)
- Ylang 2027-01-10 → 2027-01-14 avec ignorerId = id de la réservation de Rakoto sur ces dates : true
- Après un UPDATE qui passe la réservation de Rasoa en 'ANNULEE' : Ylang 2027-01-14 → 2027-01-16 : true
```

✅ **Vérifier :** `php tests/disponibilite.php` tout OK.
🧠 **À comprendre :** pourquoi `<=` rendrait le départ et l'arrivée du même jour incompatibles ; pourquoi on filtre sur le statut.
💾 **Commit :** `Ajout du contrôle de disponibilité des réservations (R2)`
- [ ] Terminé (testé, commit poussé, journaux à jour)

### N1.3 — Les fermetures bloquent comme des réservations (R2)

**Fichier :** `src/Disponibilite.php`

📝 **Prompt :**

```text
[Colle d'abord le prompt de contexte de la section 4]

TÂCHE : dans src/Disponibilite.php, étends Disponibilite::estLibre() pour que les périodes de FERMETURE (table fermeture : id_bungalow, debut inclus, fin EXCLUE) bloquent exactement comme des réservations, avec les mêmes bornes (une arrivée le jour de `fin` est possible, un départ le jour de `debut` aussi).

Contraintes :
- Toujours UNE seule requête SQL préparée à paramètres liés, qui additionne deux sous-requêtes COUNT(*) : SELECT (SELECT COUNT(*) FROM reservation WHERE …) + (SELECT COUNT(*) FROM fermeture WHERE …). N'utilise PAS de JOIN entre reservation et fermeture : il compterait deux fois les fermetures qui touchent une réservation (bogue déjà rencontré).
- Les fermetures ne dépendent pas du statut ; $ignorerId ne s'applique qu'aux réservations.
- Garde le code court et commenté.

Complète tests/disponibilite.php (Base::enMemoire() + seed.sql ; fermeture de Vanille(2) du 2027-03-01 inclus au 2027-03-08 exclu) :
- Vanille 2027-03-02 → 2027-03-04 : false (fermeture)
- Vanille 2027-02-27 → 2027-03-01 : true (départ le jour de la fermeture)
- Vanille 2027-03-08 → 2027-03-10 : true (arrivée le jour de la réouverture)
- Vanille 2027-02-28 → 2027-03-10 : false (englobe la fermeture)
- Les tests de N1.2 passent toujours.
```

✅ **Vérifier :** `php tests/disponibilite.php` tout OK.
🧠 **À comprendre :** pourquoi un `JOIN` fausserait le compte ; ce que veut dire « fin exclue ».
💾 **Commit :** `Ajout des périodes de fermeture dans la disponibilité`
- [ ] Terminé (testé, commit poussé, journaux à jour)

### N1.4 — Jeux d'essai 9 à 15, route de bout en bout, Question 2

📝 **Prompt :**

```text
[Colle d'abord le prompt de contexte de la section 4]

TÂCHE : écris tests/niveau1_disponibilite.php qui passe par Controle::erreurs() (Base::enMemoire() + seed.sql, $jour = '2026-12-18', 2 adultes, 0 enfant) et vérifie accepté / refus « occupé » pour :
9.  Ylang(1) 2027-01-14 → 2027-01-16 : refus occupé
10. Ylang 2027-01-13 → 2027-01-15 : refus occupé
11. Ylang 2027-01-12 → 2027-01-16 : refus occupé
12. Ylang 2027-01-16 → 2027-01-18 : accepté
13. Vanille(2) 2027-03-02 → 2027-03-04 : refus occupé (fermeture)
14. Vanille 2027-02-27 → 2027-03-01 : accepté
15. Vanille 2027-03-08 → 2027-03-10 : accepté
Ne modifie aucun autre fichier.
```

- [ ] Tester aussi à la main dans la page (cas 9 et 13).
- [ ] **Question 2** → `NOTES.md` : pourquoi accepter une arrivée le jour d'un départ ? Exemple de la vie réelle (à écrire toi-même).
- [ ] `NOTES.md` : une ligne dans « Architecture » pour `Disponibilite`, et le cas limite n°4 (ex. « fermeture + réservation voisine : pas de double comptage »).

✅ **Vérifier :** `php tests/niveau1_disponibilite.php` tout OK.
💾 **Commit :** `Ajout des jeux d'essai de disponibilité et de la réponse Q2`
- [ ] Terminé (testé, commit poussé, journaux à jour)

---

## 🤝 Fin du niveau 1 : relectures croisées et étiquette

### R1.K — Kiady relit le code de Ndroso (`Disponibilite.php`)

📝 **Prompt (l'IA aide à relire, c'est toi qui décides) :**

```text
Je suis le RELECTEUR (pas l'auteur). Lis src/Disponibilite.php et tests/disponibilite.php. Vérifie point par point : (1) comparaisons strictes < et > (pas <=) ; (2) filtre sur statut 'CONFIRMEE' ; (3) fermetures non comptées deux fois (pas de JOIN) ; (4) paramètres liés partout ; (5) $ignorerId géré ; (6) aucune boucle PHP sur les réservations ; (7) commentaires clairs. Réponds par une liste « problème / ligne / correction proposée ». Ne modifie aucun fichier.
```

- [ ] Noter **une remarque** dans ton journal (« Relectures croisées », niveau 1, hash relu) et la transmettre à Ndroso.
💾 **Commit :** `Relecture croisée niveau 1 : remarque sur la disponibilité` (si tu corriges toi-même, mets le hash de la suite dans le journal)

### R1.N — Ndroso relit le code de Kiady (`Validation.php`, `Controle.php`)

📝 **Prompt :**

```text
Je suis le RELECTEUR (pas l'auteur). Lis src/Validation.php, src/Controle.php, la route POST /devis dans public/index.php et tests/validation.php. Vérifie : (1) lecture strictement AAAA-MM-JJ (2027-2-5 refusée) ; (2) séparation lecture du format / règle métier ; (3) $jour invalide géré ; (4) arrondi supérieur des enfants sans float ; (5) refus de date seul, refus durée/adulte/capacité groupés ; (6) la route est courte et sans règle métier. Réponds par une liste « problème / ligne / correction proposée ». Ne modifie aucun fichier.
```

- [ ] Noter **une remarque** dans ton journal (niveau 1, hash relu) et la transmettre à Kiady.
- [ ] Kiady applique la correction éventuelle et note le **hash de la suite donnée** dans son journal.

### T1 — Étiquette `niveau-1` (👤 Kiady)

```bash
git pull --rebase
git log --oneline -5        # repérer le hash du dernier commit du niveau 1
git tag niveau-1 <hash>
git push --tags
```

- [ ] Noter l'étiquette et son hash dans « Étiquettes de fin de niveau posées par moi » (journal de Kiady).

---

# NIVEAU 2 — Tarification

> Mme Voahangy : « Les prix changent selon la saison, le week-end coûte plus cher. Les séjours longs ont une remise, mes clients fidèles aussi, mais je ne veux pas tout cumuler. À Noël, personne ne vient pour une nuit. Et je veux un acompte. »

**Ordre de calcul (à garder en tête) :**
```
nuits → prix de chaque nuit → sous-total
      → remise de durée ? remise de fidélité (sauf haute saison) ? → la plus forte
      → net → taxe → total → acompte
```
Vocabulaire : **sous-total** = somme des nuits · **net** = sous-total − remise · **total** = net + taxe.

## 👤 Fonctionnalité F2.A — Saisons, week-end, séjour minimal (R5, R6, R7) — **Kiady**

### K2.1 — Saison d'une nuit (R5)

**Fichier :** `src/Saison.php`

📝 **Prompt :**

```text

CONTEXTE DU PROJET (valable pour toute la session)
Projet PHP 8.1+ « Bungalows de Nosy Be » : Flight PHP 3 + SQLite (PDO). Dossier du projet = celui qui contient composer.json.
Avant de coder, lis : tp-etudiant.md (règles R1 à R15), schema.sql, seed.sql, public/index.php, src/Base.php, src/Dates.php, app/views/accueil.php, et les classes déjà présentes dans src/ (leurs signatures font foi : ne les change pas).

Règles de code :
- Code simple, minimal, propre, commenté en français (un commentaire court par méthode, et la règle Rn appliquée).
- namespace Bungalows ; classes « final » dans src/ (chargées par Composer) ; declare(strict_types=1) en tête de fichier.
- Dates = texte AAAA-MM-JJ. Utilise Dates::lire, Dates::ecartJours, Dates::ajouter, Dates::nuits. Une nuit = la date du soir ; le jour du départ n'est PAS une nuit.
- Montants = entiers (ariary). JAMAIS de float. Arrondi au plus proche (0,5 vers le haut) : intdiv(valeur * pourcentage + moitié_du_diviseur, diviseur).
- La date du jour est toujours un PARAMÈTRE ($jour). Aucun date() dans une règle métier.
- SQL : PDO avec paramètres liés, jamais de variable concaténée dans la requête.
- Ne modifie QUE les fichiers que je te cite. Ne casse pas le code des autres classes.
- À la fin, résume en 5 lignes ce que tu as fait et liste les cas limites que tu as gérés.

[Colle d'abord le prompt de contexte de la section 4]

TÂCHE : dans src/Saison.php, implémente Saison::coefficient(string $nuit): int et Saison::estHaute(string $nuit): bool (R5). La saison dépend de la date de CHAQUE nuit, indépendamment de l'année.
- haute (150) : du 15 juillet au 15 septembre, et du 15 décembre au 5 janvier (bornes incluses)
- moyenne (120) : du 1er mai au 14 juillet, et du 16 septembre au 30 novembre
- basse (100) : le reste (6 janvier au 30 avril, 1er au 14 décembre)
Astuce de conception : extrais « MM-JJ » (substr($nuit, 5)) et compare les textes ; la haute saison de fin d'année utilise « OU » (>= '12-15' OU <= '01-05'), pas « ET ». Définis les bornes en constantes nommées (pas de nombres écrits en dur dans plusieurs endroits). estHaute() = (coefficient == 150).

Crée tests/saison.php (autoload + outil.php) et vérifie coefficient() pour : 2027-04-30→100 ; 05-01→120 ; 07-14→120 ; 07-15→150 ; 09-15→150 ; 09-16→120 ; 11-30→120 ; 12-01→100 ; 12-14→100 ; 12-15→150 ; 2028-01-05→150 ; 2028-01-06→100 (toutes en 2027 sauf indication).
```

✅ **Vérifier :** `php tests/saison.php` tout OK.
🧠 **À comprendre :** pourquoi « du 15 décembre au 5 janvier » se teste avec **ou** ; ce que vaut l'année (rien).
💾 **Commit :** `Ajout de la saison de chaque nuit (R5)`
- [ ] Terminé (testé, commit poussé, journaux à jour)

### K2.2 — Prix d'une nuit, week-end, détail nuit par nuit (R6)

**Fichier :** `src/Saison.php`
🔁 **Dès que c'est poussé, préviens Ndroso : il en a besoin pour N2.6.**

📝 **Prompt :**

```text
[Colle d'abord le prompt de contexte de la section 4]

TÂCHE : dans src/Saison.php (R6), implémente :
- Saison::prixNuit(int $prixBase, string $nuit): int : prix = base × saison% × weekend% / 10 000, arrondi à l'ariary le plus proche (0,5 vers le haut), EN ENTIERS : intdiv($prixBase * $saison * $weekend + 5000, 10000). saison% = coefficient() (100/120/150). weekend% = 120 pour les nuits du VENDREDI et du SAMEDI (utilise Dates::lire($nuit)->format('N') : 5 = vendredi, 6 = samedi), sinon 100. La majoration week-end se MULTIPLIE avec la saison.
- Saison::detail(int $prixBase, string $arrivee, string $depart): array : retourne la liste de paires [nuit, prix] pour chaque nuit (Dates::nuits), au format attendu par la vue (resultat['detail']).

Ajoute à tests/saison.php (Vanille, prix de base 180000) :
- prixNuit(180000, '2027-02-04') = 180000 (jeudi, basse saison)
- prixNuit(180000, '2027-02-05') = 216000 (vendredi)
- prixNuit(180000, '2027-02-06') = 216000 (samedi)
- prixNuit(180000, '2027-07-16') = 324000 (vendredi, haute saison)
- prixNuit(120000, '2027-02-06') = 144000
- detail(180000, '2027-02-04', '2027-02-07') = [['2027-02-04',180000],['2027-02-05',216000],['2027-02-06',216000]] et la somme des prix = 612000
- detail(180000, '2027-12-28', '2028-01-03') : 6 nuits, somme = 1728000
```

✅ **Vérifier :** `php tests/saison.php` tout OK (exemples A et H de l'énoncé).
🧠 **À comprendre :** pourquoi aucun `float` (`0.1 + 0.2 !== 0.3`) ; comment `+ 5000` donne l'arrondi « 0,5 vers le haut » avec des entiers.
🗒️ **NOTES.md :** cas limite n°2 → R6, « nuit de vendredi en haute saison : les deux majorations se multiplient » (324 000).
💾 **Commit :** `Ajout du prix d'une nuit avec saison et week-end (R5, R6)` → `git push` → 🔁 prévenir Ndroso
- [ ] Terminé (testé, commit poussé, journaux à jour)

### K2.3 — Séjour minimal et détection de haute saison (R7)

**Fichier :** `src/Saison.php`

📝 **Prompt :**

```text
[Colle d'abord le prompt de contexte de la section 4]

TÂCHE : dans src/Saison.php, implémente :
- Saison::contientHauteSaison(string $arrivee, string $depart): bool : true si AU MOINS UNE nuit du séjour est de haute saison.
- Saison::sejourMinimal(string $arrivee, string $depart): int (R7) : 5 nuits si au moins une nuit tombe entre le 24 décembre et le 1er janvier (inclus) ; sinon 3 nuits si au moins une nuit est de haute saison ; sinon 1. L'exigence la PLUS FORTE s'applique.
Piège à éviter : tester TOUTES les nuits (ne pas s'arrêter à la première nuit de haute saison : une nuit du 24 décembre peut venir après). Périodes de fin d'année en « MM-JJ » : >= '12-24' OU <= '01-01'.

Ajoute à tests/saison.php :
- sejourMinimal('2027-12-24', '2027-12-27') = 5
- sejourMinimal('2027-12-20', '2027-12-23') = 3 (haute saison, hors période de Noël)
- sejourMinimal('2027-07-14', '2027-07-16') = 3 (la nuit du 15 est haute)
- sejourMinimal('2027-02-10', '2027-02-12') = 1
- sejourMinimal('2027-12-22', '2027-12-25') = 5 (la nuit du 24 est dans la période, après des nuits de simple haute saison)
- sejourMinimal('2027-12-31', '2028-01-02') = 5 (nuits du 31 et du 1er)
- sejourMinimal('2028-01-01', '2028-01-03') = 5 (la nuit du 1er janvier est incluse)
- sejourMinimal('2028-01-02', '2028-01-04') = 3
- contientHauteSaison('2027-07-14','2027-07-15') = false (une seule nuit, le 14, moyenne) ; contientHauteSaison('2027-07-14','2027-07-16') = true
```

✅ **Vérifier :** `php tests/saison.php` tout OK.
🧠 **À comprendre :** « au moins une nuit » = on teste **toutes** les nuits (annexe de l'énoncé) ; la différence avec R14, où seule la nuit d'**arrivée** compte.
🗒️ **NOTES.md :** cas limite n°3 → R7, « 22 → 25 décembre : la nuit du 24 impose 5 nuits », vérifié par `tests/saison.php`.
💾 **Commit :** `Ajout du séjour minimal (R7)`
- [ ] Terminé (testé, commit poussé, journaux à jour)

### K2.4 — Brancher le séjour minimal dans `Controle::erreurs`

**Fichier :** `src/Controle.php`

📝 **Prompt :**

```text
[Colle d'abord le prompt de contexte de la section 4]

TÂCHE : dans src/Controle.php, complète Controle::erreurs() : une fois la demande VALIDE (Validation::verifier() renvoie []), contrôle ENSUITE ces deux refus, qui peuvent s'afficher ensemble :
- séjour minimal (R7) : nuits = Dates::ecartJours(arrivee, depart) ; si nuits < Saison::sejourMinimal(arrivee, depart) → « Séjour minimal : X nuits pour cette période. » (X = minimum requis)
- disponibilité (R2, déjà présent) : « Le bungalow est occupé ou fermé sur cette période. »
Si la demande n'est pas valide, aucun de ces deux contrôles n'est exécuté. Ne change pas les signatures.

Crée tests/niveau2_minimal.php (Base::enMemoire() + seed.sql, $jour = '2026-12-18', Vanille(2), 2 adultes, inconnu) :
- 2027-12-24 → 2027-12-27 : refus (5 nuits minimum)
- 2027-07-14 → 2027-07-16 : refus (3 nuits minimum)
- 2027-12-20 → 2027-12-23 : accepté
- Cas combiné : Vanille 2027-03-02 → 2027-03-03 (1 nuit, pendant la fermeture, hors haute saison) → refus occupé uniquement ; puis une demande en haute saison ET pendant une fermeture ajoutée dans le test → les DEUX refus s'affichent.
```

✅ **Vérifier :** `php tests/niveau2_minimal.php` tout OK ; essai à la main dans la page.
💾 **Commit :** `Ajout du contrôle du séjour minimal dans la procédure de demande`
- [ ] Terminé (testé, commit poussé, journaux à jour)

---

## 👤 Fonctionnalité F2.B — Remises, taxe, acompte (R8 à R12) — **Ndroso**

> Tu peux faire N2.1 à N2.5 **sans attendre Kiady** (elles ne dépendent pas de `Saison`). Seule N2.6 a besoin de lui.

### N2.1 — Remise de longue durée et arrondi du montant (R8, R10)

**Fichier :** `src/Remise.php`

📝 **Prompt :**

```text
[Colle d'abord le prompt de contexte de la section 4]

TÂCHE : dans src/Remise.php, implémente :
- Remise::longueDuree(int $nuits): int : retourne le POURCENTAGE de remise de longue durée : 15 à partir de 14 nuits, 10 à partir de 7 nuits, sinon 0. Pourcentages en constantes nommées, définis une seule fois.
- Remise::montant(int $sousTotal, int $pct): int : montant de la remise en ariary = sous_total × pct / 100 arrondi à l'ariary le plus proche (0,5 vers le haut), EN ENTIERS : intdiv($sousTotal * $pct + 50, 100). Aucun float.

Crée tests/remise.php (autoload + outil.php) :
- longueDuree : 6→0 ; 7→10 ; 13→10 ; 14→15 ; 30→15
- montant(1332000, 10) = 133200 ; montant(3700000, 15) = 555000 ; montant(936000, 8) = 74880 ; montant(936000, 5) = 46800
- arrondi : montant(1010, 5) = 51 (50,5 arrondi vers le haut) ; montant(1001, 5) = 50 ; montant(0, 10) = 0
```

✅ **Vérifier :** `php tests/remise.php` tout OK.
🧠 **À comprendre :** la formule d'arrondi entier ; pourquoi 14 nuits donne 15 % et non 10 %.
💾 **Commit :** `Ajout de la remise de longue durée et de l'arrondi (R8, R10)`
- [ ] Terminé (testé, commit poussé, journaux à jour)

### N2.2 — Remise de fidélité : compter les séjours terminés (R9, SQL)

**Fichier :** `src/Remise.php`

📝 **Prompt :**

```text
[Colle d'abord le prompt de contexte de la section 4]

TÂCHE : dans src/Remise.php, implémente Remise::fidelite(PDO $db, string $email, string $jour): int (R9). Retourne 5 si le client a au moins 2 séjours terminés, 8 à partir de 5, sinon 0. (La règle « pas de fidélité en haute saison » est traitée ailleurs : ici on ne regarde PAS la saison.)
- Séjour terminé = réservation 'CONFIRMEE' dont le DÉPART est <= $jour (à la date du jour ou avant). Un séjour annulé ou futur ne compte pas.
- Le client est identifié par le courriel, majuscules et espaces autour ignorés : compare LOWER(TRIM(email)) en SQL avec la valeur nettoyée en PHP (trim + mb_strtolower).
- UNE requête SQL COUNT(*) préparée, paramètres liés. Pourcentages (5, 8) et seuils (2, 5) en constantes nommées, définis UNE seule fois (pas de pourcentage écrit en dur à deux endroits).

Ajoute à tests/remise.php (Base::enMemoire() + seed.sql) :
- fidelite('faly@exemple.mg', '2026-12-18') = 8 (5 séjours terminés) ; avec '  FALY@Exemple.MG ' = 8
- fidelite('rakoto@exemple.mg', '2026-12-18') = 5 (2 terminés ; le séjour de janvier 2027 est futur)
- fidelite('rasoa@exemple.mg', '2026-12-18') = 0 ; fidelite('inconnu@exemple.mg', '2026-12-18') = 0
- bornes (départ = date du jour) : Rakoto, jour '2026-06-13' = 5 ; jour '2026-06-12' = 0 ; Faly jour '2026-09-10' = 8 ; jour '2026-09-09' = 5
- un séjour passé mis en 'ANNULEE' (UPDATE dans le test) ne compte plus
```

✅ **Vérifier :** `php tests/remise.php` tout OK.
🧠 **À comprendre :** pourquoi `depart <= jour` ; pourquoi on normalise le courriel des deux côtés.
💾 **Commit :** `Ajout de la remise de fidélité (R9)`
- [ ] Terminé (testé, commit poussé, journaux à jour)

### N2.3 — Choisir la remise : non cumulable et non applicable (R10)

**Fichier :** `src/Remise.php`

📝 **Prompt :**

```text
[Colle d'abord le prompt de contexte de la section 4]

TÂCHE : dans src/Remise.php, implémente Remise::choisir(int $nuits, int $pctFidelite, bool $hauteSaison): array qui retourne ['type' => 'aucune' | 'longue durée' | 'fidélité', 'pct' => int].
Règles :
- R9 « non applicable » : si $hauteSaison est true (au moins une nuit de haute saison), la fidélité est ignorée (comptée comme 0).
- R10 « non cumulables » : on applique la remise au pourcentage le plus fort entre longue durée (Remise::longueDuree($nuits)) et fidélité. En cas d'ÉGALITÉ de pourcentage, la remise de longue durée est retenue.
- Si les deux valent 0 : type 'aucune', pct 0.

Ajoute à tests/remise.php :
- choisir(7, 8, false) = longue durée 10 (10 > 8, exemple C)
- choisir(5, 8, false) = fidélité 8 (exemple D)
- choisir(5, 5, false) = fidélité 5 (exemple D2)
- choisir(5, 8, true) = aucune 0 (exemple E : haute saison)
- choisir(7, 10, false) = longue durée 10 (égalité : la longue durée gagne)
- choisir(3, 0, false) = aucune 0
```

✅ **Vérifier :** `php tests/remise.php` tout OK.
🧠 **À comprendre (Question 3, pour Kiady) :** différence « non cumulable » (on a deux remises possibles, on garde la plus forte) / « non applicable » (la règle ne s'applique pas du tout).
💾 **Commit :** `Ajout du choix de la remise la plus forte (R9, R10)`
- [ ] Terminé (testé, commit poussé, journaux à jour)

### N2.4 — Taxe de séjour (R11)

**Fichier :** `src/Tarif.php`

📝 **Prompt :**

```text
[Colle d'abord le prompt de contexte de la section 4]

TÂCHE : dans src/Tarif.php, implémente Tarif::taxe(int $adultes, int $nuits): int (R11) : 2 000 Ar par ADULTE et par nuit, comptée sur les 7 PREMIÈRES nuits seulement (min($nuits, 7)). Les enfants sont exonérés (ils ne sont pas un paramètre). La taxe n'est jamais remisée et se paie sur place. Constantes nommées pour 2000 et 7.

Crée tests/tarif.php (autoload + outil.php) :
- taxe(2, 3) = 12000 ; taxe(2, 7) = 28000 ; taxe(2, 14) = 28000 ; taxe(3, 5) = 30000 ; taxe(2, 6) = 24000 ; taxe(1, 30) = 14000
```

✅ **Vérifier :** `php tests/tarif.php` tout OK.
🧠 **À comprendre (Question 4, pour Kiady) :** pourquoi la taxe de 14 nuits vaut 28 000 Ar.
💾 **Commit :** `Ajout de la taxe de séjour (R11)`
- [ ] Terminé (testé, commit poussé, journaux à jour)

### N2.5 — Acompte (R12)

**Fichier :** `src/Tarif.php`

📝 **Prompt :**

```text
[Colle d'abord le prompt de contexte de la section 4]

TÂCHE : dans src/Tarif.php, implémente Tarif::acompte(int $net, string $arrivee, string $jour): int (R12).
- Si l'arrivée est dans MOINS de 7 jours à la date du jour (Dates::ecartJours($jour, $arrivee) < 7) : le NET ENTIER est exigé.
- Sinon : 30 % du net, ARRONDI AU MILLIER D'ARIARY SUPÉRIEUR, sans jamais dépasser le net. En entiers : intdiv($net * 30 + 99999, 100000) * 1000, puis min(résultat, $net).
- Pourcentage 30, seuil 7 jours et millier en constantes nommées.

Ajoute à tests/tarif.php (jour = '2026-12-18', arrivée en 2027 sauf indication) :
- acompte(612000, '2027-02-04', jour) = 184000 ; acompte(1198800, …) = 360000 ; acompte(861120, …) = 259000 ; acompte(889200, …) = 267000 ; acompte(1350000, …) = 405000 ; acompte(3145000, …) = 944000 ; acompte(1728000, …) = 519000
- arrivée proche : acompte(2340000, '2027-03-01', '2027-02-26') = 2340000
- bornes, avec un net de 1000000 et une arrivée au '2027-03-01' : jour '2027-02-22' (exactement 7 jours) = 300000 ; jour '2027-02-23' (6 jours) = 1000000 (net entier)
- plafond : acompte(500, '2027-02-04', jour) = 500
```

✅ **Vérifier :** `php tests/tarif.php` tout OK (exemples A, B, D, D2, E, F, G, H).
🧠 **À comprendre :** pourquoi « moins de 7 jours » est `< 7` ; pourquoi `min(…, $net)`.
🗒️ **NOTES.md :** cas limite n°5 → R12, « arrivée dans exactement 7 jours : 30 % et non le net entier ».
💾 **Commit :** `Ajout de l'acompte (R12)`
- [ ] Terminé (testé, commit poussé, journaux à jour)

### N2.6 — Assembler le devis complet 🔁 (après K2.2 de Kiady)

**Fichier :** `src/Devis.php` — d'abord `git pull --rebase` pour récupérer `Saison`.

📝 **Prompt :**

```text
[Colle d'abord le prompt de contexte de la section 4]

TÂCHE : dans src/Devis.php, implémente Devis::calculer(PDO $db, array $demande, string $jour): array. Cette méthode suppose la demande déjà valide (Controle::erreurs() a été appelé avant). Elle assemble, dans l'ordre, SANS dupliquer les règles (appelle les classes existantes) :
1. prix de base du bungalow (SELECT préparé) ;
2. detail = Saison::detail($prixBase, arrivee, depart) ; nuits = count(detail) ; sousTotal = somme des prix ;
3. haute = Saison::contientHauteSaison(arrivee, depart) ;
4. pctFid = Remise::fidelite($db, email, $jour) ; choix = Remise::choisir(nuits, pctFid, haute) ;
5. remise = Remise::montant(sousTotal, choix['pct']) ; net = sousTotal − remise ;
6. taxe = Tarif::taxe(adultes, nuits) ; total = net + taxe ;
7. acompte = Tarif::acompte(net, arrivee, $jour).
Retourne EXACTEMENT : ['nuits','sousTotal','remiseType','remisePct','remise','net','taxe','total','acompte','detail','haute'] (voir TODO.md section 3). Que des entiers pour les montants.
Implémente aussi Devis::lignes(array $devis): array qui retourne des paires [libellé, valeur] pour la vue : « Nombre de nuits » (en TEXTE, ex. '3'), « Sous-total », « Remise (type, X %) » (montant en entier), « Net », « Taxe de séjour (payée sur place) », « Total », « Acompte à verser en ligne ». ATTENTION : la vue affiche « Ar » après tout entier : les valeurs qui ne sont pas des montants (nombre de nuits, pourcentage) doivent être des chaînes (string).

Crée tests/devis.php (Base::enMemoire() + seed.sql, $jour = '2026-12-18' sauf indication, 2 adultes sauf indication) et vérifie nuits / sous-total / remise / net / taxe / acompte :
A  Vanille(2) 2027-02-04→02-07 inconnu : 3 / 612000 / 0 / 612000 / 12000 / 184000
B  Vanille 2027-02-08→02-15 inconnu : 7 / 1332000 / 133200 (longue durée 10 %) / 1198800 / 28000 / 360000
C  idem B avec faly@exemple.mg : mêmes valeurs que B (longue durée retenue)
D  Vanille 2027-02-08→02-13 faly, 3 adultes + 1 enfant : 5 / 936000 / 74880 (fidélité 8 %) / 861120 / 30000 / 259000
D2 Vanille 2027-02-08→02-13 rakoto@exemple.mg : 5 / 936000 / 46800 (fidélité 5 %) / 889200 / 20000 / 267000
E  Vanille 2027-07-13→07-18 faly : 5 / 1350000 / 0 (aucune, haute saison) / 1350000 / 20000 / 405000
F  Baobab(3) 2027-03-01→03-15 inconnu : 14 / 3700000 / 555000 (15 %) / 3145000 / 28000 / 944000
G  Baobab 2027-03-01→03-11 inconnu, jour '2027-02-26' : 10 / 2600000 / 260000 / 2340000 / 28000 / 2340000
H  Vanille 2027-12-28→2028-01-03 inconnu, 2 adultes + 2 enfants : 6 / 1728000 / 0 / 1728000 / 24000 / 519000
```

✅ **Vérifier :** `php tests/devis.php` : les 9 exemples (A à H, D2) OK.
🧠 **À comprendre :** chaque ligne du devis et la règle qui la produit ; pourquoi `Devis` ne contient aucune règle, seulement l'assemblage.
💾 **Commit :** `Ajout du calcul complet du devis (R5 à R12)`
- [ ] Terminé (testé, commit poussé, journaux à jour)

### N2.7 — Afficher le devis dans la route `POST /devis`

**Fichier :** `public/index.php` (bloc `/devis`, déjà écrit par Kiady : tu ne modifies que la partie « aucune erreur »)

📝 **Prompt :**

```text
[Colle d'abord le prompt de contexte de la section 4]

TÂCHE : dans public/index.php, bloc « ROUTE POST /devis », modifie UNIQUEMENT le cas « aucune erreur » : au lieu du message « Demande acceptable. », calcule $devis = Devis::calculer($db, $d, $jour) et passe à page() : 'resultat' => ['erreurs' => [], 'lignes' => Devis::lignes($devis), 'detail' => $devis['detail'], 'reservable' => true], 'saisie' => $d, 'message' => null. Le cas « erreurs » reste inchangé. La route reste courte, sans règle de gestion. Le bouton « Réserver et verser l'acompte » apparaît grâce à 'reservable' => true (la vue utilise 'saisie' et 'jour').
```

✅ **Vérifier :** dans la page, remplir Vanille, 4 → 7 février 2027, date du jour 2026-12-18 : le tableau affiche 612 000 / 12 000 / 184 000 et le détail nuit par nuit ; « nuits » ne s'affiche pas avec « Ar ». Refaire avec 24 → 27 décembre 2027 : refus du séjour minimal.
🧠 **À comprendre :** le rôle de `reservable` ; ce que la vue fait des entiers et des chaînes.
💾 **Commit :** `Affichage du devis complet dans la route POST /devis`
- [ ] Terminé (testé, commit poussé, journaux à jour)

---

## 🤝 Fin du niveau 2 : relectures croisées et étiquette

### R2.K — Kiady relit le code de Ndroso (`Remise.php`, `Tarif.php`, `Devis.php`)

📝 **Prompt :**

```text
Je suis le RELECTEUR (pas l'auteur). Lis src/Remise.php, src/Tarif.php, src/Devis.php et leurs tests. Vérifie : (1) aucun float, arrondis en entiers ; (2) pourcentages et seuils définis UNE seule fois (pas de 5, 8, 10, 15 écrits en dur à deux endroits) ; (3) fidélité exclue en haute saison et jamais cumulée ; égalité → longue durée ; (4) fidélité : séjours CONFIRMEE terminés, courriel normalisé ; (5) taxe limitée à 7 nuits, enfants exonérés ; (6) acompte arrondi au millier supérieur, plafonné au net, net entier si < 7 jours ; (7) aucun date() caché. Liste « problème / ligne / correction proposée ». Ne modifie aucun fichier.
```

- [ ] Répondre dans `NOTES.md` aux **Questions 3 et 4** (à partir de ta lecture du code, avec tes mots).
- [ ] Noter une remarque dans ton journal (niveau 2) et la transmettre à Ndroso.

### R2.N — Ndroso relit le code de Kiady (`Saison.php`, `Controle.php`)

📝 **Prompt :**

```text
Je suis le RELECTEUR (pas l'auteur). Lis src/Saison.php, src/Controle.php et tests/saison.php. Vérifie : (1) bornes de saison inclusives, haute saison de fin d'année avec OU ; (2) vendredi = 5, samedi = 6, majorations multipliées ; (3) arrondi entier, aucun float ; (4) R7 : TOUTES les nuits testées, exigence la plus forte ; (5) R7 et R2 contrôlés seulement si la demande est valide ; (6) pas de valeurs en dur répétées. Liste « problème / ligne / correction proposée ». Ne modifie aucun fichier.
```

- [ ] Noter une remarque dans ton journal (niveau 2) et la transmettre à Kiady.

### T2 — Étiquette `niveau-2` (👤 Ndroso)

```bash
git pull --rebase
git log --oneline -5
git tag niveau-2 <hash>
git push --tags
```

- [ ] Noter l'étiquette et son hash dans « Étiquettes de fin de niveau posées par moi » (journal de Ndroso).

---

# NIVEAU 3 — Annulation et réservation sûre

> Mme Voahangy : « Plus c'est tard, plus ils paient. En haute saison, je suis plus sévère. Et samedi, deux clients ont réservé le même bungalow à la même seconde. Plus jamais ça. »

## 👤 Fonctionnalité F3.A — Annulation (R13, R14) — **Kiady**

### K3.1 — Table de décision dans `NOTES.md` (à la main, avant tout code)

- [ ] Compléter dans `NOTES.md` la section « Table de décision de l'annulation » : **une ligne par palier**, pour les deux saisons. Modèle de départ (à vérifier avec l'énoncé §2.3, tableau et parenthèses) :

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| palier « 0 % » | 14 jours ou plus → 0 % | 28 jours ou plus → 0 % |
| palier « 30 % » | 7 à 13 → 30 % | 14 à 27 → 30 % |
| palier « 70 % » | 2 à 6 → 70 % | 4 à 13 → 70 % |
| palier « 100 % » | 0 ou 1, ou arrivée dépassée → 100 % | 0 à 3, ou arrivée dépassée → 100 % |

- [ ] **Question 5** : réponse dans `NOTES.md` — une arrivée le 14 juillet 2027 (moyenne) et une le 15 juillet 2027 (haute), annulées 13 jours avant, donnent 30 % et 70 %. Pourquoi ? (Indice : R14, **seule la nuit d'arrivée** décide.)
- [ ] Choisir dans la table 8 cas de test « aux bornes » (13/14, 27/28, 3/4, 1/2 jours…) : ils serviront en K3.2.

💾 **Commit :** `Ajout de la table de décision de l'annulation et de la réponse Q5`
- [ ] Terminé

### K3.2 — Pénalité, remboursement, reste dû : calcul pur (R13, R14)

**Fichier :** `src/Annulation.php` (aucun accès à la base dans cette sous-tâche)

📝 **Prompt :**

```text
[Colle d'abord le prompt de contexte de la section 4]

TÂCHE : dans src/Annulation.php, implémente SANS accès base de données :
1. Annulation::pourcentage(int $joursAvant, bool $hauteSaison): int (R13, R14) : pénalité en % du net.
   Hors haute saison : >= 14 jours → 0 ; 7 à 13 → 30 ; 2 à 6 → 70 ; 0 ou 1 → 100 ; négatif (arrivée dépassée) → 100.
   Haute saison (seuils DOUBLÉS) : >= 28 → 0 ; 14 à 27 → 30 ; 4 à 13 → 70 ; 0 à 3 → 100 ; négatif → 100.
   Écris les seuils dans un tableau de constantes (une seule fois), pas dans une pile de if imbriqués illisibles.
2. Annulation::calculer(array $reservation, string $jour): array. $reservation est une ligne de la table reservation (au moins arrivee, net, verse). Retourne ['joursAvant','pct','penalite','remboursement','resteDu'] :
   - joursAvant = Dates::ecartJours($jour, arrivee) (négatif si l'arrivée est dépassée) ;
   - hauteSaison = Saison::estHaute($reservation['arrivee']) : SEULE la nuit d'ARRIVÉE compte (R14), pas le reste du séjour ;
   - penalite = intdiv(net * pct + 50, 100) (arrondi 0,5 vers le haut, entiers) ;
   - remboursement = max(0, verse − penalite) ; resteDu = max(0, penalite − verse).

Crée tests/annulation.php (autoload + outil.php) :
- Rakoto : net 456000, verse 137000, arrivee 2027-01-10 ; jour 2026-12-27 (14 j) → pct 0, penalite 0, remboursement 137000, resteDu 0
- jour 2027-01-03 (7 j) → 30 %, 136800, remboursement 200, resteDu 0
- jour 2027-01-05 (5 j) → 70 %, 319200, remboursement 0, resteDu 182200
- Haute saison : net 1458000, verse 438000, arrivee 2027-08-10 ; jour 2027-07-13 (28 j) → 0, remb 438000 ; 2027-07-28 (13 j) → 70 %, penalite 1020600, remb 0, resteDu 582600 ; 2027-08-06 (4 j) → 70 % ; 2027-08-07 (3 j) → 100 %, penalite 1458000, resteDu 1020000
- bornes de pourcentage() : (13,false)=30 ; (14,false)=0 ; (6,false)=70 ; (7,false)=30 ; (1,false)=100 ; (2,false)=70 ; (27,true)=30 ; (28,true)=0 ; (13,true)=70 ; (14,true)=30 ; (3,true)=100 ; (4,true)=70 ; (-2,false)=100 ; (-2,true)=100
- R14 : arrivée 2027-07-14 (moyenne) annulée 13 jours avant = 30 % ; arrivée 2027-07-15 (haute) annulée 13 jours avant = 70 % (question Q5)
```

✅ **Vérifier :** `php tests/annulation.php` tout OK.
🧠 **À comprendre :** pourquoi la saison se lit sur la nuit d'arrivée seulement ; la différence « remboursement » / « reste dû » (jamais les deux à la fois).
🗒️ **NOTES.md :** ajoute un cas limite n°7 (le minimum demandé est 5, tu en auras 7) → R13, « arrivée dépassée mais départ pas encore passé → 100 % ».
💾 **Commit :** `Ajout du calcul de la pénalité d'annulation (R13, R14)`
- [ ] Terminé (testé, commit poussé, journaux à jour)

### K3.3 — Annuler en base : suppression logique et refus (§2.4)

**Fichier :** `src/Annulation.php`

📝 **Prompt :**

```text
[Colle d'abord le prompt de contexte de la section 4]

TÂCHE : dans src/Annulation.php, implémente Annulation::annuler(PDO $db, int $id, string $jour): array qui retourne ['ok' => bool, 'texte' => string]. Dans l'ordre :
1. Si $jour n'est pas une vraie date (Dates::lire) → refus « La date d'annulation est invalide. ».
2. Réservation introuvable (SELECT préparé sur reservation.id) → refus « Réservation introuvable. ».
3. Déjà annulée (statut 'ANNULEE') → refus « Cette réservation est déjà annulée. ».
4. Date d'annulation égale ou postérieure au départ ($jour >= depart) → refus « Séjour terminé : annulation impossible. ».
5. Sinon : $calcul = Annulation::calculer($reservation, $jour), puis SUPPRESSION LOGIQUE par un UPDATE préparé : statut = 'ANNULEE', penalite, remboursement, annulee_le = $jour, WHERE id = ? AND statut = 'CONFIRMEE'. JAMAIS de DELETE : la ligne reste (historique, pénalité et remboursement conservés).
   Retourne ok = true avec un texte clair : « Réservation n° X annulée. Pénalité : … Ar. Remboursement : … Ar. Reste dû : … Ar. » (montants avec espaces comme séparateur de milliers).
La réservation annulée ne bloque plus le bungalow : c'est déjà le cas dans Disponibilite (statut CONFIRMEE seulement), ne modifie pas ce fichier.

Complète tests/annulation.php avec Base::enMemoire() + seed.sql :
- annuler($db, 999, '2026-12-27') → refus introuvable
- annuler la réservation de Rakoto (arrivée 2027-01-10) au '2027-01-03' → ok ; en base : statut 'ANNULEE', penalite 136800, remboursement 200, annulee_le '2027-01-03' ; la ligne existe toujours
- annuler la même réservation une 2e fois → refus déjà annulée
- annuler la réservation de Rasoa (départ 2027-01-16) au '2027-01-16' → refus séjour terminé ; au '2027-01-17' → refus aussi
- annuler Rasoa au '2027-01-15' (arrivée dépassée, avant le départ) → ok, 100 %
- après annulation de Rakoto, Disponibilite::estLibre(Ylang, 2027-01-10, 2027-01-14) = true
```

✅ **Vérifier :** `php tests/annulation.php` tout OK.
🧠 **À comprendre (Question 6) :** pourquoi un `DELETE` serait une erreur — citer **deux informations perdues**.
💾 **Commit :** `Ajout de l'annulation en suppression logique avec refus (R13, R14)`
- [ ] Terminé (testé, commit poussé, journaux à jour)

### K3.4 — Route `POST /annuler/@id` et tests dans la page 🔁 (après N3.2 pour le dernier essai)

**Fichier :** `public/index.php` (bloc `/annuler/@id`)

📝 **Prompt :**

```text
[Colle d'abord le prompt de contexte de la section 4]

TÂCHE : dans public/index.php, dans le bloc balisé « ROUTE POST /annuler/@id », écris la route Flight::route('POST /annuler/@id', function ($id) { ... }) COURTE : ouvre Base::ouvrir(), $jour = jourDuFormulaire() (la « date du jour » du formulaire sert de date d'annulation), appelle Annulation::annuler($db, (int) $id, $jour), puis page(['message' => ['type' => $r['ok'] ? 'ok' : 'erreur', 'texte' => $r['texte']]]). Aucune règle de gestion dans la route. Ne touche pas aux deux autres blocs.
```

- [ ] **Essais dans la page** (base neuve à chaque essai : supprimer `data/bungalows.sqlite`) :
  - Réservation de Rakoto, date du jour du formulaire = `2026-12-27` / `2027-01-03` / `2027-01-05` → 0 / 136 800 / 319 200 de pénalité, reste dû 182 200 au dernier.
  - Annuler une réservation déjà annulée → refus.
  - Annuler à la date du départ ou après → refus « séjour terminé ».
- [ ] **Après que Ndroso a poussé N3.2** (`/reserver`) : créer Vanille du 10 au 15 août 2027 pour un client inconnu (date du jour 2026-12-18 → net 1 458 000, taxe 20 000, acompte versé 438 000), puis annuler aux 13 juillet, 28 juillet, 6 août, 7 août 2027 (base neuve entre chaque essai) : pénalités 0 / 1 020 600 / 1 020 600 / 1 458 000. Puis vérifier qu'on peut **recréer la même réservation** après annulation.
- [ ] Faire une **capture d'écran** d'une annulation → `captures/annulation.png`.

💾 **Commit :** `Ajout de la route POST /annuler/@id` (puis `Ajout de la capture d'écran d'annulation`)
- [ ] Terminé (testé, commit poussé, journaux à jour)

---

## 👤 Fonctionnalité F3.B — Réservation sûre (R9, R15) — **Ndroso**

### N3.1 — `Reservation::reserver` : transaction verrouillée (R15)

**Fichier :** `src/Reservation.php`

📝 **Prompt :**

```text
[Colle d'abord le prompt de contexte de la section 4]

TÂCHE : dans src/Reservation.php, implémente Reservation::reserver(PDO $db, array $demande, string $jour): array qui retourne ['ok' => bool, 'erreurs' => string[], 'id' => ?int, 'devis' => ?array].
R15 : la vérification de disponibilité ET l'insertion se font dans la MÊME transaction, VERROUILLÉE DÈS LE DÉBUT.
Algorithme :
1. Ouvre la transaction avec $db->exec('BEGIN IMMEDIATE') (PAS $db->beginTransaction(), qui fait un BEGIN simple non verrouillé). Si cet appel lève une exception (base verrouillée par un autre client), retourne ok = false, erreurs = ['Le système est occupé, réessayez dans un instant.'] SANS faire de ROLLBACK (aucune transaction n'a démarré).
2. Une fois la transaction ouverte (variable booléenne $ouverte = true), dans un bloc try / finally :
   a) $erreurs = Controle::erreurs($db, $demande, $jour) (refait TOUS les contrôles, disponibilité comprise) ; si non vide → ROLLBACK, ok = false, retourne les erreurs ;
   b) $devis = Devis::calculer($db, $demande, $jour) ;
   c) INSERT INTO reservation (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut, net, taxe, verse, cree_le) VALUES (…, 'CONFIRMEE', net, taxe, acompte comme SOMME VERSÉE, $jour comme date de création), requête préparée ; id = lastInsertId ;
   d) COMMIT, $ouverte = false, retourne ok = true avec id et devis.
3. Dans finally : si $ouverte est encore true (erreur, exception, sortie anticipée) → ROLLBACK. La transaction est TERMINÉE (COMMIT ou ROLLBACK) dans TOUS les cas, même en cas d'exception. Utilise un catch pour transformer une exception inattendue en erreurs = ['Erreur interne, réservation non enregistrée.'] sans la laisser planter la page.
Commente chaque étape en français (pourquoi BEGIN IMMEDIATE).

Crée tests/reservation.php (Base::enMemoire() + seed.sql, $jour = '2026-12-18') :
- réserver Vanille(2), 2027-08-10 → 2027-08-15, 2 adultes, 0 enfant, client inconnu → ok ; ligne en base : statut 'CONFIRMEE', net 1458000, taxe 20000, verse 438000, cree_le '2026-12-18'
- la même demande une 2e fois → ok = false (bungalow occupé), une seule ligne en base
- une demande invalide (0 adulte) → ok = false, rien inséré, et $db->inTransaction() === false après l'appel
- après un échec, une nouvelle réservation valide fonctionne (la transaction a bien été fermée)
```

✅ **Vérifier :** `php tests/reservation.php` tout OK.
🧠 **À comprendre :** ce que `BEGIN IMMEDIATE` fait que `BEGIN` ne fait pas ; pourquoi `finally`.
💾 **Commit :** `Ajout de la réservation dans une transaction verrouillée (R15)`
- [ ] Terminé (testé, commit poussé, journaux à jour)

### N3.2 — Route `POST /reserver` 🔁 (préviens Kiady dès que c'est poussé)

**Fichier :** `public/index.php` (bloc `/reserver`)

📝 **Prompt :**

```text
[Colle d'abord le prompt de contexte de la section 4]

TÂCHE : dans public/index.php, dans le bloc balisé « ROUTE POST /reserver », écris la route Flight::route('POST /reserver', ...) COURTE : Base::ouvrir(), $d = demande(), $jour = jourDuFormulaire(), $r = Reservation::reserver($db, $d, $jour). Puis :
- si $r['ok'] : page(['message' => ['type' => 'ok', 'texte' => 'Réservation n° X enregistrée. Acompte versé : … Ar. Taxe de séjour à payer sur place : … Ar.']]) (montants formatés avec espaces) ;
- sinon : page(['saisie' => $d, 'resultat' => ['erreurs' => $r['erreurs'], 'lignes' => [], 'detail' => [], 'reservable' => false]]).
Aucune règle de gestion dans la route. Ne touche pas aux deux autres blocs.
```

✅ **Vérifier :** dans la page, faire un devis puis cliquer « Réserver et verser l'acompte » : la réservation apparaît dans la liste, avec « Versé » = acompte. Recliquer sur la même demande : refus « occupé ».
- [ ] **Capture d'écran** d'une réservation → `captures/reservation.png`.

🧠 **À comprendre :** pourquoi `/reserver` refait tous les contrôles au lieu de faire confiance au devis affiché.
💾 **Commit :** `Ajout de la route POST /reserver` → `git push` → 🔁 prévenir Kiady
- [ ] Terminé (testé, commit poussé, journaux à jour)

### N3.3 — Fidélité après annulation et réservation recréée (R9) 🔁 (après K3.3)

**Fichier :** `tests/niveau3_scenarios.php` (nouveau test, aucune nouvelle classe)

📝 **Prompt :**

```text
[Colle d'abord le prompt de contexte de la section 4]

TÂCHE : écris tests/niveau3_scenarios.php (Base::enMemoire() + seed.sql) qui enchaîne des scénarios de bout en bout avec Reservation::reserver(), Annulation::annuler() et Remise::fidelite(), et vérifie avec controle() :
1. Réserver Vanille(2) 2027-08-10 → 2027-08-15 (client inconnu, $jour 2026-12-18) → ok.
2. Réserver la même chose une 2e fois → refus (occupé).
3. Annuler la réservation 1 au '2027-07-28' → ok ; pénalité 1020600, remboursement 0 ; ligne conservée avec statut 'ANNULEE'.
4. Recréer la MÊME réservation → accepté (la réservation annulée ne bloque plus).
5. R9 : Remise::fidelite('rakoto@exemple.mg', '2026-12-18') = 5 (2 séjours terminés). Passe ensuite UN de ses séjours terminés en 'ANNULEE' par un UPDATE direct (Annulation::annuler refuserait : séjour terminé) → fidélité 0 : un séjour annulé ne compte pas, et son séjour de janvier 2027, FUTUR, ne compte pas non plus.
Chaque scénario est commenté en français.
```

✅ **Vérifier :** `php tests/niveau3_scenarios.php` tout OK.
🧠 **À comprendre :** pourquoi « annulé » et « futur » ne comptent pas dans les séjours terminés.
💾 **Commit :** `Ajout des scénarios de bout en bout du niveau 3 (R9)`
- [ ] Terminé (testé, commit poussé, journaux à jour)

### N3.4 — `concurrence.php` : preuve de la double réservation, puis de la protection (R15)

**Fichier :** `concurrence.php` (à la racine du dépôt)

📝 **Prompt :**

```text
[Colle d'abord le prompt de contexte de la section 4]

TÂCHE : écris concurrence.php à la racine du projet (script CLI : php concurrence.php). Il démontre avec DEUX connexions PDO SQLite sur le MÊME fichier :
Préparation : crée un fichier temporaire (sys_get_temp_dir() . '/concurrence.sqlite', supprimé au début s'il existe), exécute schema.sql et seed.sql dessus. Ouvre $c1 et $c2 = new PDO('sqlite:' . $fichier) avec ERRMODE_EXCEPTION, FETCH_ASSOC, et PRAGMA busy_timeout = 0 sur chacune (pour que le refus soit immédiat au lieu d'attendre). (Base::connexion est privée : recrée les connexions ici, sans modifier Base.php.)

PARTIE (a) — SANS verrou : la double réservation passe.
  1. $c1 vérifie Disponibilite::estLibre(Vanille, 2027-08-10, 2027-08-15) → true.
  2. $c2 vérifie la même chose → true (la première n'a encore rien inséré).
  3. $c1 insère sa réservation CONFIRMEE (net/taxe/verse quelconques valides) ; $c2 insère la sienne.
  4. Affiche le nombre de réservations CONFIRMEE sur ces dates : 2 → « DOUBLE RÉSERVATION ! ».
  Explique en commentaire la séquence d'événements (vérifier, vérifier, insérer, insérer).
  Nettoie ensuite (DELETE des deux lignes insérées) avant la partie (b).

PARTIE (b) — AVEC la méthode protégée : la 2e demande est refusée tant que la 1re est en cours.
  1. $c1 fait $c1->exec('BEGIN IMMEDIATE') : la 1re demande est « en cours » (elle tient le verrou).
  2. $c2 appelle Reservation::reserver($c2, $demande, '2026-12-18') → doit retourner ok = false avec le message « Le système est occupé… » (BEGIN IMMEDIATE échoue car la base est verrouillée).
  3. $c1 insère sa réservation CONFIRMEE (INSERT direct) puis fait COMMIT ; ensuite $c2 retente Reservation::reserver : refus « occupé » (le bungalow est maintenant réservé).
  4. Affiche le nombre de réservations CONFIRMEE : 1 → « Une seule réservation : protégé ».
Sortie lisible : titres « (a) Sans verrou », « (b) Avec BEGIN IMMEDIATE », et OK / ÉCHEC à la fin. Code simple et commenté.
```

✅ **Vérifier :** `php concurrence.php` : (a) affiche 2 réservations, (b) en affiche 1 et le refus « occupé ».
🧠 **À comprendre (Question 7) :** pourquoi entre « vérifier » et « insérer » deux clients se croisent ; ce que `BEGIN IMMEDIATE` change.
💾 **Commit :** `Ajout de concurrence.php (preuve de la double réservation et de la protection)`
- [ ] Terminé (testé, commit poussé, journaux à jour)

### N3.5 — Question 7 et cas limites dans `NOTES.md`

- [ ] **Question 7** (à rédiger toi-même, avec ton schéma) : dessiner en texte la séquence qui produit une double réservation, puis expliquer en quoi `BEGIN IMMEDIATE` l'empêche. Exemple de squelette :

```
Client A                     Base                      Client B
  | vérifie : libre ?  ─────►  |                          |
  |                            | ◄───── vérifie : libre ? |
  | insère  ─────────────────► |                          |
  |                            | ◄───────────────── insère |
                      → 2 réservations sur les mêmes nuits
```

- [ ] Ajouter dans « Architecture » une ligne pour `Remise`, `Tarif`, `Devis`, `Reservation` ; le **cas limite n°6** (ex. « BEGIN IMMEDIATE échoue : pas de ROLLBACK ») ; le **bogue le plus instructif** (5 lignes : symptôme, cause, correction).

💾 **Commit :** `Ajout de la réponse Q7 et des notes du niveau 3`
- [ ] Terminé

---

## 🤝 Fin du niveau 3 : relectures croisées et étiquette

### R3.K — Kiady relit le code de Ndroso (`Reservation.php`, `concurrence.php`)

📝 **Prompt :**

```text
Je suis le RELECTEUR (pas l'auteur). Lis src/Reservation.php, concurrence.php, tests/reservation.php et la route /reserver. Vérifie : (1) BEGIN IMMEDIATE (pas beginTransaction) ; (2) la transaction est terminée par COMMIT ou ROLLBACK dans TOUS les cas, y compris exception (try/finally) ; (3) pas de ROLLBACK si BEGIN IMMEDIATE a échoué ; (4) disponibilité et INSERT dans la MÊME transaction ; (5) montants stockés = net, taxe, acompte (verse) du devis ; (6) concurrence.php prouve bien (a) la double réservation sans verrou et (b) le refus avec verrou ; (7) la route reste courte. Liste « problème / ligne / correction proposée ». Ne modifie aucun fichier.
```

- [ ] Noter une remarque dans ton journal (niveau 3) et la transmettre à Ndroso.

### R3.N — Ndroso relit le code de Kiady (`Annulation.php`)

📝 **Prompt :**

```text
Je suis le RELECTEUR (pas l'auteur). Lis src/Annulation.php, tests/annulation.php, la route /annuler/@id et la table de décision dans NOTES.md. Vérifie : (1) seuils 14/7/2 hors haute saison et 28/14/4 en haute saison ; (2) la saison lue sur la nuit d'ARRIVÉE seulement ; (3) arrondi entier de la pénalité, aucun float ; (4) remboursement = max(0, versé − pénalité), reste dû = max(0, pénalité − versé) ; (5) suppression LOGIQUE (aucun DELETE) ; (6) refus : inconnue, déjà annulée, jour >= départ ; (7) la table de décision de NOTES.md correspond au code ; (8) pas de date() caché. Liste « problème / ligne / correction proposée ». Ne modifie aucun fichier.
```

- [ ] Noter une remarque dans ton journal (niveau 3) et la transmettre à Kiady.

### T3 — Étiquette `niveau-3` (👤 Kiady)

```bash
git pull --rebase
git log --oneline -5
git tag niveau-3 <hash>
git push --tags
```

- [ ] Noter l'étiquette et son hash dans le journal de Kiady.

---

# BONUS (👤 Kiady, une fois le niveau 3 terminé)

## Bonus A — Prochaine arrivée libre

### KB.1 — La recherche (nouvelle classe)

**Fichier :** `src/Recherche.php` (nouveau : on ne touche pas au fichier de Ndroso)

📝 **Prompt :**

```text
[Colle d'abord le prompt de contexte de la section 4]

TÂCHE : crée src/Recherche.php (namespace Bungalows, final) avec Recherche::prochaineArrivee(PDO $db, int $idBungalow, int $nuits, string $debut): ?string. Pour un bungalow, un nombre de nuits et une date de début de recherche, retourne la PREMIÈRE date d'arrivée à partir de laquelle ces nuits consécutives sont libres, ou null si aucune dans un horizon d'un an (365 jours après $debut).
Méthode : pour chaque jour candidat (Dates::ajouter), calcule le départ = candidat + $nuits et appelle Disponibilite::estLibre($db, $idBungalow, candidat, depart). Premier true → retourne le candidat. Pas de logique de disponibilité réécrite. Garde-fous : $nuits >= 1, $debut est une vraie date (sinon retourne null).

Crée tests/recherche.php (Base::enMemoire() + seed.sql) :
- Ylang(1), 3 nuits, début 2027-01-10 → '2027-01-16' (10→14 Rakoto, 14→16 Rasoa ; le 16 est libre)
- Vanille(2), 3 nuits, début 2027-02-27 → '2027-03-08' (fermeture du 1er au 8 mars)
- Vanille, 2 nuits, début 2027-02-27 → '2027-02-27' (27→1er mars : départ le jour de la fermeture)
- Ylang, 400 nuits, début 2027-01-10 → null
```

✅ **Vérifier :** `php tests/recherche.php` tout OK.
💾 **Commit :** `Ajout de la recherche de la prochaine arrivée libre (bonus A)`
- [ ] Terminé

### KB.2 — L'ajouter à la page

**Fichiers :** `app/views/accueil.php`, `public/index.php`

📝 **Prompt :**

```text
[Colle d'abord le prompt de contexte de la section 4]

TÂCHE : ajoute à la page la recherche de la prochaine arrivée libre.
1. app/views/accueil.php : ajoute une petite <section> « Prochaine arrivée libre » avec un formulaire POST vers /prochaine-arrivee : liste déroulante du bungalow (comme le formulaire existant), nombre de nuits (type number, min 1), date de début (type date). Réutilise les classes CSS existantes. N'altère pas le reste de la page.
2. public/index.php : ajoute, APRÈS les trois blocs existants et avant Flight::start(), la route POST /prochaine-arrivee : lit les champs, appelle Recherche::prochaineArrivee(), puis page(['message' => ['type' => 'ok', 'texte' => 'Première arrivée libre : AAAA-MM-JJ']]) ou, si null, un message « Aucune arrivée libre dans l'année. ».
Route courte, sans règle de gestion.
```

- [ ] Capture d'écran possible dans `captures/`.

💾 **Commit :** `Ajout de la recherche de prochaine arrivée libre dans la page (bonus A)`
- [ ] Terminé

## Bonus B — La base se défend elle-même

### KB.3 — Déclencheur SQL `bonus-declencheur.sql`

📝 **Prompt :**

```text
[Colle d'abord le prompt de contexte de la section 4]

TÂCHE : écris bonus-declencheur.sql (SQLite) contenant un TRIGGER « refuse_chevauchement » BEFORE INSERT ON reservation, avec la condition WHEN NEW.statut = 'CONFIRMEE' AND EXISTS (SELECT 1 FROM reservation r WHERE r.id_bungalow = NEW.id_bungalow AND r.statut = 'CONFIRMEE' AND r.arrivee < NEW.depart AND r.depart > NEW.arrivee), et le corps SELECT RAISE(ABORT, 'CHEVAUCHEMENT'); (même un INSERT écrit à la main ou par un autre programme est contrôlé). Commentaires en français en tête du fichier : à quoi sert le déclencheur, comment l'installer (sqlite3 data/bungalows.sqlite < bonus-declencheur.sql).
Écris aussi bonus-declencheur-demo.sql (ou un petit script PHP tests/declencheur.php sur Base::enMemoire()) : installe le déclencheur sur une base avec seed.sql, puis montre DEUX INSERT directs : (1) un INSERT d'une réservation Ylang 2027-01-12 → 2027-01-15 CONFIRMEE qui doit échouer avec CHEVAUCHEMENT ; (2) un INSERT Ylang 2027-01-16 → 2027-01-18 qui doit réussir. Le PHP vérifie le message d'exception contenant « CHEVAUCHEMENT ».
```

✅ **Vérifier :** le 1er `INSERT` échoue avec `CHEVAUCHEMENT`, le 2e passe. Joindre une capture ou la sortie du terminal dans `captures/`.
- [ ] **Question bonus** (dans `NOTES.md`, à rédiger toi-même) : le déclencheur rend-il `BEGIN IMMEDIATE` inutile ? Argumente (indice : que se passe-t-il pour les clients, pour les messages d'erreur, pour la logique métier — fermetures, calcul du devis — qui ne sont pas dans le déclencheur ?).

💾 **Commit :** `Ajout du déclencheur de chevauchement et de la question bonus (bonus B)`
- [ ] Terminé

---

# LIVRAISON

L'enseignant relève le dépôt à la clôture : **seuls les commits poussés comptent**.

| ✔ | Élément à livrer | Qui |
|---|---|---|
| [ ] | Code complet : routes dans `public/index.php`, classes dans `src/` | les deux |
| [ ] | `concurrence.php` | Ndroso |
| [ ] | `journal/journal-ETU004145.md` complété (hashs, relectures croisées, étiquettes) | Kiady |
| [ ] | `journal/journal-ETU004331.md` complété | Ndroso |
| [ ] | `journal/journal-ia-ETU004145.md` complété (déclaration + bilan personnel) | Kiady |
| [ ] | `journal/journal-ia-ETU004331.md` complété | Ndroso |
| [ ] | `NOTES.md` : répartition, architecture, **≥ 5 cas limites**, table de décision, **Q1 à Q7**, un bogue instructif | les deux (voir 2.3) |
| [ ] | Captures d'écran dans `captures/` : un **devis**, un **refus**, une **réservation**, une **annulation** | Kiady (devis, refus, annulation) · Ndroso (réservation) |
| [ ] | Étiquettes `niveau-1`, `niveau-2`, `niveau-3` poussées (`git push --tags`) | Kiady, Ndroso, Kiady |
| [ ] | Dépôt **public**, ouvert en navigation privée ; aucun mot de passe ni donnée réelle | Kiady |
| [ ] | Chaque hash des journaux existe dans l'historique en ligne | chacun |
| [ ] | Adresse du dépôt public remise à l'enseignant | Kiady |

### Dernière vérification à deux (la veille de la clôture)

```bash
git pull --rebase
rm -f data/bungalows.sqlite          # base neuve
composer install
for f in tests/*.php; do echo "== $f"; php "$f" || echo "ÉCHEC dans $f"; done
php concurrence.php
php -S localhost:8000 -t public      # parcourir : devis, refus, réservation, annulation
git status                           # rien à valider
git push && git push --tags
```

- [ ] Chacun relit **tout** le code de l'autre au moins une fois et peut l'**expliquer et le modifier en séance** (exigence du TP, §1.6).

---

# ANNEXE — Points de vigilance (à relire avant chaque prompt)

| Point | Piège |
|---|---|
| Bornes des périodes | `<=` au lieu de `<` rend le départ et l'arrivée du même jour incompatibles |
| Dates en texte | `2027-2-5` n'est pas une date valide ; `Dates::lire` renvoie `null` pour les fausses dates |
| Nuit et jour de départ | le jour du départ n'est **pas** une nuit |
| Arrondis | jamais de `float` ; formule entière `intdiv(valeur * pct + moitié, diviseur)` |
| « Au moins une nuit » | R7 et R9 se testent sur **toutes** les nuits ; R14 seulement sur la nuit **d'arrivée** |
| Date du jour | toujours un paramètre `$jour`, jamais `date('Y-m-d')` dans une règle |
| Transaction | `BEGIN IMMEDIATE`, puis `COMMIT` ou `ROLLBACK` dans **tous** les cas (`finally`) |
| Vue `accueil.php` | un **entier** est affiché avec « Ar » : texte (`string`) pour les nuits et les pourcentages |
| Fermetures dans le SQL | pas de `JOIN` avec `reservation` (double comptage) : deux sous-requêtes |
| Suppression d'annulation | `UPDATE` du statut, jamais `DELETE` |
| Dépôt public | aucun mot de passe, aucune clé, aucune donnée réelle |
| IA | tout échange qui influence le travail est déclaré dans le **journal IA** ; tu restes responsable du code |

---

## Suivi global (à cocher au fil de l'eau)

| Niveau | Kiady | Ndroso |
|---|---|---|
| 0 | [ ] K0.1 [ ] K0.2 [ ] K0.3 | [ ] N0.1 |
| 1 | [ ] K1.1 [ ] K1.2 [ ] K1.3 [ ] K1.4 · [ ] R1.K [ ] T1 | [ ] N1.1 [ ] N1.2 [ ] N1.3 [ ] N1.4 · [ ] R1.N |
| 2 | [ ] K2.1 [ ] K2.2 [ ] K2.3 [ ] K2.4 · [ ] R2.K | [ ] N2.1 [ ] N2.2 [ ] N2.3 [ ] N2.4 [ ] N2.5 [ ] N2.6 [ ] N2.7 · [ ] R2.N [ ] T2 |
| 3 | [ ] K3.1 [ ] K3.2 [ ] K3.3 [ ] K3.4 · [ ] R3.K [ ] T3 | [ ] N3.1 [ ] N3.2 [ ] N3.3 [ ] N3.4 [ ] N3.5 · [ ] R3.N |
| Bonus | [ ] KB.1 [ ] KB.2 [ ] KB.3 | — |
| Livraison | [ ] checklist complète | [ ] checklist complète |
