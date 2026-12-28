-- Base de données du suivi de colis
CREATE DATABASE IF NOT EXISTS suivi_colis CHARACTER SET utf8mb4;
USE suivi_colis;

-- Administrateurs (mot de passe haché avec password_hash en PHP)
CREATE TABLE administrateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL
);

-- Colis
CREATE TABLE colis (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero_suivi VARCHAR(20) NOT NULL UNIQUE,
    expediteur VARCHAR(100) NOT NULL,
    destinataire VARCHAR(100) NOT NULL,
    telephone VARCHAR(30) NOT NULL,
    pays_depart VARCHAR(60) NOT NULL,
    pays_destination VARCHAR(60) NOT NULL,
    description VARCHAR(255),
    cree_le DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Historique des statuts (le plus récent est le statut actuel)
CREATE TABLE historique (
    id INT AUTO_INCREMENT PRIMARY KEY,
    colis_id INT NOT NULL,
    statut ENUM('recu','entrepot','en_route','douane','arrive','livre') NOT NULL,
    commentaire VARCHAR(255),
    date_statut DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (colis_id) REFERENCES colis(id) ON DELETE CASCADE
);