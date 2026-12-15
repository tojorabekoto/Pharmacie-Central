<?php

declare(strict_types=1);

namespace App\Controllers;

use App\EmailLink;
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
            $user = $this->model->findByEmail($email);
            $_SESSION['login_notice'] = $this->sendVerification($user, null);

            Flight::redirect('/login');

        } catch (\PDOException $e) {
            Flight::halt(500, 'Erreur lors de la création du compte.');
        }
    }

    public function login(): void
    {
        $notice = $_SESSION['login_notice'] ?? '';
        unset($_SESSION['login_notice']);
        Flight::render('login', ['notice' => $notice]);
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
        unset($_SESSION['email_csrf']);

        $_SESSION['user'] = [
            'id' => $user['id'],
            'nom' => $user['nom'],
            'prenom' => $user['prenom'],
            'email' => $user['email']
        ];

        Flight::redirect($user['email_verified_at'] === null ? '/compte/email' : '/');
    }

    public function emailSettings(): void
    {
        $user = $this->account();
        if (!$user) {
            return;
        }

        $notice = $_SESSION['email_notice'] ?? '';
        unset($_SESSION['email_notice']);
        Flight::render('email_settings', [
            'user' => $user,
            'notice' => $notice,
            'csrf' => $_SESSION['email_csrf'] ??= bin2hex(random_bytes(32)),
        ]);
    }

    public function resendEmail(): void
    {
        $user = $this->account();
        if (!$user || !$this->checkEmailForm()) {
            return;
        }

        if ($user['email_verified_at'] === null || $user['pending_email'] !== null) {
            $_SESSION['email_notice'] = $this->sendVerification($user, $user['pending_email']);
        }
        Flight::redirect('/compte/email');
    }

    public function changeEmail(): void
    {
        $user = $this->account();
        if (!$user || !$this->checkEmailForm()) {
            return;
        }

        $email = trim(is_string($_POST['email'] ?? null) ? $_POST['email'] : '');
        $password = $_POST['password'] ?? null;
        if (!is_string($password) || !password_verify($password, $user['mot_de_passe'])) {
            $notice = 'Le mot de passe actuel est incorrect.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strcasecmp($email, $user['email']) === 0) {
            $notice = 'Saisissez une nouvelle adresse e-mail valide.';
        } elseif ($this->model->findByEmail($email)) {
            $notice = 'Cette adresse e-mail est indisponible.';
        } else {
            $notice = $this->sendVerification($user, $email);
        }

        $_SESSION['email_notice'] = $notice;
        Flight::redirect('/compte/email');
    }

    public function confirmEmailForm(): void
    {
        Flight::response()->header('Referrer-Policy', 'no-referrer');
        Flight::response()->header('Cache-Control', 'no-store');
        Flight::render('email_confirm', ['token' => self::readEmailToken($_GET['token'] ?? null)]);
    }

    public function confirmEmail(): void
    {
        $token = self::readEmailToken($_POST['token'] ?? null);
        $confirmed = $token !== '' && $this->model->confirmEmail($token);
        if (!$confirmed) {
            Flight::response()->status(400);
        }
        Flight::render('email_confirm', ['token' => '', 'confirmed' => $confirmed]);
    }

    private static function readEmailToken(mixed $token): string
    {
        return is_string($token) && preg_match('/\A[0-9a-f]{64}\z/', $token) ? $token : '';
    }

    private function sendVerification(array $user, ?string $pendingEmail): string
    {
        $token = $this->model->issueEmailToken($user, $pendingEmail);
        if ($token === null) {
            return 'Patientez une minute avant de demander un nouveau lien.';
        }
        return EmailLink::send($pendingEmail ?? $user['email'], 'Confirmation de votre adresse e-mail', '/verifier-email', $token)
            ? 'Le lien de confirmation a été envoyé.'
            : 'L’envoi du lien a échoué. Vous pourrez réessayer dans une minute depuis votre compte.';
    }

    private function account(): array|false
    {
        $user = $this->model->findById((int) ($_SESSION['user']['id'] ?? 0));
        if (!$user) {
            Flight::redirect('/login');
        }
        return $user;
    }

    private function checkEmailForm(): bool
    {
        $token = $_POST['csrf'] ?? null;
        if (!is_string($token) || !isset($_SESSION['email_csrf']) || !hash_equals($_SESSION['email_csrf'], $token)) {
            Flight::halt(403, 'Formulaire expiré. Rechargez la page du compte.');
            return false;
        }
        return true;
    }

    public function admin(): void
    {
        $user = $_SESSION['user'] ?? null;
        if (!$user || !$this->model->authorize((int) $user['id'], 'acces_admin')) {
            Flight::response()->status(403);
            Flight::render('access_denied');
            return;
        }
        Flight::render('admin', ['user' => $user]);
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
            Flight::redirect('/reinitialisation');
            return;
        }

        try {
            $user = $this->model->findByEmail($email);
            if ($user) {
                $token = $this->model->resetPassword($user);
                if ($token !== null) {
                    EmailLink::send($email, 'Reinitialisation de votre mot de passe', '/reset-password', $token);
                }
            }

            Flight::render('reinitialisation', ['notice' => 'Si cette adresse est associée à un compte, un lien de réinitialisation vous sera envoyé.']);
            return;

        } catch (\PDOException $e) {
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
