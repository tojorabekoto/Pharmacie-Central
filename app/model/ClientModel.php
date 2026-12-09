<?php

declare(strict_types=1);

namespace App\model;

use App\config\Database;
use PDO;

class ClientModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function countClients(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM client')->fetchColumn();
    }

    public function listClients(int $limit, int $offset): array
    {
        $sql = 'SELECT id, nom, prenom, email, telephone
                FROM client
                ORDER BY nom, prenom, id
                LIMIT :limit OFFSET :offset';
        $statement = $this->db->prepare($sql);
        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->bindValue(':offset', $offset, PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }
}