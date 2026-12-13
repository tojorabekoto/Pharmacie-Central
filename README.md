# flight-app

Projet Flight PHP (v3) prévu pour PHP 8.2.12 et 8.4.26.

## Installation

Le ZIP contient déjà Flight (dossier `vendor/`) : rien à installer. Après un
`git clone`, ou si `vendor/` manque, il faut [Composer](https://getcomposer.org/),
puis dans le dossier du projet :

```powershell
composer install
```

## Lancer

Avec le serveur intégré de PHP, puis ouvrir http://localhost:8000 :

```powershell
php -S localhost:8000 -t public
```

Avec XAMPP : copier le dossier `flight-app` dans `htdocs`, démarrer Apache, puis
ouvrir http://localhost/flight-app/ (`mod_rewrite` doit être activé).

## Base de données des commandes

Le fichier SQLite fourni est prêt à l'emploi. Pour repartir d'une base vide,
exécuter `db/schema.sql` puis `db/seed.sql` sur `db/pharmacie.db`.
Pour mettre à jour une copie de l'ancienne base, arrêter l'application, faire une
sauvegarde de la base, puis exécuter `db/migrate_etape2.sql` une fois, par exemple avec
le client SQLite depuis la racine du projet.

```powershell
sqlite3 db/pharmacie.db ".read db/migrate_etape2.sql"
```

Les commandes historiques sont importées comme brouillons sans propriétaire.
Le gestionnaire peut les retrouver dans la liste des commandes.
Les comptes de démonstration de la base fournie et du jeu de données utilisent
le mot de passe `0000`, par exemple `tonia@pharmacie.mg` pour un utilisateur et
`camilla@pharmacie.mg` pour un gestionnaire.

## Structure

| Chemin | Rôle |
|---|---|
| `public/index.php` | point d'entrée |
| `app/bootstrap.php` | configuration et démarrage |
| `app/routes.php` | routes |
| `app/Controllers/` | contrôleurs (namespace `App\Controllers`) |
| `app/views/` | vues |

`config.platform.php` vaut `8.2.12` dans `composer.json` : Composer n'installe
ainsi que des paquets compatibles avec la plus ancienne des deux versions.
