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
        $sql = 'SELECT id, nom, prix
                FROM medicament
                ORDER BY nom, id
                LIMIT :limit OFFSET :offset';
        $statement = $this->db->prepare($sql);
        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->bindValue(':offset', $offset, PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getMedicamentById(int $id): ?array
    {
        $sql = 'SELECT medicament.id, medicament.nom, medicament.description, medicament.prix,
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
}
