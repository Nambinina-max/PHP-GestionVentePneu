<!-- ============================================================
     views/modals/modal_vente.php — Modal Nouvelle Vente
     ============================================================ -->
<div class="modal-overlay" id="modal-vente">
    <div class="modal" style="max-width:680px">
        <div class="modal-header">
            <div class="modal-title">NOUVELLE VENTE</div>
            <button class="modal-close" onclick="closeModal('modal-vente')">✕</button>
        </div>
        <div class="modal-body">

            <!-- Infos générales -->
            <div class="form-grid mb-18">
                <div class="form-group">
                    <label class="form-label">Client *</label>
                    <select id="fv-client" class="form-control">
                        <option value="">— Sélectionner —</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Date</label>
                    <input type="date" id="fv-date" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label">Remise (%)</label>
                    <input type="number" id="fv-remise" class="form-control"
                           value="0" min="0" max="100" oninput="renderLignes()">
                </div>
                <div class="form-group">
                    <label class="form-label">Mode de Paiement</label>
                    <select id="fv-paiement" class="form-control">
                        <option>Espèces</option>
                        <option>Virement</option>
                        <option>Chèque</option>
                        <option>Mobile Money</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Statut</label>
                    <select id="fv-statut" class="form-control">
                        <option>Payée</option>
                        <option>En attente</option>
                        <option>Impayée</option>
                    </select>
                </div>
            </div>

            <!-- Ajout produit -->
            <div style="background:var(--steel);border:1px solid var(--border);
                        border-radius:10px;padding:14px;margin-bottom:14px">
                <div class="form-label" style="margin-bottom:10px">➕ Ajouter un Produit</div>
                <div style="display:flex;gap:10px;align-items:flex-end;flex-wrap:wrap">
                    <div class="form-group" style="flex:1;min-width:200px">
                        <label class="form-label">Produit</label>
                        <select id="fv-produit" class="form-control">
                            <option value="">— Choisir —</option>
                        </select>
                    </div>
                    <div class="form-group" style="width:80px">
                        <label class="form-label">Qté</label>
                        <input type="number" id="fv-qte" class="form-control" value="4" min="1">
                    </div>
                    <button class="btn btn-gold" onclick="addLigneVente()">Ajouter</button>
                </div>
            </div>

            <!-- Tableau des lignes -->
            <div class="card mb-18">
                <div class="table-wrap">
                    <table class="lignes-table">
                        <thead>
                            <tr>
                                <th>Produit</th><th>Dim.</th><th>Qté</th>
                                <th>Prix U.</th><th>Total</th><th></th>
                            </tr>
                        </thead>
                        <tbody id="vente-lignes-tbody">
                            <tr>
                                <td colspan="6"
                                    style="text-align:center;color:var(--text-muted);
                                           padding:16px;font-size:13px">
                                    Aucun produit ajouté
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div style="display:flex;justify-content:flex-end;padding:12px 16px;
                            border-top:1px solid var(--border)">
                    <div style="font-family:var(--font-display);font-size:22px;
                                letter-spacing:.06em;color:var(--gold)">
                        TOTAL :
                        <span id="vente-total" class="mono"
                              style="color:var(--gold-bright)">0 Ar</span>
                    </div>
                </div>
            </div>

        </div>
        <div class="modal-footer">
            <button class="btn btn-ghost" onclick="closeModal('modal-vente')">Annuler</button>
            <button class="btn btn-gold" onclick="saveVente()">💾 Enregistrer la Vente</button>
        </div>
    </div>
</div>
