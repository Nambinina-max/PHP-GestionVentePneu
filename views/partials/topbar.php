<!-- ============================================================
     views/partials/topbar.php — Barre supérieure
     ============================================================ -->
<header class="topbar">
    <div class="topbar-title" id="topbar-title">TABLEAU DE BORD</div>

    <div class="topbar-search">
        <span style="color:var(--text-muted);font-size:14px">🔍</span>
        <input type="text" placeholder="Rechercher..." id="global-search">
    </div>

    <div class="topbar-actions">
        <button class="btn-topbar" title="Actualiser" onclick="reloadCurrentPage()">↻</button>
        <button class="btn btn-gold btn-sm"
                onclick="navigate('ventes'); setTimeout(openModalVente, 150)">
            + Nouvelle Vente
        </button>
    </div>
</header>
