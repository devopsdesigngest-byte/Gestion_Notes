# Documentation complète : `composer init` et `composer.json`

## 1. C'est quoi Composer, d'abord ?

Avant de plonger dans les lignes, il faut comprendre le rôle de Composer :

Composer est le **gestionnaire de dépendances** de PHP. Son travail, c'est de :
1. Savoir quelles bibliothèques externes ton projet utilise (ex: PHPUnit, Guzzle, etc.)
2. Les télécharger dans un dossier `vendor/`
3. Générer un système qui charge automatiquement tes classes PHP sans que tu écrives des dizaines de `require_once` à la main (l'**autoloading**)

Le fichier `composer.json` est la **carte d'identité** de ton projet : il décrit qui tu es, ce que ton projet fait, et de quoi il a besoin pour fonctionner.

La commande `composer init` ne fait qu'une chose : te poser des questions interactivement pour **générer ce fichier `composer.json`** à ta place, plutôt que de l'écrire toi-même à la main.

---

## 2. Explication ligne par ligne du dialogue interactif

### `Package name (<vendor>/<name>) [adja/test-baila]:`

Composer te demande un nom au format `vendor/nom-du-package`.

- **`vendor`** = ton nom d'éditeur (souvent ton pseudo GitHub, ton nom d'organisation, ou ton nom). Ici : `adja`.
- **`name`** = le nom du projet lui-même. Ici : `test-baila`.

**Pourquoi ce format à deux parties ?**
Parce que Composer utilise un registre public (Packagist) où n'importe qui peut publier un package. Si tout le monde nommait son projet juste `logger` ou `router`, il y aurait des collisions de noms partout. Le préfixe `vendor/` garantit l'unicité (comme un espace de noms pour les packages, un peu comme les namespaces PHP garantissent l'unicité des classes).

Convention : tout en minuscules, mots séparés par des tirets.

---

### `Description []: correction`

Une phrase courte qui décrit à quoi sert le projet. Ce n'est pas fonctionnel (Composer ne l'utilise pas techniquement), c'est purement informatif — utile si tu publies le package ou si quelqu'un d'autre ouvre ton `composer.json` et veut comprendre vite fait le projet.

Ici tu as mis "correction", donc probablement un projet d'exercice de correction.

---

### `Author [AdjaNdour <adjacourandour4@gmail.com>, n to skip]:`

Composer a détecté automatiquement ton nom et ton email (généralement depuis ta config Git globale : `git config user.name` et `git config user.email`). Tu as juste validé en appuyant sur Entrée.

Tu aurais pu taper `n` pour ne mettre aucun auteur, ou taper un nom différent au format `Nom <email>`.

---

### `Minimum Stability []:`

Ça définit **quel niveau de stabilité minimum** Composer accepte pour choisir les versions de tes dépendances. Les valeurs possibles (du moins stable au plus stable) :

```
dev < alpha < beta < RC < stable
```

Tu as laissé vide, ce qui signifie Composer utilisera la valeur par défaut : `stable`. Concrètement : Composer refusera d'installer une dépendance en version alpha/beta/dev sauf si explicitement autorisé.

**Pourquoi c'est important :** en environnement de production ou en projet scolaire sérieux, tu veux du code stable, pas des versions expérimentales qui peuvent casser à tout moment.

---

### `Package Type (e.g. library, project, metapackage, composer-plugin) []:`

Ça indique la **nature** du package :

| Type | Signification |
|---|---|
| `library` | Un package destiné à être réutilisé comme dépendance dans d'autres projets |
| `project` | Une application finale, un projet complet (pas destiné à être "require" par un autre projet) |
| `metapackage` | Un package "coquille vide" qui ne fait que grouper d'autres dépendances |
| `composer-plugin` | Une extension qui ajoute des fonctionnalités à Composer lui-même |

