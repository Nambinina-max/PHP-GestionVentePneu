<!-- ============================================================
     views/pages/stock.php — Page Gestion du Stock
     ============================================================ -->
<section class="page" id="page-stock">

    <div class="breadcrumb">
        <span>🏠</span><span class="sep">›</span>
        <span class="current">Stock</span>
    </div>

    <div class="section-header">
        <div class="section-title-wrap">
            <div class="section-title">GESTION DU STOCK</div>
            <div class="section-sub">Inventaire et réapprovisionnements</div>
        </div>
        <div class="flex-center">
            <span class="badge badge-success">🟢 OK</span>
            <span class="badge badge-warning">🟡 Faible</span>
            <span class="badge badge-danger">🔴 Rupture</span>
        </div>
    </div>

    <!-- Graphique stock par marque -->
    <div class="card mb-18">
        <div class="card-header">
            <div class="card-title">📊 Stock par Marque</div>
        </div>
        <div class="card-body chart-container">
            <canvas id="chartStock" height="90"></canvas>
        </div>
    </div>

    <!-- Tableau stock -->
    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Réf.</th><th>Produit</th><th>Dimension</th>
                        <th>Type</th><th>Niveau Stock</th>
                        <th>Fournisseur</th><th>Action</th>
                    </tr>
                </thead>
                <tbody id="stock-tbody">
                    <tr class="loading-row">
                        <td colspan="7"><span class="spinner"></span> Chargement…</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</section>
