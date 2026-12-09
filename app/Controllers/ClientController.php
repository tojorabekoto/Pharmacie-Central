<?php

declare(strict_types=1);

namespace App\Controllers;

use Flight;
use App\model\ClientModel;

class ClientController
{
    private const ITEMS_PER_PAGE = 13;

    private ClientModel $model;

    public function __construct()
    {
        $this->model = new ClientModel();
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
        $clientId = filter_var($id, FILTER_VALIDATE_INT);
        if ($clientId === false || $clientId < 1) {
            Flight::notFound();
            return;
        }

        $client = $this->model->getClientById($clientId);
        if ($client === null) {
            Flight::notFound();
            return;
        }

        $pageValue = $_GET['page'] ?? '1';
        $requestedPage = is_string($pageValue) || is_int($pageValue)
            ? filter_var($pageValue, FILTER_VALIDATE_INT)
            : false;
        $listPage = $requestedPage !== false && $requestedPage > 0 ? $requestedPage : 1;

        Flight::render('client_detail', [
            'client' => $client,
            'commandes' => $this->model->getCommandesForClient($clientId),
            'listPage' => $listPage,
        ]);
    }
}