Tu as laissé vide → aucun champ `type` n'apparaît dans le JSON final. Ça n'empêche rien de fonctionner, c'est juste une métadonnée en moins.

---

### `License []:`

La licence sous laquelle ton code est distribué (ex: `MIT`, `GPL-3.0`, `proprietary`). Comme tu as laissé vide, ce champ n'apparaît pas non plus dans le JSON. Pour un projet scolaire/personnel, ce n'est pas obligatoire — ça devient important si tu publies le code publiquement et que tu veux préciser ce que les autres ont le droit d'en faire.

---

### `Define your dependencies.` / `Would you like to define your dependencies (require) interactively [yes]? no`

Composer te propose de chercher et ajouter des dépendances (des packages externes) directement pendant l'assistant, en tapant leur nom et il te propose des versions.

Tu as répondu `no` → aucune dépendance de production ajoutée pour l'instant. Résultat : `"require": {}` (vide) dans le JSON généré.

Tu pourras toujours en ajouter plus tard avec :
```bash
composer require nom-du-package
```

---

### `Would you like to define your dev dependencies (require-dev) interactively [yes]? no`

Même principe, mais pour les **dépendances de développement** — des outils utiles seulement pendant que tu développes (ex: PHPUnit pour les tests, PHP_CodeSniffer pour le style de code), mais qui ne sont **pas nécessaires** pour que l'application tourne en production.

Tu as dit `no` → pas de section `require-dev` générée. Tu pourras l'ajouter plus tard avec :
```bash
composer require --dev nom-du-package
```

---

### `Add PSR-4 autoload mapping? Maps namespace "Adja\TestBaila" to the entered relative path. [src/, n to skip]:`

C'est la partie la plus importante à bien comprendre pour toi en ce moment, vu que tu travailles justement sur les namespaces.

**Ce que ça fait concrètement :** Composer te propose de créer une règle d'autoloading automatique. Il a déduit un namespace PHP à partir de ton nom de package :

```
adja/test-baila  →  Adja\TestBaila
```

(il capitalise et transforme les tirets en logique PascalCase)

Tu as accepté la valeur par défaut `src/`. Ça veut dire : **"toute classe déclarée dans le namespace `Adja\TestBaila`, va la chercher dans le dossier `src/`"**.

**Le principe PSR-4** (une norme officielle de la communauté PHP-FIG) définit une règle de correspondance stricte entre namespace et arborescence de fichiers :

```
Namespace              →  Chemin du fichier
Adja\TestBaila\Foo     →  src/Foo.php
Adja\TestBaila\Bar\Baz →  src/Bar/Baz.php
```

Autrement dit : le namespace après le préfixe (`Adja\TestBaila`) doit correspondre **exactement** à l'arborescence de dossiers à l'intérieur de `src/`.

**Pourquoi c'est puissant :** sans ça, tu devrais écrire manuellement :
```php
require_once 'src/Foo.php';
require_once 'src/Bar/Baz.php';
```
pour chaque fichier, dans le bon ordre, en gérant toi-même les dépendances entre fichiers. Avec l'autoload PSR-4, tu écris juste :
```php
require 'vendor/autoload.php';
```
une seule fois, et ensuite dès que tu utilises `new Foo()` ou `new Bar\Baz()` (avec le bon `use`), PHP va automatiquement chercher et charger le bon fichier tout seul.

---

## 3. Explication du fichier `composer.json` généré

```json
{
    "name": "adja/test-baila",
    "description": "correction",
    "autoload": {
        "psr-4": {
            "Adja\\TestBaila\\": "src/"
        }
    },
    "authors": [
        {
            "name": "AdjaNdour",
            "email": "adjacourandour4@gmail.com"
        }
    ],
    "require": {}
}
```

