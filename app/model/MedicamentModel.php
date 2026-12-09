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

    public function countMedicaments(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM medicament')->fetchColumn();
    }

    public function getAllMedicaments(int $limit, int $offset): array
    {
        $sql = 'SELECT id, nom, prix
                FROM medicament
                ORDER BY nom, id
                LIMIT :limit OFFSET :offset';
        $statement = $this->db->prepare($sql);
        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->bindValue(':offset', $offset, PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
}
