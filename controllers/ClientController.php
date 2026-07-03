<?php
// ============================================================
// controllers/ClientController.php
// Reçoit les actions liées aux clients et appelle le Model
// ============================================================
require_once __DIR__ . '/../models/ClientModel.php';

class ClientController {

    private ClientModel $model;

    public function __construct(PDO $pdo) {
        $this->model = new ClientModel($pdo);
    }

    public function list(array $params): array {
        $search = $params['search'] ?? '';
        return ['success' => true, 'data' => $this->model->getAll($search)];
    }

    public function get(array $params): array {
        $id = (int)($params['id'] ?? 0);
        $c  = $this->model->getById($id);
        if (!$c) return ['success' => false, 'message' => 'Client introuvable.'];
        return ['success' => true, 'data' => $c];
    }

    public function add(array $body): array {
        if (empty($body['nom']) || empty($body['tel'])) {
            return ['success' => false, 'message' => 'Nom et téléphone sont requis.'];
        }
        $id = $this->model->create($body);
        return ['success' => true, 'id' => $id, 'message' => 'Client ajouté avec succès.'];
    }

    public function update(array $body): array {
        if (empty($body['id'])) return ['success' => false, 'message' => 'ID manquant.'];
        if (empty($body['nom']) || empty($body['tel'])) {
            return ['success' => false, 'message' => 'Nom et téléphone sont requis.'];
        }
        $this->model->update($body);
        return ['success' => true, 'message' => 'Client modifié avec succès.'];
    }

    public function delete(array $body): array {
        $id = (int)($body['id'] ?? 0);
        if ($this->model->hasVentes($id)) {
            return ['success' => false, 'message' => 'Impossible : ce client a des ventes associées.'];
        }
        $this->model->delete($id);
        return ['success' => true, 'message' => 'Client supprimé.'];
    }

    public function topClients(): array {
        return ['success' => true, 'data' => $this->model->getTopClients()];
    }
}
