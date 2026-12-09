<?php

declare(strict_types=1);

namespace App\Controllers;

use Flight;
use App\model\CommandeModel;

class CommandeController
{
    private const ITEMS_PER_PAGE = 13;

    private CommandeModel $model;

    public function __construct()
    {
        $this->model = new CommandeModel();
    }

    public function getAllCommandes(): void
    {
        $pageValue = $_GET['page'] ?? '1';
        $requestedPage = is_string($pageValue) || is_int($pageValue)
            ? filter_var($pageValue, FILTER_VALIDATE_INT)
            : false;
        $page = $requestedPage !== false && $requestedPage > 0 ? $requestedPage : 1;
        $totalItems = $this->model->countCommandes();
        $totalPages = max(1, (int) ceil($totalItems / self::ITEMS_PER_PAGE));
        $page = min($page, $totalPages);
        $offset = ($page - 1) * self::ITEMS_PER_PAGE;

        $commandes = $this->model->listCommand(self::ITEMS_PER_PAGE, $offset);
        Flight::render('commande', [
            'commandes' => $commandes,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalItems' => $totalItems,
        ]);
    }
}