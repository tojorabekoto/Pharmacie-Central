<?php

declare(strict_types=1);

namespace App\Controllers;

use Flight;
use App\model\MedicamentModel;
use App\model\AuthModel;

class MedicamentController
{
    private const ITEMS_PER_PAGE = 13;

    private MedicamentModel $model;
    private AuthModel $authModel;

    public function __construct()
    {
        $this->model = new MedicamentModel();
        $this->authModel = new AuthModel();
    }

    public function getAllMedicaments(): void
    {
        $pageValue = $_GET['page'] ?? '1';
        $requestedPage = is_string($pageValue) || is_int($pageValue)
            ? filter_var($pageValue, FILTER_VALIDATE_INT)
            : false;
        $page = $requestedPage !== false && $requestedPage > 0 ? $requestedPage : 1;
        $totalItems = $this->model->countMedicaments();
        $totalPages = max(1, (int) ceil($totalItems / self::ITEMS_PER_PAGE));
        $page = min($page, $totalPages);
        $offset = ($page - 1) * self::ITEMS_PER_PAGE;

        $medicaments = $this->model->getAllMedicaments(self::ITEMS_PER_PAGE, $offset);
        
        Flight::render('medicament', [
            'medicaments' => $medicaments,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalItems' => $totalItems,
        ]);
    }

    public function getMedicamentDetails(string $id): void
    {
        $medicamentId = filter_var($id, FILTER_VALIDATE_INT);
        if ($medicamentId === false || $medicamentId < 1) {
            Flight::notFound();
            return;
        }

        $medicament = $this->model->getMedicamentById($medicamentId);

        if ($medicament === null) {
        Flight::response()->status(404);

        Flight::render('erreur', [
            'titre' => 'Médicament introuvable',
            'message' => 'Aucun médicament ne correspond à cet identifiant.',
            'returnUrl' => '/medicaments',
        ]);

        return;
        }

        Flight::render('medicament_detail', [
            'medicament' => $medicament,
            'lots' => $this->model->getLotsForMedicament($medicamentId),
        ]);
    }

    public function create(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (
            !isset($_SESSION['user']['id']) ||
            !$this->authModel->authorize(
                (int) $_SESSION['user']['id'],
                'acces_admin'
            )
        ) {
            Flight::render('access_denied');
            return;
        }

        Flight::render('medicament_create', [
            'categories' => $this->model->getCategories(),
            'fournisseurs' => $this->model->getFournisseurs(),
        ]);
    }

