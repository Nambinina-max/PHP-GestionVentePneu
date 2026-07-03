<?php
// ============================================================
// models/VenteModel.php — Requêtes SQL : tables ventes + vente_lignes
// ============================================================

class VenteModel {

    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function getAll(string $search = ''): array {
        $s  = '%' . $search . '%';
        $st = $this->pdo->prepare(
            "SELECT v.*, c.nom AS client_nom,
                    COUNT(vl.id)       AS nb_lignes,
                    SUM(vl.quantite)   AS nb_pneus,
                    SUM(vl.quantite * vl.prix_unitaire * (1 - v.remise/100)) AS montant_total
             FROM ventes v
             JOIN clients c      ON c.id = v.client_id
             JOIN vente_lignes vl ON vl.vente_id = v.id
             WHERE v.ref_facture LIKE ? OR c.nom LIKE ?
             GROUP BY v.id
             ORDER BY v.date_vente DESC, v.id DESC"
        );
        $st->execute([$s, $s]);
        return $st->fetchAll();
    }

    public function getById(int $id): array|false {
        $st = $this->pdo->prepare(
            "SELECT v.*, c.nom AS client_nom, c.tel AS client_tel, c.adresse AS client_adresse
             FROM ventes v
             JOIN clients c ON c.id = v.client_id
             WHERE v.id = ?"
        );
        $st->execute([$id]);
        $vente = $st->fetch();
        if (!$vente) return false;

        $st2 = $this->pdo->prepare(
            "SELECT vl.*, p.marque, p.modele, p.dimension
             FROM vente_lignes vl
             JOIN produits p ON p.id = vl.produit_id
             WHERE vl.vente_id = ?"
        );
        $st2->execute([$id]);
        $vente['lignes'] = $st2->fetchAll();
        return $vente;
    }

    public function create(array $d, array $lignes): array {
        $annee = date('Y');
        $last  = $this->pdo->query(
            "SELECT COUNT(*) FROM ventes WHERE YEAR(date_vente) = $annee"
        )->fetchColumn();
        $ref = 'FAC-' . $annee . '-' . str_pad($last + 1, 3, '0', STR_PAD_LEFT);

        $this->pdo->beginTransaction();
        try {
            $st = $this->pdo->prepare(
                "INSERT INTO ventes (ref_facture, client_id, date_vente, remise, paiement, statut)
                 VALUES (?, ?, ?, ?, ?, ?)"
            );
            $st->execute([
                $ref, (int)$d['client_id'], $d['date_vente'],
                (float)($d['remise'] ?? 0), $d['paiement'], $d['statut']
            ]);
            $venteId = (int)$this->pdo->lastInsertId();

            $stL = $this->pdo->prepare(
                "INSERT INTO vente_lignes (vente_id, produit_id, quantite, prix_unitaire)
                 VALUES (?, ?, ?, ?)"
            );
            $stS = $this->pdo->prepare(
                "UPDATE produits SET stock = GREATEST(0, stock - ?) WHERE id = ?"
            );

            foreach ($lignes as $l) {
                $stL->execute([$venteId, (int)$l['produit_id'], (int)$l['quantite'], (float)$l['prix_unitaire']]);
                $stS->execute([(int)$l['quantite'], (int)$l['produit_id']]);
            }

            $this->pdo->commit();
            return ['id' => $venteId, 'ref' => $ref];

        } catch (Exception $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function updateStatut(int $id, string $statut): void {
        $this->pdo->prepare("UPDATE ventes SET statut = ? WHERE id = ?")->execute([$statut, $id]);
    }

    public function delete(int $id): void {
        $this->pdo->prepare("DELETE FROM ventes WHERE id = ?")->execute([$id]);
    }

    // --- Stats Dashboard ---
    public function getCA(): float {
        return (float)$this->pdo->query(
            "SELECT COALESCE(SUM(vl.quantite * vl.prix_unitaire * (1 - v.remise/100)), 0)
             FROM ventes v JOIN vente_lignes vl ON vl.vente_id = v.id
             WHERE v.statut = 'Payée'"
        )->fetchColumn();
    }

    public function getCAAttendu(): float {
        return (float)$this->pdo->query(
            "SELECT COALESCE(SUM(vl.quantite * vl.prix_unitaire * (1 - v.remise/100)), 0)
             FROM ventes v JOIN vente_lignes vl ON vl.vente_id = v.id
             WHERE v.statut = 'En attente'"
        )->fetchColumn();
    }

    public function getNbTotal(): int {
        return (int)$this->pdo->query("SELECT COUNT(*) FROM ventes")->fetchColumn();
    }

    public function getMensuelles(): array {
        $rows = $this->pdo->query(
            "SELECT MONTH(v.date_vente) AS mois,
                    COALESCE(SUM(vl.quantite * vl.prix_unitaire * (1 - v.remise/100)), 0) AS total
             FROM ventes v JOIN vente_lignes vl ON vl.vente_id = v.id
             WHERE v.statut = 'Payée' AND YEAR(v.date_vente) = YEAR(CURDATE())
             GROUP BY MONTH(v.date_vente) ORDER BY mois"
        )->fetchAll();
        $data = array_fill(1, 12, 0);
        foreach ($rows as $r) $data[(int)$r['mois']] = (float)$r['total'];
        return array_values($data);
    }

    public function getEvolutionAnnuelle(): array {
        $rows = $this->pdo->query(
            "SELECT YEAR(v.date_vente) AS annee, MONTH(v.date_vente) AS mois,
                    SUM(vl.quantite * vl.prix_unitaire * (1 - v.remise/100)) AS total
             FROM ventes v JOIN vente_lignes vl ON vl.vente_id = v.id
             WHERE v.statut = 'Payée'
               AND YEAR(v.date_vente) IN (YEAR(CURDATE())-1, YEAR(CURDATE()))
             GROUP BY annee, mois ORDER BY annee, mois"
        )->fetchAll();
        $an = (int)date('Y');
        $d  = [$an - 1 => array_fill(1, 12, 0), $an => array_fill(1, 12, 0)];
        foreach ($rows as $r) $d[(int)$r['annee']][(int)$r['mois']] = (float)$r['total'];
        return [
            'annee_precedente' => array_values($d[$an - 1]),
            'annee_courante'   => array_values($d[$an]),
            'an_prec'          => $an - 1,
            'an_cour'          => $an,
        ];
    }

    public function getStatuts(): array {
        return $this->pdo->query(
            "SELECT statut, COUNT(*) AS nb FROM ventes GROUP BY statut"
        )->fetchAll();
    }

    public function getCAParMarque(): array {
        return $this->pdo->query(
            "SELECT p.marque,
                    SUM(vl.quantite * vl.prix_unitaire * (1 - v.remise/100)) AS ca
             FROM vente_lignes vl
             JOIN produits p ON p.id = vl.produit_id
             JOIN ventes v   ON v.id = vl.vente_id
             WHERE v.statut = 'Payée'
             GROUP BY p.marque ORDER BY ca DESC"
        )->fetchAll();
    }
}
