<?php

declare(strict_types=1);

namespace App\Controllers;

use Flight;
use App\model\MedicamentModel;

class MedicamentController
{
    private const ITEMS_PER_PAGE = 13;

    private MedicamentModel $model;

    public function __construct()
    {
        $this->model = new MedicamentModel();
    }

    public function getAllMedicaments(): void
    {
        $pageValue = $_GET['page'] ?? '1';
        $requestedPage = is_string($pageValue) || is_int($pageValue)
            ? filter_var($pageValue, FILTER_VALIDATE_INT)
            : false;
        $page = $requestedPage !== false && $requestedPage > 0 ? $requestedPage : 1;
        $totalItems = $this->model->countMedicaments();
        $totalPages = max(1, (int) ceil($totalItems / self::ITEMS_PER_PAGE));
        $page = min($page, $totalPages);
        $offset = ($page - 1) * self::ITEMS_PER_PAGE;

        $medicaments = $this->model->getAllMedicaments(self::ITEMS_PER_PAGE, $offset);
        Flight::render('medicament', [
            'medicaments' => $medicaments,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalItems' => $totalItems,
        ]);
    }
}