<?php

declare(strict_types=1);

namespace App\Controllers;

use Flight;
use App\model\ClientModel;
use App\model\AuthModel;


class ClientController
{
    private const ITEMS_PER_PAGE = 13;
    
    private ClientModel $model;
    private AuthModel $authModel;

   public function __construct()
    {
        $this->model = new ClientModel();
        $this->authModel = new AuthModel();
    }

    public function getAllClients(): void
    {
        $pageValue = $_GET['page'] ?? '1';
        $requestedPage = is_string($pageValue) || is_int($pageValue)
            ? filter_var($pageValue, FILTER_VALIDATE_INT)
            : false;
        $page = $requestedPage !== false && $requestedPage > 0 ? $requestedPage : 1;
        $totalItems = $this->model->countClients();
        $totalPages = max(1, (int) ceil($totalItems / self::ITEMS_PER_PAGE));
        $page = min($page, $totalPages);
        $offset = ($page - 1) * self::ITEMS_PER_PAGE;

        $clients = $this->model->listClients(self::ITEMS_PER_PAGE, $offset);
        Flight::render('client', [
            'clients' => $clients,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalItems' => $totalItems,
        ]);
    }

    public function getClientDetails(string $id): void
    {
        $pageValue = $_GET['page'] ?? '1';
        $requestedPage = is_string($pageValue) || is_int($pageValue)
            ? filter_var($pageValue, FILTER_VALIDATE_INT)
            : false;
        $listPage = $requestedPage !== false && $requestedPage > 0 ? $requestedPage : 1;

        $clientId = filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $client = $clientId === false ? null : $this->model->getClientById($clientId);
        if ($client === null) {
            Flight::response()->status(404);

            Flight::render('erreur', [
                'titre' => 'Client introuvable',
                'message' => 'Aucune fiche client ne correspond à cet identifiant.',
                'returnUrl' => '/clients',
            ]);

            return;
        }

        $userId = (int) ($_SESSION['user']['id'] ?? 0);
        $commandes = [];
        if ($userId > 0) {
            if ($this->authModel->authorize($userId, 'consulter_commandes')) {
                $commandes = $this->model->getCommandesForClient($clientId);
            } elseif ($this->authModel->authorize($userId, 'gerer_commandes')) {
                $commandes = $this->model->getCommandesForClient($clientId, $userId);
            }
        }

        Flight::render('client_detail', [
            'client' => $client,
            'commandes' => $commandes,
            'listPage' => $listPage,
        ]);
    }

    public function create(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (
            !isset($_SESSION['user']['id']) ||
            !$this->authModel->authorize(
                (int) $_SESSION['user']['id'],
                'acces_admin'
            )
        ) {
            Flight::render('access_denied');
            return;
        }

        Flight::render('client_create');
    }

    public function createPost(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (
            !isset($_SESSION['user']['id']) ||
            !$this->authModel->authorize(
                (int) $_SESSION['user']['id'],
                'acces_admin'
            )
        ) {
            Flight::render('access_denied');
            return;
        }

        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $telephone = trim($_POST['telephone'] ?? '');

        if ($nom === '' || $prenom === '') {
            Flight::render('client_create', [
                'error' => 'Le nom et le prénom sont obligatoires.',
            ]);
            return;
        }

        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Flight::render('client_create', [
                'error' => 'Adresse email invalide.',
            ]);
            return;
        }

        try {
            $this->model->createClient(
                $nom,
                $prenom,
                $email !== '' ? $email : null,
                $telephone !== '' ? $telephone : null
            );

            Flight::redirect('/clients');

        } catch (\PDOException $e) {
            Flight::render('client_create', [
                'error' => 'Erreur lors de la création du client.',
            ]);
        }
    }        

    public function edit(string $id): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    if (
        !isset($_SESSION['user']['id']) ||
        !$this->authModel->authorize(
            (int) $_SESSION['user']['id'],
            'acces_admin'
        )
    ) {
        Flight::render('access_denied');
        return;
    }

    $clientId = filter_var(
        $id,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    $client = $clientId === false
        ? null
        : $this->model->getClientById($clientId);

    if ($client === null) {
        Flight::response()->status(404);

        Flight::render('erreur', [
            'titre' => 'Client introuvable',
            'message' => 'Impossible de modifier ce client.',
            'returnUrl' => '/clients',
            'basePath' => rtrim(Flight::request()->base, '/') . '/',
        ]);

        return;
    }

    Flight::render('client_edit', [
        'client' => $client,
    ]);
}

public function update(string $id): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    if (
        !isset($_SESSION['user']['id']) ||
        !$this->authModel->authorize(
            (int) $_SESSION['user']['id'],
            'acces_admin'
        )
    ) {
        Flight::render('access_denied');
        return;
    }

    $clientId = filter_var(
        $id,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    if ($clientId === false) {
        Flight::notFound();
        return;
    }

    $client = $this->model->getClientById($clientId);

    if ($client === null) {
        Flight::response()->status(404);
        Flight::render('erreur', [
            'titre' => 'Client introuvable',
            'message' => 'Ce client n’existe pas.',
            'returnUrl' => '/clients',
            'basePath' => rtrim(Flight::request()->base, '/') . '/',
        ]);
        return;
    }

    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');

    if ($nom === '' || $prenom === '') {
        Flight::render('client_edit', [
            'client' => array_merge($client, [
                'nom' => $nom,
                'prenom' => $prenom,
                'email' => $email,
                'telephone' => $telephone,
            ]),
            'error' => 'Le nom et le prénom sont obligatoires.',
        ]);
        return;
    }

    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        Flight::render('client_edit', [
            'client' => array_merge($client, [
                'nom' => $nom,
                'prenom' => $prenom,
                'email' => $email,
                'telephone' => $telephone,
            ]),
            'error' => 'Adresse email invalide.',
        ]);
        return;
    }

    try {
        $this->model->updateClient(
            $clientId,
            $nom,
            $prenom,
            $email !== '' ? $email : null,
            $telephone !== '' ? $telephone : null
        );

        Flight::redirect('/clients/' . $clientId);

    } catch (\PDOException $e) {
        Flight::render('client_edit', [
            'client' => array_merge($client, [
                'nom' => $nom,
                'prenom' => $prenom,
                'email' => $email,
                'telephone' => $telephone,
            ]),
            'error' => 'Erreur lors de la modification du client.',
        ]);
    }
}

    public function delete(string $id): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    // Vérification administrateur
    if (
        !isset($_SESSION['user']['id']) ||
        !$this->authModel->authorize(
            (int) $_SESSION['user']['id'],
            'acces_admin'
        )
    ) {
        Flight::render('access_denied');
        return;
    }

    // Vérification de l'identifiant
    $clientId = filter_var(
        $id,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    if ($clientId === false) {
        Flight::notFound();
        return;
    }

    // Vérification de l'existence du client
    $client = $this->model->getClientById($clientId);

    if ($client === null) {
        Flight::notFound();
        return;
    }

    try {
        $this->model->deleteClient($clientId);

        Flight::redirect('/clients');

    } catch (\PDOException $e) {
        Flight::halt(500, 'Erreur lors de la suppression du client.');
    }
}
}
