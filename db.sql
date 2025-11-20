-- Database schema for M&A Suites Hotel
-- Run: mysql -u root -p < db.sql
CREATE DATABASE IF NOT EXISTS ma_suites_hotel DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ma_suites_hotel;

-- Table: chambres
CREATE TABLE IF NOT EXISTS chambres (
  id INT AUTO_INCREMENT PRIMARY KEY,
  numero VARCHAR(10) NOT NULL UNIQUE,
  type ENUM('Standard','Luxe') NOT NULL,
  prix INT NOT NULL DEFAULT 15000,
  statut VARCHAR(32) NOT NULL DEFAULT 'libre',
  description TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: reservations
CREATE TABLE IF NOT EXISTS reservations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  telephone VARCHAR(50) NOT NULL,
  numero_chambre VARCHAR(10) NOT NULL,
  date_arrivee DATETIME NOT NULL,
  date_depart DATETIME NOT NULL,
  nuit INT DEFAULT 1,
  prix_total INT DEFAULT 0,
  statut VARCHAR(50) DEFAULT 'en_attente',
  payment_status VARCHAR(50) DEFAULT 'non_paye',
  -- Optional payment tracking
  transaction_id VARCHAR(255) DEFAULT NULL,
  payment_method VARCHAR(100) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table: contacts
CREATE TABLE IF NOT EXISTS contacts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  sujet VARCHAR(255),
  message TEXT,
  date_envoi DATETIME DEFAULT CURRENT_TIMESTAMP,
  statut VARCHAR(50) DEFAULT 'nouveau'
);

-- Insert default rooms (5 Standard CH-01 to CH-05, 10 Luxe CH-201 to CH-210)
INSERT INTO chambres (numero, type, prix, statut, description)
SELECT t.numero, t.type, t.prix, 'libre', CONCAT(t.type, ' - Chambre ', t.numero)
FROM (
  SELECT 'CH-01' AS numero, 'Standard' AS type, 15000 AS prix UNION ALL
  SELECT 'CH-02','Standard',15000 UNION ALL
  SELECT 'CH-03','Standard',15000 UNION ALL
  SELECT 'CH-04','Standard',15000 UNION ALL
  SELECT 'CH-05','Standard',15000 UNION ALL
  SELECT 'CH-201','Luxe',25000 UNION ALL
  SELECT 'CH-202','Luxe',25000 UNION ALL
  SELECT 'CH-203','Luxe',25000 UNION ALL
  SELECT 'CH-204','Luxe',25000 UNION ALL
  SELECT 'CH-205','Luxe',25000 UNION ALL
  SELECT 'CH-206','Luxe',25000 UNION ALL
  SELECT 'CH-207','Luxe',25000 UNION ALL
  SELECT 'CH-208','Luxe',25000 UNION ALL
  SELECT 'CH-209','Luxe',25000 UNION ALL
  SELECT 'CH-210','Luxe',25000
) AS t
ON DUPLICATE KEY UPDATE numero=VALUES(numero);
