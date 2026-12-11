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
        $sql = 'SELECT medicament.id,
                    medicament.nom,
                    medicament.prix,
                    categorie.nom AS categorie
                FROM medicament
                LEFT JOIN categorie
                ON categorie.id = medicament.categorie_id
                ORDER BY medicament.id DESC
                LIMIT :limit OFFSET :offset';
        $statement = $this->db->prepare($sql);
        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->bindValue(':offset', $offset, PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getMedicamentById(int $id): ?array
    {
        $sql = $sql = 'SELECT medicament.id,
               medicament.nom,
               medicament.description,
               medicament.prix,
               medicament.fournisseur_id,
               medicament.categorie_id,
               categorie.nom AS categorie_nom,
               categorie.description AS categorie_description,
               fournisseur.nom AS fournisseur_nom,
               fournisseur.email AS fournisseur_email,
               fournisseur.telephone AS fournisseur_telephone,
               (SELECT COALESCE(SUM(lot.quantite), 0)
                FROM lot
                WHERE lot.medicament_id = medicament.id) AS stock
        FROM medicament
        LEFT JOIN categorie ON categorie.id = medicament.categorie_id
        LEFT JOIN fournisseur ON fournisseur.id = medicament.fournisseur_id
        WHERE medicament.id = :id';

        $statement = $this->db->prepare($sql);
        $statement->bindValue(':id', $id, PDO::PARAM_INT);
        $statement->execute();
        $medicament = $statement->fetch(PDO::FETCH_ASSOC);

        return $medicament === false ? null : $medicament;
    }

    public function getLotsForMedicament(int $id): array
    {
        $sql = 'SELECT number_lot, date_fabrication, date_expiration, quantite
                FROM lot
                WHERE medicament_id = :id
                ORDER BY date_expiration, id';
        $statement = $this->db->prepare($sql);
        $statement->bindValue(':id', $id, PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCategories(): array
    {
        return $this->db
            ->query('SELECT id, nom FROM categorie ORDER BY nom')
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getFournisseurs(): array
    {
        return $this->db
            ->query('SELECT id, nom FROM fournisseur ORDER BY nom')
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createMedicament(
        string $nom,
        ?string $description,
        float $prix,
        int $fournisseurId,
        int $categorieId
    ): bool {
        $sql = 'INSERT INTO medicament
                (nom, description, prix, fournisseur_id, categorie_id)
                VALUES (:nom, :description, :prix, :fournisseur_id, :categorie_id)';

        $statement = $this->db->prepare($sql);

        return $statement->execute([
            ':nom' => $nom,
            ':description' => $description,
            ':prix' => $prix,
            ':fournisseur_id' => $fournisseurId,
            ':categorie_id' => $categorieId,
        ]);
    }

    public function updateMedicament(
        int $id,
        string $nom,
        ?string $description,
        float $prix,
        int $fournisseurId,
        int $categorieId
    ): bool {
        $sql = 'UPDATE medicament
                SET nom = :nom,
                    description = :description,
                    prix = :prix,
                    fournisseur_id = :fournisseur_id,
                    categorie_id = :categorie_id
                WHERE id = :id';

        $statement = $this->db->prepare($sql);

        return $statement->execute([
            ':id' => $id,
            ':nom' => $nom,
            ':description' => $description,
            ':prix' => $prix,
            ':fournisseur_id' => $fournisseurId,
            ':categorie_id' => $categorieId,
        ]);
    }

    public function deleteMedicament(int $id): bool
    {
        $statement = $this->db->prepare(
            'DELETE FROM medicament WHERE id = :id'
        );

        return $statement->execute([':id' => $id]);
    }

    public function fournisseurExists(int $id): bool
    {
        $statement = $this->db->prepare(
            'SELECT COUNT(*) FROM fournisseur WHERE id = :id'
        );
        $statement->execute([':id' => $id]);

        return (int) $statement->fetchColumn() > 0;
    }

    public function categorieExists(int $id): bool
    {
        $statement = $this->db->prepare(
            'SELECT COUNT(*) FROM categorie WHERE id = :id'
        );
        $statement->execute([':id' => $id]);

        return (int) $statement->fetchColumn() > 0;
    }
}