| Clé | Rôle |
|---|---|
| `"name"` | Identifiant unique du package, format `vendor/nom` |
| `"description"` | Résumé textuel du projet |
| `"autoload"` | Règles de chargement automatique des classes |
| `"autoload.psr-4"` | Dictionnaire `"Namespace\\": "chemin/"` — remarque le **double backslash** `\\` obligatoire en JSON car `\` est un caractère d'échappement |
| `"authors"` | Liste des personnes ayant contribué (objet avec `name` et `email`) |
| `"require"` | Dépendances de production. Vide ici car tu as dit `no` |

Note : comme tu as laissé vides `Minimum Stability`, `Package Type` et `License`, ces clés **n'apparaissent tout simplement pas** dans le JSON. Composer n'écrit pas de clés vides inutilement — c'est un fichier propre, minimal.

---

## 4. Explication des messages après confirmation

### `Do you confirm generation [yes]?`
Dernière étape de sécurité : Composer te montre un aperçu du JSON et te demande confirmation avant d'écrire réellement le fichier sur le disque.

### `Composer could not detect the root package (adja/test-baila) version, defaulting to '1.0.0'.`
Composer essaie de deviner la version de ton propre projet (souvent via un tag Git). Comme ton dépôt n'a pas de tag de version, il utilise `1.0.0` par défaut. Ce n'est **pas grave** pour un projet applicatif classique (pas une librairie publiée) — ce champ n'est utile que si d'autres projets vont dépendre du tien via un numéro de version précis.

### `Generating autoload files` / `Generated autoload files`
Composer construit maintenant les fichiers techniques dans `vendor/` qui implémentent concrètement la règle PSR-4 que tu as définie (essentiellement des tableaux PHP qui font correspondre namespaces → chemins de fichiers, optimisés pour être rapides à charger).

### `PSR-4 autoloading configured. Use "namespace Adja\TestBaila;" in src/`
Confirmation pratique : à partir de maintenant, **tout fichier PHP que tu crées dans `src/`** doit démarrer par cette ligne pour être reconnu par l'autoloader :

```php
<?php
namespace Adja\TestBaila;

class MaClasse {
    // ...
}
```

Si tu crées un sous-dossier `src/Models/`, le namespace correspondant devient `Adja\TestBaila\Models`.

### `Include the Composer autoloader with: require 'vendor/autoload.php';`
La dernière étape pour que tout fonctionne : dans ton point d'entrée principal (souvent `index.php` ou `public/index.php`), tu dois ajouter en tout premier :

```php
<?php
require 'vendor/autoload.php';

use Adja\TestBaila\MaClasse;

$obj = new MaClasse();
```

Cette seule ligne active tout le système d'autoloading pour l'ensemble du projet.

---

## 5. Résumé visuel du flux complet

```
composer init
      │
      ▼
Génère composer.json (carte d'identité + règles d'autoload)
      │
      ▼
composer install / dump-autoload
      │
      ▼
Génère vendor/autoload.php (le "moteur" qui applique les règles PSR-4)
      │
      ▼
Dans ton code : require 'vendor/autoload.php';
      │
      ▼
Tu utilises `new Adja\TestBaila\MaClasse()`
      │
      ▼
PHP trouve tout seul src/MaClasse.php grâce au mapping PSR-4
```

---

## 6. À retenir pour la suite de ton apprentissage

- `composer.json` = configuration déclarative du projet
- `composer.lock` (généré automatiquement plus tard, dès que tu ajoutes une dépendance) = verrouille les versions exactes installées, pour que ton projet soit reproductible sur une autre machine
- `vendor/` = dossier généré, **ne jamais le committer sur Git**, ni le modifier à la main (à ajouter dans `.gitignore`)
- PSR-4 est une **convention**, pas une obligation technique du langage PHP — mais c'est le standard universel de l'écosystème PHP moderne (Laravel, Symfony, etc. l'utilisent tous)
- Si tu ajoutes un nouveau fichier de classe dans `src/` et que l'autoload "ne le trouve pas", pense à lancer :
  ```bash
  composer dump-autoload
  ```
  pour régénérer le mapping.