<?php
// ============================================================
// controllers/VenteController.php
// Reçoit les actions liées aux ventes et appelle le Model
// ============================================================
require_once __DIR__ . '/../models/VenteModel.php';

class VenteController {

    private VenteModel $model;

    public function __construct(PDO $pdo) {
        $this->model = new VenteModel($pdo);
    }

    public function list(array $params): array {
        $search = $params['search'] ?? '';
        return ['success' => true, 'data' => $this->model->getAll($search)];
    }

    public function get(array $params): array {
        $id = (int)($params['id'] ?? 0);
        $v  = $this->model->getById($id);
        if (!$v) return ['success' => false, 'message' => 'Vente introuvable.'];
        return ['success' => true, 'data' => $v];
    }

    public function add(array $body): array {
        if (empty($body['client_id'])) {
            return ['success' => false, 'message' => 'Client requis.'];
        }
        if (empty($body['lignes']) || !is_array($body['lignes'])) {
            return ['success' => false, 'message' => 'Ajoutez au moins un produit.'];
        }
        try {
            $result = $this->model->create($body, $body['lignes']);
            return ['success' => true, 'id' => $result['id'], 'ref' => $result['ref'], 'message' => 'Vente enregistrée avec succès !'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    public function updateStatut(array $body): array {
        if (empty($body['id']) || empty($body['statut'])) {
            return ['success' => false, 'message' => 'ID et statut requis.'];
        }
        $this->model->updateStatut((int)$body['id'], $body['statut']);
        return ['success' => true, 'message' => 'Statut mis à jour.'];
    }

    public function delete(array $body): array {
        $id = (int)($body['id'] ?? 0);
        $this->model->delete($id);
        return ['success' => true, 'message' => 'Vente supprimée.'];
    }

    public function dashboardStats(): array {
        return ['success' => true, 'data' => [
            'ca'          => $this->model->getCA(),
            'ca_attendu'  => $this->model->getCAAttendu(),
            'nb_ventes'   => $this->model->getNbTotal(),
        ]];
    }

    public function mensuelles(): array {
        return ['success' => true, 'data' => $this->model->getMensuelles()];
    }

    public function evolution(): array {
        return ['success' => true, 'data' => $this->model->getEvolutionAnnuelle()];
    }

    public function statuts(): array {
        return ['success' => true, 'data' => $this->model->getStatuts()];
    }

    public function caParMarque(): array {
        return ['success' => true, 'data' => $this->model->getCAParMarque()];
    }
}
