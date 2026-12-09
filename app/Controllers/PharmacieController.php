<?php

declare(strict_types=1);

namespace App\Controllers;  

use App\model\PharmacieModel;

class PharmacieController
{
    private PharmacieModel $model;

    public function __construct()
    {
        $this->model = new PharmacieModel();
    }

    public function index(): void
    {
        $connected = $this->model->testConnection();

        require_once dirname(__DIR__) . '/view/home.php';
    }
}