<?php
// ============================================================
// controllers/DashboardController.php
// Agrège les stats de tous les models pour le dashboard
// ============================================================
require_once __DIR__ . '/../models/ProduitModel.php';
require_once __DIR__ . '/../models/ClientModel.php';
require_once __DIR__ . '/../models/VenteModel.php';

class DashboardController {

    private ProduitModel $produits;
    private ClientModel  $clients;
    private VenteModel   $ventes;

    public function __construct(PDO $pdo) {
        $this->produits = new ProduitModel($pdo);
        $this->clients  = new ClientModel($pdo);
        $this->ventes   = new VenteModel($pdo);
    }

    public function stats(): array {
        return ['success' => true, 'data' => [
            'ca'          => $this->ventes->getCA(),
            'ca_attendu'  => $this->ventes->getCAAttendu(),
            'nb_ventes'   => $this->ventes->getNbTotal(),
            'nb_clients'  => count($this->clients->getAll()),
            'nb_produits' => count($this->produits->getAll()),
            'alertes'     => count($this->produits->getAlertes()),
        ]];
    }
}
