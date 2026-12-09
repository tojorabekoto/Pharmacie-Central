<?php

declare(strict_types=1);

namespace App\Controllers;

use Flight;
use App\model\MedicamentModel;

class MedicamentController
{
    private MedicamentModel $model;

    public function __construct()
    {
        $this->model = new MedicamentModel();
    }

    public function getAllMedicaments(): array
    {
        // Flight::json(
        $medicaments = $this->model->getAllMedicaments();
        return $medicaments;
    }
}