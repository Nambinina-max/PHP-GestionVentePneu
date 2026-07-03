<!-- ============================================================
     views/pages/rapports.php — Page Rapports & Statistiques
     ============================================================ -->
<section class="page" id="page-rapports">

    <div class="breadcrumb">
        <span>🏠</span><span class="sep">›</span>
        <span class="current">Rapports</span>
    </div>

    <div class="section-header">
        <div class="section-title-wrap">
            <div class="section-title">RAPPORTS & STATS</div>
            <div class="section-sub">Analyse des performances commerciales</div>
        </div>
    </div>

    <!-- Graphiques ligne 1 -->
    <div class="grid-3 mb-18">
        <div class="card">
            <div class="card-header">
                <div class="card-title">🏆 CA par Marque</div>
            </div>
            <div class="card-body chart-container">
                <canvas id="chartMarques" height="220"></canvas>
            </div>
        </div>
        <div class="card" style="grid-column:span 2">
            <div class="card-header">
                <div class="card-title">📈 Évolution Annuelle</div>
                <span class="badge badge-muted" id="evo-label">2024 vs 2025</span>
            </div>
            <div class="card-body chart-container">
                <canvas id="chartEvolution" height="150"></canvas>
            </div>
        </div>
    </div>

    <!-- Top clients + Top produits + Statuts -->
    <div class="grid-3 mb-18">
        <div class="card" style="grid-column:span 2">
            <div class="grid-2">
                <!-- Top Clients -->
                <div class="card" style="border:none;box-shadow:none">
                    <div class="card-header">
                        <div class="card-title">🥇 Top Clients</div>
                    </div>
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr><th>#</th><th>Client</th><th>Type</th><th>Cmds</th><th>CA</th></tr>
                            </thead>
                            <tbody id="top-clients-tbody">
                                <tr class="loading-row">
                                    <td colspan="5"><span class="spinner"></span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- Top Produits -->
                <div class="card" style="border:none;box-shadow:none">
                    <div class="card-header">
                        <div class="card-title">🛞 Top Produits</div>
                    </div>
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr><th>#</th><th>Réf.</th><th>Produit</th><th>Vendus</th><th>CA</th></tr>
                            </thead>
                            <tbody id="top-produits-tbody">
                                <tr class="loading-row">
                                    <td colspan="5"><span class="spinner"></span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statuts -->
        <div class="card">
            <div class="card-header">
                <div class="card-title">📋 Statuts des Ventes</div>
            </div>
            <div class="card-body chart-container">
                <canvas id="chartStatuts" height="240"></canvas>
            </div>
        </div>
    </div>

</section>
