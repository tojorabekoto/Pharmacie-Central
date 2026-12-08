<?php

declare(strict_types=1);

namespace App\model;

use App\config\Database;
use PDO;

class PharmacieModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }
}
