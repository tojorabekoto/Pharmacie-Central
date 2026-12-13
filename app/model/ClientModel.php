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
        // $sql = 'SELECT id, nom, prenom, email, telephone
        //         FROM client
        //         ORDER BY nom, prenom, id
        //         LIMIT :limit OFFSET :offset';

        $sql = 'SELECT id, nom, prenom, email, telephone
                FROM client
                ORDER BY id DESC
                LIMIT :limit OFFSET :offset';
        
        $statement = $this->db->prepare($sql);
        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->bindValue(':offset', $offset, PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }

    public function getClientById(int $id): ?array
    {
        $statement = $this->db->prepare(
            'SELECT id, nom, prenom, email, telephone
             FROM client
             WHERE id = :id'
        );
        $statement->bindValue(':id', $id, PDO::PARAM_INT);
        $statement->execute();
        $client = $statement->fetch(PDO::FETCH_ASSOC);

        return $client === false ? null : $client;
    }

    public function getCommandesForClient(int $clientId, ?int $userId = null): array
    {
        $statement = $this->db->prepare(
            'SELECT id, date_commande, total
             FROM "Order"
             WHERE client_id = :client_id AND (:user_id IS NULL OR user_id = :user_id)
             ORDER BY date_commande DESC, id DESC'
        );
        $statement->bindValue(':client_id', $clientId, PDO::PARAM_INT);
        $statement->bindValue(':user_id', $userId, $userId === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createClient(
    string $nom,
    string $prenom,
    ?string $email,
    ?string $telephone
    ): bool {
        $sql = 'INSERT INTO client (nom, prenom, email, telephone)
                VALUES (:nom, :prenom, :email, :telephone)';

        $statement = $this->db->prepare($sql);

        return $statement->execute([
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':email' => $email,
            ':telephone' => $telephone,
        ]);
    }

    public function updateClient(
    int $id,
    string $nom,
    string $prenom,
    ?string $email,
    ?string $telephone
    ): bool {
        $sql = 'UPDATE client
                SET nom = :nom,
                    prenom = :prenom,
                    email = :email,
                    telephone = :telephone
                WHERE id = :id';

        $statement = $this->db->prepare($sql);

        return $statement->execute([
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':email' => $email,
            ':telephone' => $telephone,
            ':id' => $id,
        ]);
    }

    public function deleteClient(int $id): bool
    {
        $statement = $this->db->prepare(
            'DELETE FROM client WHERE id = :id'
        );

        return $statement->execute([
            ':id' => $id
        ]);
    }
}
