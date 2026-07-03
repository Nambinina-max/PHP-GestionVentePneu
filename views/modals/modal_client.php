<!-- ============================================================
     views/modals/modal_client.php — Modal Ajouter/Modifier Client
     ============================================================ -->
<div class="modal-overlay" id="modal-client">
    <div class="modal">
        <div class="modal-header">
            <div class="modal-title" id="modal-client-title">NOUVEAU CLIENT</div>
            <button class="modal-close" onclick="closeModal('modal-client')">✕</button>
        </div>
        <div class="modal-body">
            <input type="hidden" id="fc-id">
            <div class="form-grid">
                <div class="form-group" style="grid-column:span 2">
                    <label class="form-label">Nom complet *</label>
                    <input type="text" id="fc-nom" class="form-control" placeholder="Nom du client">
                </div>
                <div class="form-group">
                    <label class="form-label">Téléphone *</label>
                    <input type="text" id="fc-tel" class="form-control" placeholder="034 XX XXX XX">
                </div>
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" id="fc-email" class="form-control"
                           placeholder="email@exemple.mg">
                </div>
                <div class="form-group">
                    <label class="form-label">Adresse / Ville</label>
                    <input type="text" id="fc-adresse" class="form-control"
                           placeholder="Antananarivo">
                </div>
                <div class="form-group">
                    <label class="form-label">Type Client</label>
                    <select id="fc-type_client" class="form-control">
                        <option>Particulier</option>
                        <option>Professionnel</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-ghost" onclick="closeModal('modal-client')">Annuler</button>
            <button class="btn btn-gold" onclick="saveClient()">💾 Enregistrer</button>
        </div>
    </div>
</div>
