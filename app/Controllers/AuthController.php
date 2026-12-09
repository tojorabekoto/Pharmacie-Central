<?php

declare(strict_types=1);

namespace App\Controllers;

use App\model\AuthModel;
use Flight;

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

    public function admin(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        if (!isset($_SESSION['user']['id'])) {
            Flight::redirect('/login');
            return;
        }

        if (
        $this->model->authorize(
            (int) $_SESSION['user']['id'],
            'acces_admin'
        )) {
            Flight::render('admin', ['user' => $_SESSION['user']]);
        } else {
            Flight::halt(403, 'Accès refusé !');
        }

        // echo ($_SESSION['user']['id']);

        // Flight::render('admin');
    }
}
