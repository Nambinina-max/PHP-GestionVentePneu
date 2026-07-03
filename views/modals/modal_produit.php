<!-- ============================================================
     views/modals/modal_produit.php — Modal Ajouter/Modifier Produit
     ============================================================ -->
<div class="modal-overlay" id="modal-produit">
    <div class="modal">
        <div class="modal-header">
            <div class="modal-title" id="modal-produit-title">NOUVEAU PRODUIT</div>
            <button class="modal-close" onclick="closeModal('modal-produit')">✕</button>
        </div>
        <div class="modal-body">
            <input type="hidden" id="fp-id">
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Référence *</label>
                    <input type="text" id="fp-ref" class="form-control" placeholder="PN-011">
                </div>
                <div class="form-group">
                    <label class="form-label">Marque *</label>
                    <input type="text" id="fp-marque" class="form-control" placeholder="Michelin…">
                </div>
                <div class="form-group">
                    <label class="form-label">Modèle *</label>
                    <input type="text" id="fp-modele" class="form-control" placeholder="Primacy 4…">
                </div>
                <div class="form-group">
                    <label class="form-label">Dimension</label>
                    <input type="text" id="fp-dimension" class="form-control" placeholder="205/55R16">
                </div>
                <div class="form-group">
                    <label class="form-label">Type</label>
                    <select id="fp-type_pneu" class="form-control">
                        <option>Été</option>
                        <option>Hiver</option>
                        <option>4 Saisons</option>
                        <option>Tout-terrain</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Prix Achat (Ar)</label>
                    <input type="number" id="fp-prix_achat" class="form-control" placeholder="0">
                </div>
                <div class="form-group">
                    <label class="form-label">Prix Vente (Ar)</label>
                    <input type="number" id="fp-prix_vente" class="form-control" placeholder="0">
                </div>
                <div class="form-group">
                    <label class="form-label">Stock Initial</label>
                    <input type="number" id="fp-stock" class="form-control" placeholder="0">
                </div>
                <div class="form-group">
                    <label class="form-label">Stock Minimum</label>
                    <input type="number" id="fp-stock_min" class="form-control" placeholder="5">
                </div>
                <div class="form-group" style="grid-column:span 2">
                    <label class="form-label">Fournisseur</label>
                    <input type="text" id="fp-fournisseur" class="form-control"
                           placeholder="Nom du fournisseur">
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-ghost" onclick="closeModal('modal-produit')">Annuler</button>
            <button class="btn btn-gold" onclick="saveProduit()">💾 Enregistrer</button>
        </div>
    </div>
</div>
