-- ============================================
-- Base de données : school_manager
-- Projet : School Manager (projet étudiant)
-- ============================================

CREATE DATABASE IF NOT EXISTS school_manager
    CHARACTER SET utf8
    COLLATE utf8_general_ci;

USE school_manager;

-- Table des élèves
CREATE TABLE IF NOT EXISTS eleves (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    nom             VARCHAR(100) NOT NULL,
    prenom          VARCHAR(100) NOT NULL,
    email           VARCHAR(150),
    date_naissance  DATE
);

-- Table des enseignants
CREATE TABLE IF NOT EXISTS enseignants (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nom         VARCHAR(100) NOT NULL,
    prenom      VARCHAR(100) NOT NULL,
    email       VARCHAR(150),
    specialite  VARCHAR(100)
);

-- Table des classes
CREATE TABLE IF NOT EXISTS classes (
    id      INT AUTO_INCREMENT PRIMARY KEY,
    nom     VARCHAR(100) NOT NULL,
    niveau  VARCHAR(100)
);

-- Table des matières
CREATE TABLE IF NOT EXISTS matieres (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nom         VARCHAR(100) NOT NULL,
    description TEXT
);

-- Table des inscriptions (élève -> classe)
CREATE TABLE IF NOT EXISTS inscriptions (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    id_eleve        INT NOT NULL,
    id_classe       INT NOT NULL,
    annee_scolaire  VARCHAR(20) NOT NULL,
    FOREIGN KEY (id_eleve)  REFERENCES eleves(id)  ON DELETE CASCADE,
    FOREIGN KEY (id_classe) REFERENCES classes(id) ON DELETE CASCADE
);

-- Table des affectations (enseignant -> matière -> classe)
CREATE TABLE IF NOT EXISTS affectations (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    id_enseignant   INT NOT NULL,
    id_matiere      INT NOT NULL,
    id_classe       INT NOT NULL,
    FOREIGN KEY (id_enseignant) REFERENCES enseignants(id) ON DELETE CASCADE,
    FOREIGN KEY (id_matiere)    REFERENCES matieres(id)    ON DELETE CASCADE,
    FOREIGN KEY (id_classe)     REFERENCES classes(id)     ON DELETE CASCADE
);

-- -----------------------------------------------
-- Données de test (optionnel)
-- -----------------------------------------------

INSERT INTO classes (nom, niveau) VALUES
    ('3ème A', 'Collège'),
    ('3ème B', 'Collège'),
    ('Terminale S', 'Lycée');

INSERT INTO matieres (nom, description) VALUES
    ('Mathématiques', 'Algèbre, géométrie et analyse'),
    ('Français', 'Lecture, écriture et littérature'),
    ('Histoire-Géographie', 'Histoire du monde et géographie'),
    ('Physique-Chimie', 'Sciences physiques et chimie'),
    ('Anglais', 'Langue anglaise');

INSERT INTO enseignants (nom, prenom, email, specialite) VALUES
    ('Dupont', 'Jean', 'j.dupont@ecole.fr', 'Mathématiques'),
    ('Martin', 'Sophie', 's.martin@ecole.fr', 'Français'),
    ('Bernard', 'Marc', 'm.bernard@ecole.fr', 'Histoire-Géographie');

INSERT INTO eleves (nom, prenom, email, date_naissance) VALUES
    ('Durand', 'Alice', 'alice.d@email.com', '2008-03-15'),
    ('Leroy', 'Thomas', 'thomas.l@email.com', '2008-07-22'),
    ('Moreau', 'Emma', 'emma.m@email.com', '2007-11-05'),
    ('Simon', 'Lucas', 'lucas.s@email.com', '2008-01-30');
