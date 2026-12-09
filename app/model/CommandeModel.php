<?php

declare(strict_types=1);

namespace App\model;

use App\config\Database;
use PDO;

class CommandeModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function listCommand(): array
    {
        $sql = 'SELECT id, client_id, date_commande, total FROM commande
                ORDER BY date_commande DESC, id DESC';

        return $this->db->query($sql)->fetchAll();
    }
}