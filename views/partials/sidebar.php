<!-- ============================================================
     views/partials/sidebar.php — Barre de navigation latérale
     Inclus par : index.php
     ============================================================ -->
<aside class="sidebar" id="sidebar">

    <div class="sidebar-header">
        <div class="logo-wrap">
            <div class="logo-icon">🛞</div>
            <div class="logo-text">
                <h1>GVP</h1>
                <div class="version">Gestion Vente Pneu</div>
            </div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section-label">Principal</div>
        <div class="nav-item active" data-page="dashboard">
            <span class="nav-icon">📊</span> Tableau de Bord
        </div>

        <div class="nav-section-label">Gestion</div>
        <div class="nav-item" data-page="produits">
            <span class="nav-icon">🛞</span> Produits ( Pneu )
        </div>
        <div class="nav-item" data-page="clients">
            <span class="nav-icon">👥</span> Clients
        </div>
        <div class="nav-item" data-page="ventes">
            <span class="nav-icon">🧾</span> Ventes & Factures
        </div>
        <div class="nav-item" data-page="stock">
            <span class="nav-icon">📦</span> Stock
            <span class="badge-pill" id="stock-badge" style="display:none">0</span>
        </div>

        <div class="nav-section-label">Analyse</div>
        <div class="nav-item" data-page="rapports">
            <span class="nav-icon">📈</span> Rapports
        </div>
    </nav>

    <div class="sidebar-footer">
        <div class="user-av">AD</div>
        <div class="user-meta">
            <div class="name">Administrateur</div>
            <div class="role">Gestionnaire Principal</div>
        </div>
    </div>

</aside>
