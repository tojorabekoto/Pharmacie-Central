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

    public function testConnection(): bool
    {
        try {
            return $this->db->query('SELECT 1')->fetchColumn() == 1;
        } catch (\PDOException $e) {
            return false;
        }
    }

}
