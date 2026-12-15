<?php

declare(strict_types=1);

use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\ClientController;
use App\Controllers\CommandeController;
use App\Controllers\MedicamentController;
use App\model\AuthModel;

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$account = null;
if (isset($_SESSION['user']['id'])) {
    $account = (new AuthModel())->findById((int) $_SESSION['user']['id']);
    if ($account) {
        $_SESSION['user']['email'] = $account['email'];
    } else {
        unset($_SESSION['user']);
    }
}

$verifiedRoute = static function (string $pattern, array $action) use ($account): void {
    Flight::route($pattern, static function (...$parameters) use ($account, $action): void {
        if (!$account) {
            Flight::redirect('/login');
            return;
        }
        if ($account['email_verified_at'] === null) {
            Flight::redirect('/compte/email');
            return;
        }
        [$controller, $method] = $action;
        (new $controller())->$method(...$parameters);
    });
};

// Flight::route('GET /', [HomeController::class, 'medicamenst']);
Flight::route('GET /', [MedicamentController::class, 'getAllMedicaments']);

Flight::route('GET /logout', [AuthController::class, 'logout']);

Flight::route('GET /register', [HomeController::class, 'register']);
Flight::route('POST /register', [AuthController::class, 'registerPost']);

Flight::route('GET /login', [AuthController::class, 'login']);
Flight::route('POST /login', [AuthController::class, 'loginPost']);
Flight::route('GET /compte/email', [AuthController::class, 'emailSettings']);
Flight::route('POST /compte/email/renvoyer', [AuthController::class, 'resendEmail']);
Flight::route('POST /compte/email/changer', [AuthController::class, 'changeEmail']);
Flight::route('GET /verifier-email', [AuthController::class, 'confirmEmailForm']);
Flight::route('POST /verifier-email', [AuthController::class, 'confirmEmail']);


$verifiedRoute('GET /admin', [AuthController::class, 'admin']);


Flight::route('GET /medicaments', [MedicamentController::class, 'getAllMedicaments']);

$verifiedRoute('GET /medicaments/create', [MedicamentController::class, 'create']);
$verifiedRoute('POST /medicaments/create', [MedicamentController::class, 'createPost']);

$verifiedRoute('GET /medicaments/@id/edit', [MedicamentController::class, 'edit']);
$verifiedRoute('POST /medicaments/@id/edit', [MedicamentController::class, 'update']);

$verifiedRoute('POST /medicaments/@id/delete', [MedicamentController::class, 'delete']);

Flight::route('GET /medicaments/@id', [MedicamentController::class, 'getMedicamentDetails']);



$verifiedRoute('GET /commandes', [CommandeController::class, 'getAllCommandes']);
$verifiedRoute('GET /commandes/create', [CommandeController::class, 'create']);
$verifiedRoute('POST /commandes/create', [CommandeController::class, 'createPost']);
$verifiedRoute('GET /commandes/@id/edit', [CommandeController::class, 'edit']);
$verifiedRoute('POST /commandes/@id/edit', [CommandeController::class, 'update']);
$verifiedRoute('POST /commandes/@id/status', [CommandeController::class, 'changeStatus']);
$verifiedRoute('GET /commandes/@id', [CommandeController::class, 'detail']);



$verifiedRoute('GET /clients', [AuthController::class, 'adminclient']);

$verifiedRoute('GET /clients/create', [ClientController::class, 'create']);
$verifiedRoute('POST /clients/create', [ClientController::class, 'createPost']);

$verifiedRoute('GET /clients/@id/edit', [ClientController::class, 'edit']);
$verifiedRoute('POST /clients/@id/edit', [ClientController::class, 'update']);

$verifiedRoute('POST /clients/@id/delete', [ClientController::class, 'delete']);

$verifiedRoute('GET /clients/@id', [ClientController::class, 'getClientDetails']);


Flight::route('GET /reinitialisation', [AuthController::class, 'reinitialisation']);
Flight::route('POST /reinitialisation', [AuthController::class, 'resetPassword']);

Flight::route('GET /reset-password', [AuthController::class, 'resetPasswordForm']);
Flight::route('POST /reset-password', [AuthController::class, 'updatePassword']);
