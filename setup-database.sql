-- setup-database.sql
-- Script de création de la base de données ENEAM

-- Création de la base de données
CREATE DATABASE IF NOT EXISTS eneam_results;
USE eneam_results;

-- Table des administrateurs
CREATE TABLE IF NOT EXISTS administrateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150),
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Table des étudiants
CREATE TABLE IF NOT EXISTS etudiants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    matricule VARCHAR(20) NOT NULL UNIQUE,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    filiere VARCHAR(20) NOT NULL,
    annee_academique VARCHAR(20) NOT NULL,
    date_inscription DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Table des notes
CREATE TABLE IF NOT EXISTS notes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    matricule VARCHAR(20) NOT NULL,
    matiere VARCHAR(100) NOT NULL,
    credits INT NOT NULL,
    note FLOAT NOT NULL,
    moyenne FLOAT NOT NULL,
    semestre VARCHAR(10) NOT NULL,
    annee_academique VARCHAR(20) NOT NULL,
    date_ajout DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (matricule) REFERENCES etudiants(matricule) ON DELETE CASCADE
);

-- Table des décisions du jury
CREATE TABLE IF NOT EXISTS decisions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    matricule VARCHAR(20) NOT NULL UNIQUE,
    filiere VARCHAR(20) NOT NULL,
    decision ENUM('Admis', 'Ajourné', 'Redouble') NOT NULL,
    moyenne_generale FLOAT NOT NULL,
    annee_academique VARCHAR(20) NOT NULL,
    session VARCHAR(50) NOT NULL,
    date_decision DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (matricule) REFERENCES etudiants(matricule) ON DELETE CASCADE
);

-- Insertion d'un administrateur par défaut
INSERT INTO administrateurs (username, password, nom, prenom, email) 
VALUES ('admin', 'admin123', 'ADMIN', 'System', 'admin@eneam.bj');

-- Insertion des étudiants d'exemple
INSERT INTO etudiants (matricule, nom, prenom, filiere, annee_academique) VALUES
('10081529', 'DOSSOU', 'Koffi', 'IG1/A', '2023-2024'),
('10081530', 'GNACADJA', 'Aïcha', 'IG1/A', '2023-2024'),
('10081531', 'HOUNKPE', 'Marc', 'EG1/A', '2023-2024'),
('10081532', 'ADJOVI', 'Sylvie', 'MA1/A', '2023-2024');

-- Insertion des notes pour l'étudiant 10081529
INSERT INTO notes (matricule, matiere, credits, note, moyenne, semestre, annee_academique) VALUES
('10081529', 'Mathématiques Appliquées', 5, 14.5, 12.0, 'S1', '2023-2024'),
('10081529', 'Algorithmique et Programmation', 4, 16.0, 13.5, 'S1', '2023-2024'),
('10081529', 'Économie Générale', 3, 12.5, 11.0, 'S1', '2023-2024'),
('10081529', 'Base de Données', 4, 15.0, 12.5, 'S2', '2023-2024'),
('10081529', 'Réseaux Informatiques', 3, 13.0, 11.5, 'S2', '2023-2024');

-- Insertion des notes pour l'étudiant 10081530
INSERT INTO notes (matricule, matiere, credits, note, moyenne, semestre, annee_academique) VALUES
('10081530', 'Mathématiques Appliquées', 5, 10.0, 8.5, 'S1', '2023-2024'),
('10081530', 'Algorithmique et Programmation', 4, 11.5, 9.0, 'S1', '2023-2024'),
('10081530', 'Économie Générale', 3, 9.0, 7.5, 'S1', '2023-2024');

-- Insertion des décisions du jury
INSERT INTO decisions (matricule, filiere, decision, moyenne_generale, annee_academique, session) VALUES
('10081529', 'IG1/A', 'Admis', 12.08, '2023-2024', 'Session Normale'),
('10081530', 'IG1/A', 'Ajourné', 8.33, '2023-2024', 'Session Normale'),
('10081531', 'EG1/A', 'Redouble', 7.5, '2023-2024', 'Session Normale');

-- Création d'index pour améliorer les performances
CREATE INDEX idx_etudiants_matricule ON etudiants(matricule);
CREATE INDEX idx_etudiants_filiere ON etudiants(filiere);
CREATE INDEX idx_notes_matricule ON notes(matricule);
CREATE INDEX idx_decisions_matricule ON decisions(matricule);