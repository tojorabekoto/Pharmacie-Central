<?php

declare(strict_types=1);

namespace App\model;

use App\config\Database;
use PDO;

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

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':email' => $email,
            ':password' => password_hash($password, PASSWORD_DEFAULT)
        ]);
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

    // public function checkUserRole(int $userId): array
    // {
    //     $sql = "SELECT r.nom AS role
    //             FROM user u
    //             JOIN user_role ur ON u.id = ur.user_id
    //             JOIN role r ON ur.role_id = r.id
    //             WHERE u.id = 1";
    //             // WHERE u.id = :userId";

    //     $stmt = $this->db->prepare($sql);
    //     $stmt->execute([':userId' => $userId]);

    //     return $stmt->fetchAll(PDO::FETCH_COLUMN);
    // }

    // public function checkPagePer

    // public function checkPermissions(int $userId): array
    // {
    //     $sql = "SELECT p.nom AS permission
    //             FROM user u
    //             JOIN user_role up ON u.id = up.user_id
    //             JOIN permission p ON up.role_id = p.id
    //             WHERE u.id = 4";

    //     $stmt = $this->db->prepare($sql);
    //     $stmt->execute([':userId' => $userId]);

    //     return $stmt->fetchAll(PDO::FETCH_COLUMN);
    // }
}
