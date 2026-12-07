<?php

declare(strict_types=1);

use App\Controllers\HomeController;

Flight::route('GET /', [HomeController::class, 'index']);
Flight::route('GET /bonjour/@nom', [HomeController::class, 'bonjour']);
Flight::route('GET /api/info', [HomeController::class, 'info']);
