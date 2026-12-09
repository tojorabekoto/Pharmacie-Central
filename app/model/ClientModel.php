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

    public function listClients(): array
    {
        $sql = 'SELECT id, nom, prenom, email, telephone FROM client ORDER BY nom, prenom, id';

        return $this->db->query($sql)->fetchAll();
    }
}