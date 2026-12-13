<?php

declare(strict_types=1);

namespace App\Controllers;

use App\model\AuthModel;
use App\model\ClientModel;
use App\model\CommandeModel;
use App\model\MedicamentModel;
use DomainException;
use Flight;

class CommandeController
{
    private const ITEMS_PER_PAGE = 13;
    private const MAX_LINES = 100;
    private const STATUS_LABELS = [
        'draft' => 'Brouillon',
        'validated' => 'Validée',
        'delivered' => 'Livrée',
        'cancelled' => 'Annulée',
    ];

    private CommandeModel $model;
    private int $userId;
    private bool $canWrite;
    private bool $canReadAll;
    private bool $supervisor;

    public function __construct()
    {
        $this->model = new CommandeModel();
        $this->userId = (int) ($_SESSION['user']['id'] ?? 0);
        $auth = new AuthModel();
        $this->canWrite = $this->userId > 0 && $auth->authorize($this->userId, 'gerer_commandes');
        $this->supervisor = $this->canWrite && $auth->authorize($this->userId, 'superviser_commandes');
        $this->canReadAll = $this->supervisor ||
            ($this->userId > 0 && $auth->authorize($this->userId, 'consulter_commandes'));
    }

    public function getAllCommandes(): void
    {
        if (!$this->authorizeRead()) {
            return;
        }

        $scope = $this->canReadAll ? null : $this->userId;
        $totalItems = $this->model->countCommandes($scope);
        $totalPages = max(1, (int) ceil($totalItems / self::ITEMS_PER_PAGE));
        $page = min(self::positiveInt($_GET['page'] ?? null) ?: 1, $totalPages);
        $offset = ($page - 1) * self::ITEMS_PER_PAGE;

        Flight::render('commande', [
            'commandes' => $this->model->listCommand(self::ITEMS_PER_PAGE, $offset, $scope),
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalItems' => $totalItems,
            'canWrite' => $this->canWrite,
            'statusLabels' => self::STATUS_LABELS,
        ]);
    }

    public function detail(string $id): void
    {
        if (!$this->authorizeRead() || ($order = $this->findOrder($id)) === null) {
            return;
        }

        $canEdit = $this->canEdit($order);
        $lines = $this->model->lines((int) $order['id']);
        $actions = $this->statusActions($order);
        if ($lines === []) {
            unset($actions['validated']);
        }

        Flight::render('commande_detail', [
            'commande' => $order,
            'lignes' => $lines,
            'canEdit' => $canEdit && $order['status'] === 'draft',
            'actions' => $actions,
            'statusLabel' => self::STATUS_LABELS[$order['status']],
            'token' => $this->token(),
        ]);
    }

    public function create(): void
    {
        if ($this->authorizeWrite()) {
            $this->renderForm(null, null, []);
        }
    }

    public function createPost(): void
    {
        if ($this->authorizeWrite() && $this->verifyToken()) {
            $this->save(null);
        }
    }

    public function edit(string $id): void
    {
        $order = $this->findDraftForEdit($id);
        if ($order !== null) {
            $this->renderForm($order, (int) $order['client_id'], $this->model->lines((int) $order['id']));
        }
    }

    public function update(string $id): void
    {
        $order = $this->findDraftForEdit($id);
        if ($order !== null && $this->verifyToken()) {
            $this->save($order);
        }
    }

    public function changeStatus(string $id): void
    {
        if (!$this->authorizeWrite() || ($order = $this->findOrder($id)) === null || !$this->verifyToken()) {
            return;
        }

        $next = $_POST['status'] ?? null;
        if (!is_string($next) || !isset($this->statusActions($order)[$next])) {
            Flight::halt(403, 'Ce changement de statut est interdit.');
            return;
        }

        $orderId = (int) $order['id'];
        $ownerId = $this->supervisor ? null : $this->userId;
        if (!$this->model->changeStatus($orderId, $order['status'], $next, $ownerId)) {
            Flight::halt(409, 'La commande a changé ou ne contient aucune ligne à valider.');
            return;
        }
        Flight::redirect('/commandes/' . $orderId);
    }

