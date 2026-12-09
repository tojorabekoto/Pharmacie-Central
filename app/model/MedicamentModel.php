<?php

declare(strict_types=1);

namespace App\model;

use App\config\Database;
use PDO;

class MedicamentModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

        public function getAllMedicaments(): array
    {
        $sql = "SELECT * FROM medicament";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

}
