<?php

declare(strict_types=1);

namespace App\Controllers;

use App\model\AuthModel;
use Flight;

use App\Controllers\ClientController;

class AuthController
{
    private AuthModel $model;

    public function __construct()
    {
        $this->model = new AuthModel();
    }

    public function register(): void
    {
        Flight::render('register');
    }

    public function registerPost(): void
    {   

        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if ($nom === '' || $prenom === '' || $email === '' || $password === '') {
            Flight::redirect('/register');
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Flight::redirect('/register');
            return;
        }

        if (strlen($password) < 4 || $password !== $confirmPassword) {
            Flight::redirect('/register');
            return;
        }

        try {
            if ($this->model->findByEmail($email)) {
                Flight::redirect('/register');
                return;
            }

            $this->model->register($nom, $prenom, $email, $password);

            Flight::redirect('/login');

        } catch (\PDOException $e) {
            Flight::halt(500, 'Erreur lors de la création du compte.');
        }
    }

    public function login(): void
    {
        Flight::render('login');
    }

    public function loginPost(): void
    {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($email === '' || $password === '') {
            Flight::redirect('/login');
            return;
        }

        $user = $this->model->login($email, $password);

        if (!$user) {
            Flight::redirect('/login');
            return;
        }

        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id' => $user['id'],
            'nom' => $user['nom'],
            'prenom' => $user['prenom'],
            'email' => $user['email']
        ];

        Flight::redirect('/');
    }

    public function logout(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        $_SESSION = [];
        session_destroy();

        Flight::redirect('/login');
    }

    public function adminclient(): void
    {
        if (!isset($_SESSION['user']['id'])) {
            Flight::render('access_denied');
            return;
        }

        if ($this->model->authorize(
            (int) $_SESSION['user']['id'],
            'acces_admin'
        )) {
            (new ClientController())->getAllClients();
            return;
        }

        Flight::render('access_denied');
    }

    public function reinitialisation(): void
    {
        Flight::render('reinitialisation');
    }

    
    public function resetPassword(): void
    {
        $email = trim($_POST['email'] ?? '');

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Flight::redirect('/forgot-password');
            return;
        }

        try {
            if (!$this->model->findByEmail($email)) {
                Flight::redirect('/login');
                return;
            }

            $token = $this->model->resetPassword($email);

            $link = '/reset-password?token=' . urlencode($token);
            Flight::render('reinitialisation', ['link' => $link]);
            return;

        } catch (\PDOException $e) {
            Flight::JSON(['error' => $e->getMessage()], 500);
            Flight::halt(500, 'Erreur lors de la réinitialisation du mot de passe.');
        }
    }

    public function resetPasswordForm(): void
    {
        $token = trim($_GET['token'] ?? '');

        Flight::render('reset_password', [
            'token' => $token,
            'error' => $token === '' ? 'Lien de réinitialisation invalide.' : '',
        ]);
    }

    public function updatePassword(): void
    {
        $token = trim($_POST['token'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmation = $_POST['confirm_password'] ?? '';

        if ($token === '' || strlen($password) < 4 || $password !== $confirmation) {
            Flight::render('reset_password', [
                'token' => $token,
                'error' => 'Vérifiez le lien et saisissez deux mots de passe identiques (4 caractères minimum).',
            ]);
            return;
        }

        try {
            if (!$this->model->updatePassword($token, $password)) {
                Flight::render('reset_password', [
                    'token' => '',
                    'error' => 'Ce lien est invalide ou expiré. Demandez-en un nouveau.',
                ]);
                return;
            }

            Flight::redirect('/login');
        } catch (\PDOException $e) {
            Flight::halt(500, 'Erreur lors de la mise à jour du mot de passe.');
        }
    }


    
}
