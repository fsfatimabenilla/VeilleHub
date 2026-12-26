CREATE DATABASE IF NOT EXISTS veillehub;

USE veillehub;


CREATE TABLE formateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom_complet VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE
);

CREATE TABLE sujets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(150) NOT NULL,
    categorie ENUM( 
        'front',
        'back',
        'bdd',
        'outils',
        'soft_skills'
    ) NOT NULL,
    difficulte INT NOT NULL,
    description TEXT NULL,
    date_creation int  DEFAULT (CURRENT_DATE),
    formateur_id INT NOT NULL,
    CONSTRAINT chk_difficulte CHECK (difficulte IN (1, 2, 3)),

    FOREIGN KEY (formateur_id) REFERENCES formateurs(id) ON DELETE RESTRICT
);

CREATE TABLE apprenants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom_complet VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    nom_classe VARCHAR(10)  DEFAULT 'A1'
);

CREATE TABLE presentations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    apprenant_id INT NOT NULL,
    sujet_id INT NOT NULL,
    date_presentation DATE NOT NULL,
    note DECIMAL(4,2) NULL,
    feedback TEXT NULL,
    CONSTRAINT chk_note CHECK (note IS NULL OR note BETWEEN 0 AND 20),
    
    FOREIGN KEY (apprenant_id) REFERENCES apprenants(id) ON DELETE CASCADE,

    FOREIGN KEY (sujet_id) REFERENCES sujets(id) ON DELETE RESTRICT
);

ALTER TABLE apprenants
ADD nom VARCHAR(100) NOT NULL,
ADD prenom VARCHAR(100) NOT NULL;