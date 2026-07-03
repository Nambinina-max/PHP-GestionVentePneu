<!-- ============================================================
     views/modals/modal_facture.php — Modal Aperçu Facture
     ============================================================ -->
<div class="modal-overlay" id="modal-facture">
    <div class="modal" style="max-width:600px">
        <div class="modal-header">
            <div class="modal-title">DÉTAIL FACTURE</div>
            <button class="modal-close" onclick="closeModal('modal-facture')">✕</button>
        </div>
        <!-- Contenu injecté dynamiquement par JS (voirVente) -->
        <div class="modal-body" id="facture-content"></div>
        <div class="modal-footer">
            <button class="btn btn-ghost" onclick="closeModal('modal-facture')">Fermer</button>
            <button class="btn btn-gold" onclick="window.print()">🖨️ Imprimer</button>
        </div>
    </div>
</div>
