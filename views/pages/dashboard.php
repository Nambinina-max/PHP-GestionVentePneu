<!-- ============================================================
     views/pages/dashboard.php — Page Tableau de Bord
     ============================================================ -->
<section class="page active" id="page-dashboard">

    <div class="breadcrumb">
        <span>🏠</span><span class="sep">›</span>
        <span class="current">Dashboard</span>
    </div>

    <!-- Stat Cards -->
    <div class="stat-grid">
        <div class="stat-card c-gold">
            <div class="stat-icon-wrap gold">💰</div>
            <div class="stat-body">
                <div class="stat-label">Chiffre d'Affaires</div>
                <div class="stat-value" id="stat-ca">…</div>
                <div class="stat-sub up">↑ Ventes payées</div>
            </div>
        </div>
        <div class="stat-card c-blue">
            <div class="stat-icon-wrap blue">🧾</div>
            <div class="stat-body">
                <div class="stat-label">Total Ventes</div>
                <div class="stat-value" id="stat-ventes">…</div>
                <div class="stat-sub">Toutes transactions</div>
            </div>
        </div>
        <div class="stat-card c-green">
            <div class="stat-icon-wrap green">👥</div>
            <div class="stat-body">
                <div class="stat-label">Clients</div>
                <div class="stat-value" id="stat-clients">…</div>
                <div class="stat-sub up">↑ Base clientèle</div>
            </div>
        </div>
        <div class="stat-card c-red">
            <div class="stat-icon-wrap red">⚠️</div>
            <div class="stat-body">
                <div class="stat-label">Alertes Stock</div>
                <div class="stat-value" id="stat-alertes">…</div>
                <div class="stat-sub down" id="stat-alertes-sub">À réapprovisionner</div>
            </div>
        </div>
    </div>

    <!-- Graphiques -->
    <div class="grid-6040 mb-24">
        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    📊 CA Mensuel
                    <span style="font-family:var(--font-body);font-size:12px;
                                 color:var(--text-muted);font-weight:400"
                          id="chart-year-label"></span>
                </div>
                <span class="badge badge-gold">Ar</span>
            </div>
            <div class="card-body chart-container">
                <canvas id="chartMensuel" height="200"></canvas>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <div class="card-title">🛞 Stock par Type</div>
            </div>
            <div class="card-body chart-container">
                <canvas id="chartTypes" height="200"></canvas>
            </div>
        </div>
    </div>

    <!-- Ventes récentes + Alertes -->
    <div class="grid-6040">
        <div class="card">
            <div class="card-header">
                <div class="card-title">🧾 Ventes Récentes</div>
                <button class="btn btn-ghost btn-sm" onclick="navigate('ventes')">Voir tout →</button>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Référence</th><th>Client</th><th>Date</th>
                            <th>Montant</th><th>Statut</th><th></th>
                        </tr>
                    </thead>
                    <tbody id="recent-ventes-tbody">
                        <tr class="loading-row">
                            <td colspan="6"><span class="spinner"></span> Chargement…</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <div class="card-title">⚠️ Alertes Stock</div>
                <button class="btn btn-ghost btn-sm" onclick="navigate('stock')">Gérer →</button>
            </div>
            <div class="card-body" id="stock-alerts">
                <div style="text-align:center;color:var(--text-muted);padding:20px">
                    <span class="spinner"></span>
                </div>
            </div>
        </div>
    </div>

</section>
