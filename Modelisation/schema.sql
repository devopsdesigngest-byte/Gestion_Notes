CREATE TABLE IF NOT EXISTS utilisateurs (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    role_id INT NOT NULL REFERENCES roles(id)
);

CREATE TABLE IF NOT EXISTS roles (
    id SERIAL PRIMARY KEY,
    libelle VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS eleves (
    id SERIAL PRIMARY KEY,
    nom_complet VARCHAR(100) NOT NULL,
    matricule VARCHAR(50) UNIQUE NOT NULL
);
CREATE TABLE IF NOT EXISTS annee_scolaires (
    id SERIAL PRIMARY KEY,
    annee_debut INT NOT NULL,
    annee_fin INT NOT NULL
);
CREATE TABLE IF NOT EXISTS classes (
    id SERIAL PRIMARY KEY,
    nom_niveau VARCHAR(50) NOT NULL

    

);


CREATE TABLE IF NOT EXISTS inscriptions (
    id SERIAL PRIMARY KEY,
    date_inscription DATE NOT NULL DEFAULT CURRENT_DATE,
    eleve_id INT NOT NULL REFERENCES eleves(id),
    classe_id INT NOT NULL REFERENCES classes(id),
    annee_scolaire_id INT NOT NULL REFERENCES annee_scolaires(id)

    status_id INT NOT NULL REFERENCES status(id)
    etablissement INT NOT NULL REFERENCES etablissement(id)
    responsable_id INT NOT NULL REFERENCES responsable(id)
    
);

CREATE TABLE IF NOT EXISTS status (
    id SERIAL PRIMARY KEY,
    libelle VARCHAR(50)
);
CREATE TABLE IF NOT EXISTS responsable (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(50)
);

CREATE TABLE IF NOT EXISTS etablissement (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(50)
);

CREATE TABLE IF NOT EXISTS archivage (
    id SERIAL PRIMARY KEY,
    date_inscription DATE NOT NULL DEFAULT CURRENT_DATE,
    eleve_id INT NOT NULL REFERENCES eleves(id),
    classe_id INT NOT NULL REFERENCES classes(id),
    annee_scolaire_id INT NOT NULL REFERENCES annee_scolaires(id)

    insc_id INT NOT NULL REFERENCES inscriptions(id)
);