    private function save(?array $order): void
    {
        $id = $order === null ? null : (int) $order['id'];
        $clientId = self::positiveInt($_POST['client_id'] ?? null);
        $medicaments = $_POST['medicament_id'] ?? [];
        $quantites = $_POST['quantite'] ?? [];
        $formLines = [];

        try {
            if (!is_array($medicaments) || !array_is_list($medicaments) ||
                !is_array($quantites) || !array_is_list($quantites) ||
                count($medicaments) !== count($quantites) || count($medicaments) > self::MAX_LINES) {
                throw new DomainException('Le formulaire de commande contient des lignes invalides.');
            }

            $quantities = [];
            $invalidLines = false;
            foreach ($medicaments as $index => $medicament) {
                $quantite = $quantites[$index];
                if ($medicament === '' && $quantite === '') {
                    continue;
                }

                $medicamentId = self::positiveInt($medicament);
                $quantity = self::positiveInt($quantite);
                $formLines[] = ['medicament_id' => $medicamentId, 'quantite' => $quantity];
                if ($medicamentId === false || $quantity === false || isset($quantities[$medicamentId])) {
                    $invalidLines = true;
                    continue;
                }
                $quantities[$medicamentId] = $quantity;
            }
            if ($clientId === false || (new ClientModel())->getClientById($clientId) === null) {
                throw new DomainException('Sélectionnez un client valide.');
            }
            if ($invalidLines || $quantities === []) {
                throw new DomainException('Ajoutez au moins un médicament, avec une quantité entière positive et sans doublon.');
            }

            $savedId = $this->model->saveDraft($id, $clientId, $this->userId, $this->supervisor, $quantities);
        } catch (DomainException $e) {
            Flight::response()->status(422);
            $this->renderForm($order, $clientId ?: null, $formLines, $e->getMessage());
            return;
        }

        if ($savedId === null) {
            Flight::halt(409, 'La commande a changé. Rechargez sa fiche avant de réessayer.');
            return;
        }
        Flight::redirect('/commandes/' . $savedId);
    }

    private function renderForm(?array $order, ?int $clientId, array $lines, ?string $error = null): void
    {
        $clients = new ClientModel();
        $medicaments = new MedicamentModel();
        Flight::render('commande_form', [
            'commande' => $order,
            'clientId' => $clientId,
            'clients' => $clients->listClients($clients->countClients(), 0),
            'medicaments' => $medicaments->getAllMedicaments($medicaments->countMedicaments(), 0),
            'lignes' => $lines,
            'error' => $error,
            'token' => $this->token(),
            'maxLines' => self::MAX_LINES,
        ]);
    }

    private function findOrder(string $id): ?array
    {
        $orderId = self::positiveInt($id);
        $order = $orderId === false ? null : $this->model->find($orderId);
        if ($order === null) {
            Flight::notFound();
            return null;
        }
        if (!$this->canReadAll && (int) $order['user_id'] !== $this->userId) {
            Flight::halt(403, 'Vous ne pouvez pas consulter cette commande.');
            return null;
        }
        return $order;
    }

    private function findDraftForEdit(string $id): ?array
    {
        if (!$this->authorizeWrite() || ($order = $this->findOrder($id)) === null) {
            return null;
        }
        if (!$this->canEdit($order)) {
            Flight::halt(403, 'Vous ne pouvez pas modifier cette commande.');
            return null;
        }
        if ($order['status'] !== 'draft') {
            Flight::halt(409, 'Seuls les brouillons peuvent être modifiés.');
            return null;
        }
        return $order;
    }

    private function canEdit(array $order): bool
    {
        return $this->canWrite && ($this->supervisor || (int) $order['user_id'] === $this->userId);
    }

    private function statusActions(array $order): array
    {
        if (!$this->canEdit($order)) {
            return [];
        }

        return match ($order['status']) {
            'draft' => $this->supervisor
                ? ['validated' => 'Valider', 'cancelled' => 'Annuler la commande']
                : ['validated' => 'Valider'],
            'validated' => $this->supervisor
                ? ['delivered' => 'Marquer comme livrée', 'cancelled' => 'Annuler la commande']
                : [],
            default => [],
        };
    }

    private function authorizeRead(): bool
    {
        if ($this->userId === 0) {
            Flight::redirect('/login');
            return false;
        }
        if (!$this->canWrite && !$this->canReadAll) {
            Flight::halt(403, 'Vous ne pouvez pas consulter les commandes.');
            return false;
        }
        return true;
    }

    private function authorizeWrite(): bool
    {
        if (!$this->canWrite) {
            Flight::halt(403, 'Vous ne pouvez pas gérer les commandes.');
        }
        return $this->canWrite;
    }

    private function token(): string
    {
        return $_SESSION['commande_token'] ??= bin2hex(random_bytes(32));
    }

    private function verifyToken(): bool
    {
        $token = $_POST['csrf_token'] ?? null;
        if (!is_string($token) || !hash_equals($this->token(), $token)) {
            Flight::halt(403, 'Formulaire expiré. Rechargez la page avant de réessayer.');
            return false;
        }
        return true;
    }

    private static function positiveInt(mixed $value): int|false
    {
        return filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    }
}
