<?php
// ============================================================
// index.php — Point d'entrée principal
// Rôle    : Assembler toutes les vues (partials + pages + modals)
// XAMPP   : http://localhost/gvp/
// ============================================================
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GVP — Gestion de Vente de Pneu</title>

    <!-- Feuille de styles -->
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- Chart.js pour les graphiques -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
</head>
<body>

<div class="app-container">

    <!-- ── Sidebar (navigation latérale) ── -->
    <?php include __DIR__ . '/views/partials/sidebar.php'; ?>

    <div class="main-content">

        <!-- ── Topbar ── -->
        <?php include __DIR__ . '/views/partials/topbar.php'; ?>

        <!-- ── Pages ── -->
        <main class="page-content">
            <?php include __DIR__ . '/views/pages/dashboard.php'; ?>
            <?php include __DIR__ . '/views/pages/produits.php';  ?>
            <?php include __DIR__ . '/views/pages/clients.php';   ?>
            <?php include __DIR__ . '/views/pages/ventes.php';    ?>
            <?php include __DIR__ . '/views/pages/stock.php';     ?>
            <?php include __DIR__ . '/views/pages/rapports.php';  ?>
        </main>

    </div>
</div>

<!-- ── Modals ── -->
<?php include __DIR__ . '/views/modals/modal_produit.php'; ?>
<?php include __DIR__ . '/views/modals/modal_client.php';  ?>
<?php include __DIR__ . '/views/modals/modal_vente.php';   ?>
<?php include __DIR__ . '/views/modals/modal_facture.php'; ?>

<!-- ── Conteneur notifications toast ── -->
<div class="toast-container" id="toast-container"></div>

<!-- ── JavaScript principal ── -->
<script src="assets/js/app.js"></script>

<!-- ── Init globale ── -->
<script>
    // Fermer un modal en cliquant sur l'overlay
    document.querySelectorAll('.modal-overlay').forEach(overlay => {
        overlay.addEventListener('click', function(e) {
            if (e.target === this) this.classList.remove('open');
        });
    });

    // Recharger la page active (bouton ↻ topbar)
    function reloadCurrentPage() {
        const active = document.querySelector('.nav-item.active');
        if (active) navigate(active.dataset.page);
    }
</script>

</body>
</html>
