-- ============================================================
-- GESTION DE VENTE DE PNEU - Base de Données MySQL
-- Fichier : sql/gvp_database.sql
-- Importez ce fichier dans phpMyAdmin (XAMPP)
-- ============================================================

CREATE DATABASE IF NOT EXISTS gvp_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gvp_db;

-- ============================================================
-- TABLE : produits
-- ============================================================
CREATE TABLE IF NOT EXISTS produits (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    ref         VARCHAR(20)  NOT NULL UNIQUE,
    marque      VARCHAR(60)  NOT NULL,
    modele      VARCHAR(100) NOT NULL,
    dimension   VARCHAR(30)  NOT NULL,
    type_pneu   ENUM('Été','Hiver','4 Saisons','Tout-terrain') NOT NULL DEFAULT 'Été',
    prix_achat  DECIMAL(10,2) NOT NULL DEFAULT 0,
    prix_vente  DECIMAL(10,2) NOT NULL DEFAULT 0,
    stock       INT NOT NULL DEFAULT 0,
    stock_min   INT NOT NULL DEFAULT 5,
    fournisseur VARCHAR(100),
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- TABLE : clients
-- ============================================================
CREATE TABLE IF NOT EXISTS clients (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nom         VARCHAR(120) NOT NULL,
    tel         VARCHAR(25),
    email       VARCHAR(120),
    adresse     VARCHAR(200),
    type_client ENUM('Particulier','Professionnel') NOT NULL DEFAULT 'Particulier',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- TABLE : ventes (en-tête de facture)
-- ============================================================
CREATE TABLE IF NOT EXISTS ventes (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    ref_facture VARCHAR(25) NOT NULL UNIQUE,
    client_id   INT NOT NULL,
    date_vente  DATE NOT NULL,
    remise      DECIMAL(5,2) NOT NULL DEFAULT 0,
    paiement    ENUM('Espèces','Virement','Chèque','Mobile Money') NOT NULL DEFAULT 'Espèces',
    statut      ENUM('Payée','En attente','Impayée') NOT NULL DEFAULT 'Payée',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ============================================================
-- TABLE : vente_lignes (lignes de facture)
-- ============================================================
CREATE TABLE IF NOT EXISTS vente_lignes (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    vente_id    INT NOT NULL,
    produit_id  INT NOT NULL,
    quantite    INT NOT NULL DEFAULT 1,
    prix_unitaire DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (vente_id)   REFERENCES ventes(id)   ON DELETE CASCADE,
    FOREIGN KEY (produit_id) REFERENCES produits(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ============================================================
-- DONNÉES EXEMPLES : Produits
-- ============================================================
INSERT INTO produits (ref, marque, modele, dimension, type_pneu, prix_achat, prix_vente, stock, stock_min, fournisseur) VALUES
('PN-001','Michelin',   'Primacy 4',         '205/55R16', 'Été',        85000, 145000, 24, 5, 'AutoParts SARL'),
('PN-002','Michelin',   'Alpin 6',           '205/55R16', 'Hiver',      95000, 165000, 12, 4, 'AutoParts SARL'),
('PN-003','Bridgestone','Turanza T005',       '225/45R17', 'Été',        90000, 155000, 18, 5, 'PneuPro Madagascar'),
('PN-004','Continental','EcoContact 6',       '195/65R15', 'Été',        78000, 135000,  3, 5, 'PneuPro Madagascar'),
('PN-005','Goodyear',   'EfficientGrip',      '215/60R16', 'Été',        82000, 140000,  0, 4, 'TyreTech SAS'),
('PN-006','Pirelli',    'Cinturato P7',       '225/50R17', 'Été',        98000, 170000,  9, 3, 'TyreTech SAS'),
('PN-007','Dunlop',     'Sport BluResponse',  '195/55R16', 'Été',        72000, 120000, 15, 5, 'AutoParts SARL'),
('PN-008','Hankook',    'Kinergy Eco 2',      '175/65R14', 'Été',        55000,  95000, 30, 6, 'PneuPro Madagascar'),
('PN-009','Bridgestone','Blizzak LM005',      '225/45R17', 'Hiver',     100000, 175000,  7, 3, 'PneuPro Madagascar'),
('PN-010','Continental','AllSeasonContact',   '205/60R16', '4 Saisons',  88000, 155000, 11, 4, 'TyreTech SAS');

-- ============================================================
-- DONNÉES EXEMPLES : Clients
-- ============================================================
INSERT INTO clients (nom, tel, email, adresse, type_client) VALUES
('Rakoto Jean',      '034 12 345 67', 'rakoto@email.mg',    'Antananarivo',  'Particulier'),
('Garage Miray',     '033 98 765 43', 'miray@garage.mg',    'Antsirabe',     'Professionnel'),
('Rabe Sylvain',     '034 56 789 01', 'rabe@yahoo.com',     'Fianarantsoa',  'Particulier'),
('Auto Service M.',  '032 11 223 34', 'asm@auto.mg',        'Mahajanga',     'Professionnel'),
('Rasoa Marie',      '033 44 556 67', 'rasoa@gmail.com',    'Antananarivo',  'Particulier'),
('Transport Izaho',  '034 77 889 90', 'izaho@transport.mg', 'Toamasina',     'Professionnel');

-- ============================================================
-- DONNÉES EXEMPLES : Ventes
-- ============================================================
INSERT INTO ventes (ref_facture, client_id, date_vente, remise, paiement, statut) VALUES
('FAC-2024-001', 1, '2024-11-05',  0, 'Espèces',  'Payée'),
('FAC-2024-002', 2, '2024-11-12',  5, 'Virement', 'Payée'),
('FAC-2024-003', 3, '2024-11-18',  0, 'Chèque',   'En attente'),
('FAC-2024-004', 4, '2024-12-02',  8, 'Virement', 'Payée'),
('FAC-2024-005', 5, '2024-12-10',  0, 'Espèces',  'Payée'),
('FAC-2025-001', 2, '2025-01-08',  5, 'Virement', 'Payée'),
('FAC-2025-002', 6, '2025-01-20', 10, 'Virement', 'Payée'),
('FAC-2025-003', 1, '2025-02-05',  0, 'Chèque',   'Impayée'),
('FAC-2025-004', 3, '2025-02-14',  0, 'Espèces',  'Payée'),
('FAC-2025-005', 4, '2025-03-01',  7, 'Virement', 'Payée'),
('FAC-2025-006', 5, '2025-03-15',  0, 'Espèces',  'En attente'),
('FAC-2025-007', 6, '2025-04-02',  5, 'Virement', 'Payée'),
('FAC-2025-008', 2, '2025-04-20',  0, 'Espèces',  'Payée'),
('FAC-2025-009', 1, '2025-05-05',  0, 'Espèces',  'Payée'),
('FAC-2025-010', 3, '2025-05-18',  0, 'Chèque',   'En attente');

-- Lignes de ventes
INSERT INTO vente_lignes (vente_id, produit_id, quantite, prix_unitaire) VALUES
(1,  1, 4, 145000),
(2,  3, 4, 155000), (2, 6, 2, 170000),
(3,  8, 4,  95000),
(4,  1, 8, 140000), (4, 7, 4, 120000),
(5,  3, 4, 155000),
(6,  2, 4, 165000), (6, 9, 4, 175000),
(7, 10, 8, 150000),
(8,  5, 4, 140000),
(9,  7, 2, 120000),
(10, 6, 4, 170000), (10, 8, 8,  92000),
(11, 3, 4, 155000),
(12, 1, 4, 145000), (12,10, 4, 155000),
(13, 4, 4, 135000),
(14, 2, 4, 165000),
(15, 9, 2, 175000);
