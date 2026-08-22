CREATE TABLE IF NOT EXISTS roles (
    id SERIAL PRIMARY KEY,
    libelle VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS statuts (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(50) NOT NULL
);

CREATE TABLE IF NOT EXISTS status (
    id SERIAL PRIMARY KEY,
    libelle VARCHAR(50)
);

CREATE TABLE IF NOT EXISTS annee_scolaires (
    id SERIAL PRIMARY KEY,
    annee_debut INT NOT NULL,
    annee_fin INT NOT NULL
);
ALTER table annee_scolaires add column estActif int;
ALTER table annee_scolaires drop column estActif ;
UPDATE annee_scolaires
SET estActif = 1
WHERE id = 3;

CREATE TABLE IF NOT EXISTS etablissements (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(50) NOT NULL
);

CREATE TABLE IF NOT EXISTS responsables (
    id SERIAL PRIMARY KEY,
    prenom VARCHAR(50) NOT NULL,
    nom VARCHAR(50),
    numero VARCHAR(50) NOT NULL,
    adresse VARCHAR(50) NOT NULL
);

CREATE TABLE IF NOT EXISTS utilisateurs (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    role_id INT NOT NULL REFERENCES roles(id)
);

CREATE TABLE IF NOT EXISTS classes (
    id SERIAL PRIMARY KEY,
    nom_niveau VARCHAR(50) NOT NULL,
    etablissement_id INT NOT NULL REFERENCES etablissements(id)
);

CREATE TABLE IF NOT EXISTS eleves (
    id SERIAL PRIMARY KEY,
    nom_complet VARCHAR(100) NOT NULL,
    matricule VARCHAR(50) UNIQUE NOT NULL,
    responsable_id INT NOT NULL REFERENCES responsables(id),
    dtaNaiss DATE NOT NULL
);


CREATE TYPE statut_inscription AS ENUM (
    'EN ATTENTE',
    'INSCRIT',
    'NON AFFECTE'
);
CREATE TABLE IF NOT EXISTS inscriptions (
    id SERIAL PRIMARY KEY,
    date_inscription DATE NOT NULL DEFAULT CURRENT_DATE,
    status statut_inscription NOT NULL,
    eleve_id INT NOT NULL REFERENCES eleves(id),
    classe_id INT NOT NULL REFERENCES classes(id),
    annee_scolaire_id INT NOT NULL REFERENCES annee_scolaires(id),
    utilisateur_id INT NOT NULL REFERENCES utilisateurs(id)
);

CREATE TABLE IF NOT EXISTS status_transfert (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(20) NOT NULL CHECK (nom IN ('entrant', 'sortant'))
);

CREATE TABLE IF NOT EXISTS transferts (
    id SERIAL PRIMARY KEY,
    insc_id INT NOT NULL REFERENCES inscriptions(id),
    status_transfert_id INT NOT NULL REFERENCES status_transfert(id)
);

-- Bourse éventuellement accordée pour une inscription
CREATE TABLE IF NOT EXISTS bourses (
    id SERIAL PRIMARY KEY,
    inscription_id INT NOT NULL REFERENCES inscriptions(id),
    type VARCHAR(20) NOT NULL CHECK (type IN ('partielle', 'totale')),
    date_octroi DATE NOT NULL DEFAULT CURRENT_DATE
);

-- Pièces justificatives (documents) déposées pour une inscription
CREATE TABLE IF NOT EXISTS documents (
    id SERIAL PRIMARY KEY,
    inscription_id INT NOT NULL REFERENCES inscriptions(id),
    type VARCHAR(50) NOT NULL,
    nom_original VARCHAR(255) NOT NULL,
    chemin VARCHAR(255) NOT NULL,
    date_depot TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO roles (libelle) VALUES
('ADMINISTRATEUR'),
('ENSEIGNANT'),
('SECRETAIRE');

INSERT INTO statuts (nom) VALUES
('ACTIF'),
('INACTIF'),
('SUSPENDU');

INSERT INTO status (libelle) VALUES
('ACTIF'),
('INACTIF'),
('EN ATTENTE');

INSERT INTO annee_scolaires (annee_debut, annee_fin) VALUES
(2024, 2025),
(2025, 2026),
(2026, 2027);

INSERT INTO etablissements (nom) VALUES
('Lycée Moderne de Dakar'),
('Collège Excellence'),
('Ecole Internationale de Dakar');

INSERT INTO responsables (prenom, nom, numero, adresse) VALUES
('Awa', 'DIOP', '771234567', 'Dakar'),
('Mamadou', 'FALL', '772345678', 'Pikine'),
('Fatou', 'BA', '773456789', 'Guediawaye'),
('Ibrahima', 'DIOUF', '774567890', 'Parcelles Assainies'),
('Mariama', 'NDIAYE', '775678901', 'Rufisque');

INSERT INTO utilisateurs (
    nom,
    prenom,
    email,
    mot_de_passe,
    role_id
) VALUES
('DIOP', 'Moussa', 'moussa.diop@gmail.com', '123456', 1),
('FALL', 'Fatou', 'fatou.fall@gmail.com', '123456', 2),
('BA', 'Amadou', 'amadou.ba@gmail.com', '123456', 3);

INSERT INTO classes (nom_niveau, etablissement_id) VALUES
('6EME', 1),
('5EME', 1),
('4EME', 1),
('3EME', 1),
('SECONDE', 2),
('PREMIERE', 2),
('TERMINALE', 2);

INSERT INTO eleves (
    nom_complet,
    matricule,
    responsable_id,
    dtaNaiss
) VALUES
('DIOP Cheikh', 'MAT001', 1, '2012-05-14'),
('FALL Aissatou', 'MAT002', 2, '2011-08-20'),
('BA Abdoulaye', 'MAT003', 3, '2010-03-12'),
('DIOUF Mariama', 'MAT004', 4, '2009-11-25'),
('NDIAYE Ousmane', 'MAT005', 5, '2008-07-18');

INSERT INTO status_transfert (nom) VALUES
('entrant'),
('sortant');

INSERT INTO inscriptions (
    date_inscription,
    status,
    eleve_id,
    classe_id,
    annee_scolaire_id,
    utilisateur_id
) VALUES
('2026-08-10', 'INSCRIT', 1, 1, 3, 3),
('2026-08-11', 'INSCRIT', 2, 2, 3, 3),
('2026-08-12', 'EN ATTENTE', 3, 3, 3, 3),
('2026-08-13', 'INSCRIT', 4, 4, 3, 3),
('2026-08-14', 'NON AFFECTE', 5, 5, 3, 3),
('2026-08-14', 'NON AFFECTE', 5, 5, 3, 3);

INSERT INTO transferts (
    insc_id,
    status_transfert_id
) VALUES
(1, 1),
(2, 2),
(4, 1);



INSERT INTO inscriptions (
    date_inscription,
    status,
    eleve_id,
    classe_id,
    annee_scolaire_id,
    utilisateur_id
) VALUES (
    CURRENT_DATE,
    'INSCRIT',
    5,
    7,
    3,
    3
);


INSERT INTO inscriptions (
    date_inscription,
    status,
    eleve_id,
    classe_id,
    annee_scolaire_id,
    utilisateur_id
) VALUES (
    '2025-09-10',
    'INSCRIT',
    3,
    3,
    2,
    3
);

INSERT INTO inscriptions (
    date_inscription,
    status,
    eleve_id,
    classe_id,
    annee_scolaire_id,
    utilisateur_id
) VALUES (
    CURRENT_DATE,
    'INSCRIT',
    3,
    4,
    3,
    3
);






