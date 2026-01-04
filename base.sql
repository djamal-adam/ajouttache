-- creation de la base de donnees gestion_taches
CREATE DATABASE IF NOT EXISTS gestion_taches;
USE gestion_taches;
-- Table utilisateur
CREATE TABLE utilisateur (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    login VARCHAR(50) NOT NULL UNIQUE,
    role ENUM('admin','user') NOT NULL DEFAULT 'user'
);

-- Table taches
CREATE TABLE taches (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(100) NOT NULL,
    description TEXT,
    statut ENUM('en cours','terminee') NOT NULL DEFAULT 'en cours',
    utilisateur_id INT NOT NULL,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateur(id) ON DELETE CASCADE
);
