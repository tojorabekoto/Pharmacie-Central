<?php

declare(strict_types=1);

// Sous Apache, le .htaccess de la racine renvoie vers public/ sans que "/public"
// apparaisse dans l'URL : on le retire aussi de SCRIPT_NAME pour que Flight
// reconnaisse les routes.
$script = $_SERVER['SCRIPT_NAME'] ?? '';
$dossierPublic = str_replace(' ', '%20', substr($script, 0, -strlen('index.php')));

if (str_ends_with($script, '/public/index.php')
    && !str_starts_with($_SERVER['REQUEST_URI'] ?? '', $dossierPublic)) {
    $_SERVER['SCRIPT_NAME'] = substr($script, 0, -strlen('/public/index.php')) . '/index.php';
}

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

require __DIR__ . '/../app/bootstrap.php';
