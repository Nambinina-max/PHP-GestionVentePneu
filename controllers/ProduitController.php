<?php
// ============================================================
// controllers/ProduitController.php
// Reçoit les actions liées aux produits et appelle le Model
// ============================================================
require_once __DIR__ . '/../models/ProduitModel.php';

class ProduitController {

    private ProduitModel $model;

    public function __construct(PDO $pdo) {
        $this->model = new ProduitModel($pdo);
    }

    public function list(array $params): array {
        $search = $params['search'] ?? '';
        $data   = $this->model->getAll($search);
        return ['success' => true, 'data' => $data];
    }

    public function get(array $params): array {
        $id = (int)($params['id'] ?? 0);
        $p  = $this->model->getById($id);
        if (!$p) return ['success' => false, 'message' => 'Produit introuvable.'];
        return ['success' => true, 'data' => $p];
    }

    public function add(array $body): array {
        if (empty($body['ref']) || empty($body['marque']) || empty($body['modele'])) {
            return ['success' => false, 'message' => 'Référence, marque et modèle sont requis.'];
        }
        $id = $this->model->create($body);
        return ['success' => true, 'id' => $id, 'message' => 'Produit ajouté avec succès.'];
    }

    public function update(array $body): array {
        if (empty($body['id'])) return ['success' => false, 'message' => 'ID manquant.'];
        $this->model->update($body);
        return ['success' => true, 'message' => 'Produit modifié avec succès.'];
    }

    public function delete(array $body): array {
        $id = (int)($body['id'] ?? 0);
        if ($this->model->isUsedInVentes($id)) {
            return ['success' => false, 'message' => 'Impossible : ce produit est lié à des ventes.'];
        }
        $this->model->delete($id);
        return ['success' => true, 'message' => 'Produit supprimé.'];
    }

    public function alertes(): array {
        return ['success' => true, 'data' => $this->model->getAlertes()];
    }

    public function stockParType(): array {
        return ['success' => true, 'data' => $this->model->getStockParType()];
    }

    public function stockParMarque(): array {
        return ['success' => true, 'data' => $this->model->getStockParMarque()];
    }

    public function topVendus(): array {
        return ['success' => true, 'data' => $this->model->getTopVendus()];
    }

    public function reappro(array $body): array {
        $id  = (int)($body['id'] ?? 0);
        $qte = (int)($body['quantite'] ?? 0);
        if ($qte < 1) return ['success' => false, 'message' => 'Quantité invalide.'];
        $this->model->ajouterStock($id, $qte);
        return ['success' => true, 'message' => "$qte unité(s) ajoutée(s) au stock."];
    }
}