    public function createPost(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (
            !isset($_SESSION['user']['id']) ||
            !$this->authModel->authorize(
                (int) $_SESSION['user']['id'],
                'acces_admin'
            )
        ) {
            Flight::render('access_denied');
            return;
        }

        $nom = trim($_POST['nom'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $prix = $_POST['prix'] ?? '';
        $fournisseurId = filter_var(
            $_POST['fournisseur_id'] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );
        $categorieId = filter_var(
            $_POST['categorie_id'] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        $prixValide = is_string($prix) &&
            $prix !== '' &&
            is_numeric($prix) &&
            is_finite((float) $prix) &&
            (float) $prix >= 0;

        if (
            $nom === '' ||
            strlen($nom) > 50 ||
            !$prixValide ||
            $fournisseurId === false ||
            $categorieId === false ||
            !$this->model->fournisseurExists($fournisseurId) ||
            !$this->model->categorieExists($categorieId)
        ) {
            Flight::render('medicament_create', [
                'error' => 'Veuillez vérifier les informations saisies.',
                'categories' => $this->model->getCategories(),
                'fournisseurs' => $this->model->getFournisseurs(),
            ]);
            return;
        }

        try {
            $this->model->createMedicament(
                $nom,
                $description !== '' ? $description : null,
                (float) $prix,
                $fournisseurId,
                $categorieId
            );

            Flight::redirect('/medicaments');

        } catch (\PDOException $e) {
            Flight::render('medicament_create', [
                'error' => 'Erreur lors de la création du médicament.',
                'categories' => $this->model->getCategories(),
                'fournisseurs' => $this->model->getFournisseurs(),
            ]);
        }
    }

    public function edit(string $id): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (
            !isset($_SESSION['user']['id']) ||
            !$this->authModel->authorize(
                (int) $_SESSION['user']['id'],
                'acces_admin'
            )
        ) {
            Flight::render('access_denied');
            return;
        }

        $medicamentId = filter_var(
            $id,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        $medicament = $medicamentId === false
            ? null
            : $this->model->getMedicamentById($medicamentId);

        if ($medicament === null) {
            Flight::response()->status(404);
            Flight::render('erreur', [
                'titre' => 'Médicament introuvable',
                'message' => 'Impossible de modifier ce médicament.',
                'returnUrl' => '/medicaments',
                'basePath' => rtrim(Flight::request()->base, '/') . '/',
            ]);
            return;
        }

        Flight::render('medicament_edit', [
            'medicament' => $medicament,
            'categories' => $this->model->getCategories(),
            'fournisseurs' => $this->model->getFournisseurs(),
        ]);
    }

    public function update(string $id): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    if (
        !isset($_SESSION['user']['id']) ||
        !$this->authModel->authorize(
            (int) $_SESSION['user']['id'],
            'acces_admin'
        )
    ) {
        Flight::render('access_denied');
        return;
    }

    $medicamentId = filter_var(
        $id,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    $medicament = $medicamentId === false
        ? null
        : $this->model->getMedicamentById($medicamentId);

    if ($medicament === null) {
        Flight::notFound();
        return;
    }

    $nom = trim($_POST['nom'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $prix = $_POST['prix'] ?? '';

    $fournisseurId = filter_var(
        $_POST['fournisseur_id'] ?? null,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    $categorieId = filter_var(
        $_POST['categorie_id'] ?? null,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    $prixValide = is_string($prix) &&
        $prix !== '' &&
        is_numeric($prix) &&
        is_finite((float) $prix) &&
        (float) $prix >= 0;

    if (
        $nom === '' ||
        strlen($nom) > 50 ||
        !$prixValide ||
        $fournisseurId === false ||
        $categorieId === false ||
        !$this->model->fournisseurExists($fournisseurId) ||
        !$this->model->categorieExists($categorieId)
    ) {
        Flight::render('medicament_edit', [
            'medicament' => array_merge($medicament, $_POST),
            'categories' => $this->model->getCategories(),
            'fournisseurs' => $this->model->getFournisseurs(),
            'error' => 'Veuillez vérifier les informations saisies.',
        ]);
        return;
    }

    try {
        $this->model->updateMedicament(
            $medicamentId,
            $nom,
            $description !== '' ? $description : null,
            (float) $prix,
            $fournisseurId,
            $categorieId
        );

        Flight::redirect('/medicaments/' . $medicamentId);

    } catch (\PDOException $e) {
        Flight::render('medicament_edit', [
            'medicament' => array_merge($medicament, $_POST),
            'categories' => $this->model->getCategories(),
            'fournisseurs' => $this->model->getFournisseurs(),
            'error' => 'Erreur lors de la modification du médicament.',
        ]);
    }
}

    public function delete(string $id): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    if (
        !isset($_SESSION['user']['id']) ||
        !$this->authModel->authorize(
            (int) $_SESSION['user']['id'],
            'acces_admin'
        )
    ) {
        Flight::render('access_denied');
        return;
    }

    $medicamentId = filter_var(
        $id,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    if (
        $medicamentId === false ||
        $this->model->getMedicamentById($medicamentId) === null
    ) {
        Flight::notFound();
        return;
    }

    try {
        $this->model->deleteMedicament($medicamentId);
        Flight::redirect('/medicaments');

    } catch (\PDOException $e) {
        if ($e->getCode() === '23000') {
            Flight::halt(409, 'Ce médicament est lié à une commande et ne peut pas être supprimé.');
            return;
        }
        Flight::halt(500, 'Erreur lors de la suppression du médicament.');
    }
}


}
