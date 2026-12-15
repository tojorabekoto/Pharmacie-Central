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

    public function findById(int $id): array|false
    {
        $stmt = $this->db->prepare('SELECT * FROM user WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function issueEmailToken(array $user, ?string $pendingEmail): ?string
    {
        $token = bin2hex(random_bytes(32));
        $now = time();
        $stmt = $this->db->prepare(
            'UPDATE user
             SET pending_email = ?, email_token_hash = ?, email_token_expires_at = ?, email_token_sent_at = ?
             WHERE id = ? AND email = ? AND mot_de_passe = ?
               AND email_token_hash IS ?
               AND (email_token_sent_at IS NULL OR email_token_sent_at <= ?)'
        );
        $stmt->execute([
            $pendingEmail, hash('sha256', $token), $now + 3600, $now,
            $user['id'], $user['email'], $user['mot_de_passe'], $user['email_token_hash'], $now - 60,
        ]);
        return $stmt->rowCount() === 1 ? $token : null;
    }

    public function confirmEmail(string $token): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE user AS account
             SET email = COALESCE(pending_email, email), email_verified_at = CURRENT_TIMESTAMP,
                 pending_email = NULL, email_token_hash = NULL, email_token_expires_at = NULL,
                 email_token_sent_at = NULL
             WHERE email_token_hash = ? AND email_token_expires_at > ?
               AND (pending_email IS NULL OR NOT EXISTS (
                   SELECT 1 FROM user other WHERE other.email = account.pending_email AND other.id <> account.id
               ))'
        );
        $stmt->execute([hash('sha256', $token), time()]);
        return $stmt->rowCount() === 1;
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

    public function resetPassword(array $user): ?string
    {
        $token = bin2hex(random_bytes(32));
        $this->db->beginTransaction();
        try {
            $delete = $this->db->prepare(
                "DELETE FROM password_resets
                 WHERE email = (SELECT email FROM user WHERE id = ? AND email = ?)
                   AND expires_at <= datetime('now', '+59 minutes')"
            );
            $delete->execute([$user['id'], $user['email']]);
            $stmt = $this->db->prepare(
                "INSERT INTO password_resets (email, token_hash, expires_at)
                 SELECT email, ?, datetime('now', '+1 hour') FROM user
                 WHERE id = ? AND email = ?
                   AND NOT EXISTS (SELECT 1 FROM password_resets WHERE password_resets.email = user.email)"
            );
            $stmt->execute([hash('sha256', $token), $user['id'], $user['email']]);
            $this->db->commit();
            return $stmt->rowCount() === 1 ? $token : null;
        } catch (PDOException $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function updatePassword(string $token, string $newPassword): bool
    {
        $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);
        $tokenHash = hash('sha256', $token);
        $this->db->beginTransaction();
        try {
            $update = $this->db->prepare(
                "UPDATE user
                 SET mot_de_passe = ?, pending_email = NULL, email_token_hash = NULL,
                     email_token_expires_at = NULL, email_token_sent_at = NULL
                 WHERE email = (SELECT email FROM password_resets
                                WHERE token_hash = ? AND expires_at > datetime('now'))"
            );
            $update->execute([$passwordHash, $tokenHash]);
            $delete = $this->db->prepare('DELETE FROM password_resets WHERE token_hash = ?');
            $delete->execute([$tokenHash]);
            $this->db->commit();
            return $update->rowCount() === 1;
        } catch (PDOException $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}
