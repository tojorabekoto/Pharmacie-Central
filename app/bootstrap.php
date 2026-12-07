<?php

declare(strict_types=1);

$autoload = __DIR__ . '/../vendor/autoload.php';

if (!is_file($autoload)) {
    http_response_code(500);
    exit('Dépendances manquantes : lancez "composer install" à la racine du projet.');
}

require $autoload;

Flight::set('flight.views.path', __DIR__ . '/views');
Flight::set('flight.log_errors', true);

require __DIR__ . '/routes.php';

Flight::start();
