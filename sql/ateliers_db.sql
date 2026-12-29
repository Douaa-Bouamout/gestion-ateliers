DROP DATABASE IF EXISTS ateliers_db;
CREATE DATABASE ateliers_db CHARACTER SET utf8mb4;
USE ateliers_db;

-- Table des ateliers
CREATE TABLE ateliers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(100) NOT NULL,
    animateur VARCHAR(60) NOT NULL,
    capacite INT NOT NULL,
    inscrits INT NOT NULL DEFAULT 0
);

-- Table des inscriptions, liée aux ateliers
CREATE TABLE inscriptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    atelier_id INT NOT NULL,
    nom VARCHAR(60) NOT NULL,
    email VARCHAR(100) NOT NULL,
    FOREIGN KEY (atelier_id) REFERENCES ateliers(id)
);

-- Données d'exemple
INSERT INTO ateliers (titre, animateur, capacite) VALUES
('Introduction à Git', 'Animateur A', 20),
('Découverte de Docker', 'Animateur B', 15),
('Sécurité Web', 'Animateur C', 3);

-- Utilisateur utilisé par PHP
CREATE USER IF NOT EXISTS 'ateliers_user'@'localhost' IDENTIFIED BY 'ateliers_pass';
GRANT SELECT, INSERT, UPDATE, DELETE ON ateliers_db.* TO 'ateliers_user'@'localhost';