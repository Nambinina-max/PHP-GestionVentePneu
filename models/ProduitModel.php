<?php
// ============================================================
// models/ProduitModel.php — Requêtes SQL : table produits
// ============================================================

class ProduitModel {

    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function getAll(string $search = ''): array {
        $s = '%' . $search . '%';
        $st = $this->pdo->prepare(
            "SELECT * FROM produits
             WHERE ref LIKE ? OR marque LIKE ? OR modele LIKE ? OR dimension LIKE ?
             ORDER BY ref"
        );
        $st->execute([$s, $s, $s, $s]);
        return $st->fetchAll();
    }

    public function getById(int $id): array|false {
        $st = $this->pdo->prepare("SELECT * FROM produits WHERE id = ?");
        $st->execute([$id]);
        return $st->fetch();
    }

    public function create(array $d): int {
        $st = $this->pdo->prepare(
            "INSERT INTO produits
             (ref, marque, modele, dimension, type_pneu, prix_achat, prix_vente, stock, stock_min, fournisseur)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $st->execute([
            trim($d['ref']),   trim($d['marque']),  trim($d['modele']),
            trim($d['dimension']), $d['type_pneu'],
            (float)$d['prix_achat'], (float)$d['prix_vente'],
            (int)$d['stock'],  (int)$d['stock_min'],
            trim($d['fournisseur'] ?? '')
        ]);
        return (int)$this->pdo->lastInsertId();
    }

    public function update(array $d): void {
        $st = $this->pdo->prepare(
            "UPDATE produits
             SET ref=?, marque=?, modele=?, dimension=?, type_pneu=?,
                 prix_achat=?, prix_vente=?, stock=?, stock_min=?, fournisseur=?
             WHERE id=?"
        );
        $st->execute([
            trim($d['ref']),   trim($d['marque']),  trim($d['modele']),
            trim($d['dimension']), $d['type_pneu'],
            (float)$d['prix_achat'], (float)$d['prix_vente'],
            (int)$d['stock'],  (int)$d['stock_min'],
            trim($d['fournisseur'] ?? ''), (int)$d['id']
        ]);
    }

    public function delete(int $id): void {
        $this->pdo->prepare("DELETE FROM produits WHERE id = ?")->execute([$id]);
    }

    public function isUsedInVentes(int $id): bool {
        $st = $this->pdo->prepare("SELECT COUNT(*) FROM vente_lignes WHERE produit_id = ?");
        $st->execute([$id]);
        return $st->fetchColumn() > 0;
    }

    public function getAlertes(): array {
        return $this->pdo->query(
            "SELECT id, ref, marque, modele, dimension, stock, stock_min
             FROM produits WHERE stock <= stock_min ORDER BY stock ASC"
        )->fetchAll();
    }

    public function getStockParType(): array {
        return $this->pdo->query(
            "SELECT type_pneu, SUM(stock) AS total FROM produits GROUP BY type_pneu"
        )->fetchAll();
    }

    public function getStockParMarque(): array {
        return $this->pdo->query(
            "SELECT marque, SUM(stock) AS total FROM produits GROUP BY marque ORDER BY total DESC"
        )->fetchAll();
    }

    public function getTopVendus(int $limit = 6): array {
        return $this->pdo->query(
            "SELECT p.id, p.ref, p.marque, p.modele, p.dimension,
                    COALESCE(SUM(vl.quantite), 0)              AS nb_vendus,
                    COALESCE(SUM(vl.quantite * vl.prix_unitaire), 0) AS ca
             FROM produits p
             LEFT JOIN vente_lignes vl ON vl.produit_id = p.id
             GROUP BY p.id ORDER BY nb_vendus DESC LIMIT $limit"
        )->fetchAll();
    }

    public function deduireStock(int $produitId, int $qte): void {
        $this->pdo->prepare(
            "UPDATE produits SET stock = GREATEST(0, stock - ?) WHERE id = ?"
        )->execute([$qte, $produitId]);
    }

    public function ajouterStock(int $produitId, int $qte): void {
        $this->pdo->prepare(
            "UPDATE produits SET stock = stock + ? WHERE id = ?"
        )->execute([$qte, $produitId]);
    }
}
