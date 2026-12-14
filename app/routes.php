<?php

declare(strict_types=1);

use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\ClientController;
use App\Controllers\CommandeController;
use App\Controllers\MedicamentController;

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Flight::route('GET /', [HomeController::class, 'medicamenst']);
Flight::route('GET /', [MedicamentController::class, 'getAllMedicaments']);

Flight::route('GET /logout', [AuthController::class, 'logout']);

Flight::route('GET /register', [HomeController::class, 'register']);
Flight::route('POST /register', [AuthController::class, 'registerPost']);

Flight::route('GET /login', [HomeController::class, 'login']);
Flight::route('POST /login', [AuthController::class, 'loginPost']);


Flight::route('GET /admin', [AuthController::class, 'admin']);


Flight::route('GET /medicaments', [MedicamentController::class, 'getAllMedicaments']);

Flight::route('GET /medicaments/create', [MedicamentController::class, 'create']);
Flight::route('POST /medicaments/create', [MedicamentController::class, 'createPost']);

Flight::route('GET /medicaments/@id/edit', [MedicamentController::class, 'edit']);
Flight::route('POST /medicaments/@id/edit', [MedicamentController::class, 'update']);

Flight::route('POST /medicaments/@id/delete', [MedicamentController::class, 'delete']);

Flight::route('GET /medicaments/@id', [MedicamentController::class, 'getMedicamentDetails']);



Flight::route('GET /commandes', [CommandeController::class, 'getAllCommandes']);
Flight::route('GET /commandes/create', [CommandeController::class, 'create']);
Flight::route('POST /commandes/create', [CommandeController::class, 'createPost']);
Flight::route('GET /commandes/@id/edit', [CommandeController::class, 'edit']);
Flight::route('POST /commandes/@id/edit', [CommandeController::class, 'update']);
Flight::route('POST /commandes/@id/status', [CommandeController::class, 'changeStatus']);
Flight::route('GET /commandes/@id', [CommandeController::class, 'detail']);



Flight::route('GET /clients', [AuthController::class, 'adminclient']);

Flight::route('GET /clients/create', [ClientController::class, 'create']);
Flight::route('POST /clients/create', [ClientController::class, 'createPost']);

Flight::route('GET /clients/@id/edit', [ClientController::class, 'edit']);
Flight::route('POST /clients/@id/edit', [ClientController::class, 'update']);

Flight::route('POST /clients/@id/delete', [ClientController::class, 'delete']);

Flight::route('GET /clients/@id', [ClientController::class, 'getClientDetails']);


Flight::route('GET /reinitialisation', [AuthController::class, 'reinitialisation']);
Flight::route('POST /reinitialisation', [AuthController::class, 'resetPassword']);

Flight::route('GET /reset-password', [AuthController::class, 'resetPasswordForm']);
Flight::route('POST /reset-password', [AuthController::class, 'updatePassword']);