<?php
// ============================================================
// api.php — Routeur central de l'API
// URL : http://localhost/gvp/api.php?action=xxx
// Dispatche chaque action vers le bon Controller
// ============================================================

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/controllers/DashboardController.php';
require_once __DIR__ . '/controllers/ProduitController.php';
require_once __DIR__ . '/controllers/ClientController.php';
require_once __DIR__ . '/controllers/VenteController.php';

// Réponse toujours en JSON
header('Content-Type: application/json; charset=utf-8');

// Lire action et body
$action = $_GET['action'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];
$body   = [];
if ($method === 'POST') {
    $raw  = file_get_contents('php://input');
    $body = $raw ? (json_decode($raw, true) ?? []) : [];
    $body = array_merge($_POST, $body);
}

// Instancier les controllers
$pdo       = getPDO();
$dashboard = new DashboardController($pdo);
$produits  = new ProduitController($pdo);
$clients   = new ClientController($pdo);
$ventes    = new VenteController($pdo);

// ---- Routeur ----
try {
    $result = match($action) {

        // Dashboard
        'dashboard_stats'    => $dashboard->stats(),
        'ventes_mensuelles'  => $ventes->mensuelles(),
        'stock_par_type'     => $produits->stockParType(),
        'stock_par_marque'   => $produits->stockParMarque(),
        'alertes_stock'      => $produits->alertes(),
        'ca_par_marque'      => $ventes->caParMarque(),
        'evolution_annuelle' => $ventes->evolution(),
        'statuts_ventes'     => $ventes->statuts(),
        'top_clients'        => $clients->topClients(),
        'top_produits'       => $produits->topVendus(),

        // Produits CRUD
        'list_produits'      => $produits->list($_GET),
        'get_produit'        => $produits->get($_GET),
        'add_produit'        => $produits->add($body),
        'update_produit'     => $produits->update($body),
        'delete_produit'     => $produits->delete($body),
        'reappro'            => $produits->reappro($body),

        // Clients CRUD
        'list_clients'       => $clients->list($_GET),
        'get_client'         => $clients->get($_GET),
        'add_client'         => $clients->add($body),
        'update_client'      => $clients->update($body),
        'delete_client'      => $clients->delete($body),

        // Ventes CRUD
        'list_ventes'        => $ventes->list($_GET),
        'get_vente'          => $ventes->get($_GET),
        'add_vente'          => $ventes->add($body),
        'update_statut'      => $ventes->updateStatut($body),
        'delete_vente'       => $ventes->delete($body),

        default => ['success' => false, 'message' => "Action inconnue : $action"]
    };
} catch (Exception $e) {
    $result = ['success' => false, 'message' => $e->getMessage()];
}

echo json_encode($result);
