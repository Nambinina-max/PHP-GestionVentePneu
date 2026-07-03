<!-- ============================================================
     views/pages/ventes.php — Page Ventes & Factures
     ============================================================ -->
<section class="page" id="page-ventes">

    <div class="breadcrumb">
        <span>🏠</span><span class="sep">›</span>
        <span class="current">Ventes & Factures</span>
    </div>

    <div class="section-header">
        <div class="section-title-wrap">
            <div class="section-title">VENTES & FACTURES</div>
            <div class="section-sub">Historique complet des transactions</div>
        </div>
        <div class="flex-center">
            <div class="page-search">
                <span style="color:var(--text-muted)">🔍</span>
                <input type="text" placeholder="Réf., client…"
                       oninput="loadVentes(this.value)">
            </div>
            <button class="btn btn-gold" onclick="openModalVente()">+ Nouvelle Vente</button>
        </div>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Référence</th><th>Client</th><th>Date</th>
                        <th>Pneus</th><th>Remise</th><th>Montant</th>
                        <th>Paiement</th><th>Statut</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody id="ventes-tbody">
                    <tr class="loading-row">
                        <td colspan="9"><span class="spinner"></span> Chargement…</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</section>
