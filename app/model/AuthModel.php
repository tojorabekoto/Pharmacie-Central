<?php

declare(strict_types=1);

namespace App\model;

use App\config\Database;
use PDO;
use PDOException;

class AuthModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function register(string $nom, string $prenom, string $email, string $password): bool
    {
        $sql = "INSERT INTO user (nom, prenom, email, mot_de_passe)
                VALUES (:nom, :prenom, :email, :password)";

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $this->db->beginTransaction();

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':nom' => $nom,
                ':prenom' => $prenom,
                ':email' => $email,
                ':password' => $hash,
            ]);
            $role = $this->db->prepare("INSERT INTO user_role (user_id, role_id)
                SELECT ?, id FROM role WHERE nom = 'utilisateur'");
            $role->execute([$this->db->lastInsertId()]);
            if ($role->rowCount() !== 1) {
                throw new PDOException('Le rôle utilisateur est absent.');
            }
            return $this->db->commit();
        } catch (PDOException $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function findByEmail(string $email): array|false
    {
        $sql = "SELECT * FROM user WHERE email = :email";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':email' => $email]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function login(string $email, string $password): array|false
    {
        $user = $this->findByEmail($email);

        if (!$user || !password_verify($password, $user['mot_de_passe'])) {
            return false;
        }

        return $user;
    }

    public function hasPermission(int $userId, string $permission): bool {

        $sql = "
            SELECT COUNT(*)
            FROM user_role ur
            JOIN role_permission rp
                ON ur.role_id = rp.role_id
            JOIN permission p
                ON rp.permission_id = p.id
            WHERE ur.user_id = ?
            AND p.nom = ?
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId, $permission]);

        return $stmt->fetchColumn() > 0;
    }


    public function authorize(int $userId, string $permission): bool {

        if (!$this->hasPermission($userId, $permission)) {
            // http_response_code(403);
            // exit("Accès refusé !");
            return false;
        }
        return true;
    }

    
}
