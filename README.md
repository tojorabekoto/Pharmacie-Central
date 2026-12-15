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

## Vérification de l’adresse e-mail

La base SQLite fournie inclut la vérification. Sur une copie plus ancienne,
appliquer une fois `db/migrate_email_verification.sql`
après avoir arrêté l’application et sauvegardé la base.

```powershell
sqlite3 db/pharmacie.db ".read db/migrate_email_verification.sql"
```

Les comptes existants doivent confirmer leur adresse depuis **Mon adresse e-mail**.
La migration invalide les anciens liens de réinitialisation de mot de passe.
Sur une base créée avec `db/schema.sql` et `db/seed.sql`, les quatre comptes fictifs
du jeu de démonstration sont prévalidés.

Configurer `APP_URL` avec l’URL publique de l’application et `MAIL_FROM` avec
l’adresse expéditrice. L’application utilise `mail()` de PHP. Sous Windows,
elle nécessite un serveur SMTP configuré dans PHP. Exemple avec un puits SMTP
local déjà à l’écoute sur le port 1025.

```powershell
$env:APP_URL = 'http://localhost:8000'
$env:MAIL_FROM = 'pharmacie@example.test'
php -d SMTP=127.0.0.1 -d smtp_port=1025 -S localhost:8000 -t public
```

Après l’inscription, ouvrir le lien reçu puis cliquer sur **Confirmer mon
adresse e-mail**. En cas d’expiration ou d’échec d’envoi, se connecter pour
renvoyer le message. Un nouveau lien rend le précédent inutilisable. Les liens
sont à usage unique, valables une heure, et les envois de confirmation sont
espacés d’au moins une minute par compte. La réinitialisation du mot de passe
utilise également cette configuration de messagerie.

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
