# Eden Shop — projet fil rouge du cours « POO en PHP »

Une mini-boutique qui grandit à chaque étape. Chaque dossier `etape-XX` est complet et se lance tout seul.

## Lancer le projet

Prérequis : PHP 8.1 ou plus (`php -v`). Aucun Apache, MAMP ou XAMPP n'est nécessaire.

Dans le dossier `eden-shop` :

```bash
php -S localhost:8000 -d display_errors=1 -d error_reporting=E_ALL
```

Puis ouvrir http://localhost:8000/etape-00/ , http://localhost:8000/etape-01/ , etc.
Les options `-d` affichent toutes les erreurs dans la page : les étapes 0 et 1 en montrent volontairement.

## Les étapes

| Dossier | Notion | Ce qu'on voit dans le navigateur |
|---|---|---|
| etape-00 | Le problème des tableaux | Un prix négatif et un « Warning » dû à une faute de frappe |
| etape-01 | Classe, objet, propriété, `new`, `->` | Les cartes produits + `var_dump` d'un objet |
| etape-02 | Méthodes et `$this` | Prix formatés « 19,90 € », cartes générées par l'objet |
| etape-03 | Constructeur | 5 produits créés en 5 lignes |
| etape-04 | Encapsulation : `private`, getters, setters, exceptions | Le produit refuse un prix négatif |
| etape-05 | Composition : un Panier contient des Produits | Tableau du panier avec total |
| etape-06 | Héritage : `extends`, `parent::`, `protected`, redéfinition | Badges « 📦 poids » / « ⬇ téléchargement » + frais de port |
| etape-07 | Classe abstraite et interface | Tableau « Livrable ? » + erreur `new Produit()` |
| etape-08 | `static` et constantes | Références EDEN-001…, livraison offerte dès 50 € |
| etape-09 | Namespaces, autoload, JSON | Catalogue chargé depuis `produits.json`, fichiers chargés automatiquement |
| etape-10 | Tout ensemble + session | Une vraie boutique : boutons « Ajouter au panier », « Vider » |

## Corrigés des cas pratiques

Dans `corriges/cp1` à `corriges/cp6` (http://localhost:8000/corriges/cp1/ …).

## Composer (étape 9)

`composer.json` déclare l'autoload PSR-4 `EdenShop\ => src/`. Avec Composer installé :
`composer dump-autoload` puis remplacer `require 'autoload.php'` par `require 'vendor/autoload.php'`.
