<?php
// ============================================================
// models/ClientModel.php — Requêtes SQL : table clients
// ============================================================

class ClientModel {

    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function getAll(string $search = ''): array {
        $s  = '%' . $search . '%';
        $st = $this->pdo->prepare(
            "SELECT c.*,
                    COUNT(DISTINCT v.id) AS nb_commandes,
                    COALESCE(SUM(vl.quantite * vl.prix_unitaire * (1 - v.remise/100)), 0) AS ca_total
             FROM clients c
             LEFT JOIN ventes v  ON v.client_id = c.id AND v.statut = 'Payée'
             LEFT JOIN vente_lignes vl ON vl.vente_id = v.id
             WHERE c.nom LIKE ? OR c.tel LIKE ? OR c.email LIKE ? OR c.adresse LIKE ?
             GROUP BY c.id ORDER BY c.nom"
        );
        $st->execute([$s, $s, $s, $s]);
        return $st->fetchAll();
    }

    public function getById(int $id): array|false {
        $st = $this->pdo->prepare("SELECT * FROM clients WHERE id = ?");
        $st->execute([$id]);
        return $st->fetch();
    }

    public function create(array $d): int {
        $st = $this->pdo->prepare(
            "INSERT INTO clients (nom, tel, email, adresse, type_client) VALUES (?, ?, ?, ?, ?)"
        );
        $st->execute([
            trim($d['nom']),    trim($d['tel']),
            trim($d['email'] ?? ''), trim($d['adresse'] ?? ''),
            $d['type_client']
        ]);
        return (int)$this->pdo->lastInsertId();
    }

    public function update(array $d): void {
        $st = $this->pdo->prepare(
            "UPDATE clients SET nom=?, tel=?, email=?, adresse=?, type_client=? WHERE id=?"
        );
        $st->execute([
            trim($d['nom']),    trim($d['tel']),
            trim($d['email'] ?? ''), trim($d['adresse'] ?? ''),
            $d['type_client'],  (int)$d['id']
        ]);
    }

    public function delete(int $id): void {
        $this->pdo->prepare("DELETE FROM clients WHERE id = ?")->execute([$id]);
    }

    public function hasVentes(int $id): bool {
        $st = $this->pdo->prepare("SELECT COUNT(*) FROM ventes WHERE client_id = ?");
        $st->execute([$id]);
        return $st->fetchColumn() > 0;
    }

    public function getTopClients(int $limit = 6): array {
        return $this->pdo->query(
            "SELECT c.id, c.nom, c.type_client,
                    COUNT(DISTINCT v.id) AS nb_commandes,
                    COALESCE(SUM(vl.quantite * vl.prix_unitaire * (1 - v.remise/100)), 0) AS ca
             FROM clients c
             LEFT JOIN ventes v  ON v.client_id = c.id AND v.statut = 'Payée'
             LEFT JOIN vente_lignes vl ON vl.vente_id = v.id
             GROUP BY c.id ORDER BY ca DESC LIMIT $limit"
        )->fetchAll();
    }
}
