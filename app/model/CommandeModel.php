<?php

declare(strict_types=1);

namespace App\model;

use App\config\Database;
use DomainException;
use PDO;
use Throwable;

class CommandeModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function countCommandes(?int $userId): int
    {
        $statement = $this->db->prepare('SELECT COUNT(*) FROM "Order"
            WHERE :user_id IS NULL OR user_id = :user_id');
        $statement->execute([':user_id' => $userId]);
        return (int) $statement->fetchColumn();
    }

    public function listCommand(int $limit, int $offset, ?int $userId): array
    {
        $statement = $this->db->prepare('SELECT commande.id, client.nom AS client_nom, client.prenom AS client_prenom,
                   commande.date_commande, commande.total, commande.status,
                   (SELECT GROUP_CONCAT(medicament.nom || \' × \' || ligne.quantite, \', \')
                    FROM OrderLine AS ligne
                    JOIN medicament ON medicament.id = ligne.medicament_id
                    WHERE ligne.commande_id = commande.id) AS lignes
            FROM "Order" AS commande
            JOIN client ON client.id = commande.client_id
            WHERE :user_id IS NULL OR commande.user_id = :user_id
            ORDER BY commande.date_commande DESC, commande.id DESC
            LIMIT :limit OFFSET :offset');
        $statement->bindValue(':user_id', $userId, $userId === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->bindValue(':offset', $offset, PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }

    public function find(int $id): ?array
    {
        $statement = $this->db->prepare('SELECT commande.*, client.nom AS client_nom, client.prenom AS client_prenom
            FROM "Order" AS commande JOIN client ON client.id = commande.client_id
            WHERE commande.id = ?');
        $statement->execute([$id]);
        return $statement->fetch() ?: null;
    }

    public function lines(int $id): array
    {
        $statement = $this->db->prepare('SELECT ligne.medicament_id, medicament.nom, ligne.unit_price, ligne.quantite,
                   ligne.unit_price * ligne.quantite AS sous_total
            FROM OrderLine AS ligne JOIN medicament ON medicament.id = ligne.medicament_id
            WHERE ligne.commande_id = ? ORDER BY medicament.nom, medicament.id');
        $statement->execute([$id]);
        return $statement->fetchAll();
    }

    public function saveDraft(?int $id, int $clientId, int $userId, bool $supervisor, array $quantities): ?int
    {
        $this->db->beginTransaction();
        try {
            if ($id === null) {
                $insert = $this->db->prepare('INSERT INTO "Order" (client_id, user_id) VALUES (?, ?)');
                $insert->execute([$clientId, $userId]);
                $id = (int) $this->db->lastInsertId();
            } else {
                $update = $this->db->prepare('UPDATE "Order" SET client_id = :client_id
                    WHERE id = :id AND status = \'draft\' AND (user_id = :user_id OR :supervisor = 1)');
                $update->bindValue(':client_id', $clientId, PDO::PARAM_INT);
                $update->bindValue(':id', $id, PDO::PARAM_INT);
                $update->bindValue(':user_id', $userId, PDO::PARAM_INT);
                $update->bindValue(':supervisor', (int) $supervisor, PDO::PARAM_INT);
                $update->execute();
                if ($update->rowCount() !== 1) {
                    $this->db->rollBack();
                    return null;
                }
            }

            $this->saveLines($id, $quantities);
            $this->db->commit();
            return $id;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    private function saveLines(int $id, array $quantities): void
    {
        $upsert = $this->db->prepare('INSERT INTO OrderLine (commande_id, medicament_id, unit_price, quantite)
            SELECT :commande_id, id, prix, :quantite FROM medicament WHERE id = :medicament_id
            ON CONFLICT (commande_id, medicament_id) DO UPDATE SET quantite = excluded.quantite');
        foreach ($quantities as $medicamentId => $quantity) {
            $upsert->execute([
                ':commande_id' => $id,
                ':medicament_id' => $medicamentId,
                ':quantite' => $quantity,
            ]);
            if ($upsert->rowCount() !== 1) {
                throw new DomainException('Un médicament sélectionné est introuvable.');
            }
        }

        $slots = implode(', ', array_fill(0, count($quantities), '?'));
        $delete = $this->db->prepare("DELETE FROM OrderLine WHERE commande_id = ? AND medicament_id NOT IN ($slots)");
        $delete->execute([$id, ...array_keys($quantities)]);
    }

    public function changeStatus(int $id, string $current, string $next, ?int $ownerId): bool
    {
        $statement = $this->db->prepare('UPDATE "Order" SET status = :next
            WHERE id = :id AND status = :current AND (:owner IS NULL OR user_id = :owner)
              AND (:next <> \'validated\' OR EXISTS (SELECT 1 FROM OrderLine WHERE commande_id = :id))');
        $statement->execute([':id' => $id, ':current' => $current, ':next' => $next, ':owner' => $ownerId]);
        return $statement->rowCount() === 1;
    }
}
