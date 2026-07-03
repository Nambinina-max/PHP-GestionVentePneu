<!-- ============================================================
     views/pages/produits.php — Page Gestion des Produits
     ============================================================ -->
<section class="page" id="page-produits">

    <div class="breadcrumb">
        <span>🏠</span><span class="sep">›</span>
        <span class="current">Produits</span>
    </div>

    <div class="section-header">
        <div class="section-title-wrap">
            <div class="section-title">CATALOGUE PNEUS</div>
            <div class="section-sub">Gérer les produits et les prix</div>
        </div>
        <div class="flex-center">
            <div class="page-search">
                <span style="color:var(--text-muted)">🔍</span>
                <input type="text" placeholder="Marque, modèle, réf…"
                       oninput="loadProduits(this.value)">
            </div>
            <button class="btn btn-gold" onclick="openModalProduit()">+ Ajouter</button>
        </div>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Réf.</th><th>Marque</th><th>Modèle</th>
                        <th>Dimension</th><th>Type</th>
                        <th>Prix Achat</th><th>Prix Vente</th>
                        <th>Stock</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody id="produits-tbody">
                    <tr class="loading-row">
                        <td colspan="9"><span class="spinner"></span> Chargement…</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</section>
