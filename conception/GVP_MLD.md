
======  MODELE LOGIQUE DES DONNES ======

CLIENTS(#id_client, nom, tel, email, adresse, type_client, created_at)

PRODUITS(#id_produit, ref, marque, modele, dimension,
type_pneu, prix_achat, prix_vente, stock,
stock_min, fournisseur, created_at)

VENTES(#id_vente, ref_facture, date_vente,
remise, paiement, statut, created_at,
client_id@CLIENTS)

VENTE_LIGNES(#id_ligne, quantite,
prix_unitaire,
vente_id@VENTES,
produit_id@PRODUITS)