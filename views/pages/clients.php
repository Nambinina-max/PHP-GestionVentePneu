<!-- ============================================================
     views/pages/clients.php — Page Gestion des Clients
     ============================================================ -->
<section class="page" id="page-clients">

    <div class="breadcrumb">
        <span>🏠</span><span class="sep">›</span>
        <span class="current">Clients</span>
    </div>

    <div class="section-header">
        <div class="section-title-wrap">
            <div class="section-title">DES CLIENTS</div>
            <div class="section-sub">Base de données clientèle</div>
        </div>
        <div class="flex-center">
            <div class="page-search">
                <span style="color:var(--text-muted)">🔍</span>
                <input type="text" placeholder="Nom, téléphone…"
                       oninput="loadClients(this.value)">
            </div>
            <button class="btn btn-gold" onclick="openModalClient()">+ Nouveau Client</button>
        </div>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nom</th><th>Téléphone</th><th>Email</th>
                        <th>Adresse</th><th>Type</th>
                        <th>Commandes</th><th>CA Total</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody id="clients-tbody">
                    <tr class="loading-row">
                        <td colspan="8"><span class="spinner"></span> Chargement…</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</section>
