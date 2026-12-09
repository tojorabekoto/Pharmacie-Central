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

    public function countCommandes(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM commande')->fetchColumn();
    }

    public function listCommand(int $limit, int $offset): array
    {
        $sql = 'SELECT commande.id, client.nom AS client_nom, client.prenom AS client_prenom,
                       commande.date_commande, commande.total
                FROM commande
                INNER JOIN client ON client.id = commande.client_id
                ORDER BY commande.date_commande DESC, commande.id DESC
                LIMIT :limit OFFSET :offset';
        $statement = $this->db->prepare($sql);
        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->bindValue(':offset', $offset, PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }
}