-- =========================================================
-- 1. TYPES
-- =========================================================

CREATE TYPE statut_inscription AS ENUM (
    'EN ATTENTE',
    'INSCRIT',
    'NON AFFECTE'
);



-- =========================================================
-- 2. TABLES PRINCIPALES
-- =========================================================

CREATE TABLE IF NOT EXISTS roles (
    id SERIAL PRIMARY KEY,
    libelle VARCHAR(100) NOT NULL
);


CREATE TABLE IF NOT EXISTS annee_scolaires (
    id SERIAL PRIMARY KEY,
    annee VARCHAR(50) NOT NULL,
    estActif int
);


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


-- =========================================================
-- 3. TABLES AVEC CLÉS ÉTRANGÈRES
-- =========================================================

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

SELECT c.id AS classe, c.nom_niveau FROM classes c;


CREATE TABLE IF NOT EXISTS eleves (
    id SERIAL PRIMARY KEY,
    nom_complet VARCHAR(100) NOT NULL,
    matricule VARCHAR(50) UNIQUE NOT NULL,
    responsable_id INT NOT NULL REFERENCES responsables(id),
    dtaNaiss DATE NOT NULL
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
    nom VARCHAR(20) NOT NULL
        CHECK (nom IN ('entrant', 'sortant'))
);


CREATE TABLE IF NOT EXISTS transferts (
    id SERIAL PRIMARY KEY,
    insc_id INT NOT NULL REFERENCES inscriptions(id),
    status_transfert_id INT NOT NULL REFERENCES status_transfert(id)
);


-- =========================================================
-- 4. DONNÉES DE RÉFÉRENCE
-- =========================================================

INSERT INTO roles (libelle)
VALUES
    ('ADMINISTRATEUR'),
    ('ENSEIGNANT'),
    ('SECRETAIRE');


INSERT INTO annee_scolaires (annee, estActif)
VALUES
    ('2024-2025', 0),
    ('2025-2026', 0),
    ('2026-2027', 1);


INSERT INTO etablissements (nom)
VALUES
    ('Lycée Moderne de Dakar'),
    ('Collège Excellence'),
    ('Ecole Internationale de Dakar');


INSERT INTO responsables (
    prenom,
    nom,
    numero,
    adresse
)
VALUES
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
)
VALUES
    ('DIOP', 'Moussa', 'moussa.diop@gmail.com', '123456', 1),
    ('FALL', 'Fatou', 'fatou.fall@gmail.com', '123456', 2),
    ('BA', 'Amadou', 'amadou.ba@gmail.com', '123456', 3);


INSERT INTO classes (
    nom_niveau,
    etablissement_id
)
VALUES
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
)
VALUES
    ('DIOP Cheikh', 'MAT001', 1, '2012-05-14'),
    ('FALL Aissatou', 'MAT002', 2, '2011-08-20'),
    ('BA Abdoulaye', 'MAT003', 3, '2010-03-12'),
    ('DIOUF Mariama', 'MAT004', 4, '2009-11-25'),
    ('NDIAYE Ousmane', 'MAT005', 5, '2008-07-18');


INSERT INTO status_transfert (nom)
VALUES
    ('entrant'),
    ('sortant');


-- =========================================================
-- 5. INSCRIPTIONS
-- =========================================================

INSERT INTO inscriptions (
    date_inscription,
    status,
    eleve_id,
    classe_id,
    annee_scolaire_id,
    utilisateur_id
)
VALUES
    ('2026-08-10', 'INSCRIT', 1, 1, 3, 3),
    ('2026-08-11', 'INSCRIT', 2, 2, 3, 3),
    ('2026-08-12', 'EN ATTENTE', 3, 3, 3, 3),
    ('2026-08-13', 'INSCRIT', 4, 4, 3, 3),
    ('2026-08-14', 'NON AFFECTE', 5, 5, 3, 3),
    ('2026-08-14', 'NON AFFECTE', 5, 5, 3, 3);


-- Test supplémentaire 1

INSERT INTO inscriptions (
    date_inscription,
    status,
    eleve_id,
    classe_id,
    annee_scolaire_id,
    utilisateur_id
)
VALUES (
    CURRENT_DATE,
    'INSCRIT',
    5,
    7,
    3,
    3
);


-- Test supplémentaire 2

INSERT INTO inscriptions (
    date_inscription,
    status,
    eleve_id,
    classe_id,
    annee_scolaire_id,
    utilisateur_id
)
VALUES (
    '2025-09-10',
    'INSCRIT',
    3,
    3,
    2,
    3
);


-- Test supplémentaire 3

INSERT INTO inscriptions (
    date_inscription,
    status,
    eleve_id,
    classe_id,
    annee_scolaire_id,
    utilisateur_id
)
VALUES (
    CURRENT_DATE,
    'INSCRIT',
    3,
    4,
    3,
    3
);


-- =========================================================
-- 6. TRANSFERTS
-- =========================================================

INSERT INTO transferts (
    insc_id,
    status_transfert_id
)
VALUES
    (1, 1),
    (2, 2),
    (4, 1);




SELECT a.annee,
       u.nom as nomutilisateur, u.prenom as prenomutilisateur,
       rl.libelle, 
       e.nom_complet, e.dtaNaiss, e.matricule, 
       c.nom_niveau,
       et.nom as nometablissement,
       r.prenom as prenomresponsable, r.nom as nomresponsable, r.numero,
       i.status

FROM inscriptions i 

INNER JOIN eleves e 
ON i.eleve_id = e.id

INNER JOIN classes c 
ON i.classe_id = c.id

INNER JOIN etablissements et 
ON c.etablissement_id = et.id

INNER JOIN responsables r 
ON e.responsable_id = r.id

INNER JOIN annee_scolaires a 
ON a.id = i.annee_scolaire_id

INNER JOIN utilisateurs u 
ON i.utilisateur_id = u.id

INNER JOIN roles rl 
ON u.role_id = rl.id
where a.estActif = :anneeactif

AND (:classe IS NULL OR c.id = :classe)

AND (:statut IS NULL OR i.status = :statut)

AND (
    :recherche IS NULL
    OR e.nom_complet ILIKE '%' || :recherche || '%'
    OR e.matricule ILIKE '%' || :recherche || '%'
    OR r.nom ILIKE '%' || :recherche || '%'
    OR r.prenom ILIKE '%' || :recherche || '%'
)
;







CREATE TABLE IF NOT EXISTS documents (
    id SERIAL PRIMARY KEY,

    inscription_id INT NOT NULL
        REFERENCES inscriptions(id)
        ON DELETE CASCADE,

    type_document VARCHAR(50) NOT NULL,

    nom_fichier VARCHAR(255) NOT NULL,

    chemin_fichier VARCHAR(255) NOT NULL,

    UNIQUE (inscription_id, type_document)
);

CREATE TABLE bourses (
    id SERIAL PRIMARY KEY,
    montant NUMERIC(12,2) NOT NULL DEFAULT 0,
    inscription_id INT NOT NULL UNIQUE REFERENCES inscriptions(id) ON DELETE CASCADE,
    CHECK (montant >= 0)
);





















































-- =========================================================
-- BASE DE DONNÉES : GESTION DES NOTES / INSCRIPTIONS
-- PostgreSQL
-- =========================================================


-- =========================================================
-- 1. TYPES
-- =========================================================

DROP TYPE IF EXISTS statut_inscription CASCADE;

CREATE TYPE statut_inscription AS ENUM (
    'EN ATTENTE',
    'INSCRIT',
    'NON AFFECTE'
);


-- =========================================================
-- 2. TABLES
-- =========================================================

CREATE TABLE IF NOT EXISTS roles (
    id SERIAL PRIMARY KEY,
    libelle VARCHAR(100) NOT NULL UNIQUE
);


CREATE TABLE IF NOT EXISTS annee_scolaires (
    id SERIAL PRIMARY KEY,
    annee_debut INT NOT NULL,
    annee_fin INT NOT NULL,
    est_actif BOOLEAN NOT NULL DEFAULT FALSE
);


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
    date_naissance DATE NOT NULL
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
    nom VARCHAR(20) NOT NULL
        CHECK (nom IN ('entrant', 'sortant'))
);


CREATE TABLE IF NOT EXISTS transferts (
    id SERIAL PRIMARY KEY,
    insc_id INT NOT NULL REFERENCES inscriptions(id),
    status_transfert_id INT NOT NULL REFERENCES status_transfert(id)
);


-- =========================================================
-- 3. DONNÉES DE RÉFÉRENCE
-- =========================================================

INSERT INTO roles (libelle)
VALUES
    ('ADMINISTRATEUR'),
    ('ENSEIGNANT'),
    ('SECRETAIRE')
ON CONFLICT (libelle) DO NOTHING;


INSERT INTO annee_scolaires (
    annee_debut,
    annee_fin,
    est_actif
)
VALUES
    (2024, 2025, FALSE),
    (2025, 2026, FALSE),
    (2026, 2027, TRUE);


INSERT INTO etablissements (nom)
VALUES
    ('Lycée Moderne de Dakar'),
    ('Collège Excellence'),
    ('Ecole Internationale de Dakar');


INSERT INTO responsables (
    prenom,
    nom,
    numero,
    adresse
)
VALUES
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
)
VALUES
    ('DIOP', 'Moussa', 'moussa.diop@gmail.com', '123456', 1),
    ('FALL', 'Fatou', 'fatou.fall@gmail.com', '123456', 2),
    ('BA', 'Amadou', 'amadou.ba@gmail.com', '123456', 3);


INSERT INTO classes (
    nom_niveau,
    etablissement_id
)
VALUES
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
    date_naissance
)
VALUES
    ('DIOP Cheikh', 'MAT001', 1, '2012-05-14'),
    ('FALL Aissatou', 'MAT002', 2, '2011-08-20'),
    ('BA Abdoulaye', 'MAT003', 3, '2010-03-12'),
    ('DIOUF Mariama', 'MAT004', 4, '2009-11-25'),
    ('NDIAYE Ousmane', 'MAT005', 5, '2008-07-18');


INSERT INTO status_transfert (nom)
VALUES
    ('entrant'),
    ('sortant');


-- =========================================================
-- 4. INSCRIPTIONS
-- =========================================================

INSERT INTO inscriptions (
    date_inscription,
    status,
    eleve_id,
    classe_id,
    annee_scolaire_id,
    utilisateur_id
)
VALUES
    ('2026-08-10', 'INSCRIT', 1, 1, 3, 3),
    ('2026-08-11', 'INSCRIT', 2, 2, 3, 3),
    ('2026-08-12', 'EN ATTENTE', 3, 3, 3, 3),
    ('2026-08-13', 'INSCRIT', 4, 4, 3, 3),
    ('2026-08-14', 'NON AFFECTE', 5, 5, 3, 3);


-- =========================================================
-- 5. TESTS D'INSCRIPTIONS SUPPLÉMENTAIRES
-- =========================================================

INSERT INTO inscriptions (
    date_inscription,
    status,
    eleve_id,
    classe_id,
    annee_scolaire_id,
    utilisateur_id
)
VALUES (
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
)
VALUES (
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
)
VALUES (
    CURRENT_DATE,
    'INSCRIT',
    3,
    4,
    3,
    3
);


-- =========================================================
-- 6. TRANSFERTS
-- =========================================================

INSERT INTO transferts (
    insc_id,
    status_transfert_id
)
VALUES
    (1, 1),
    (2, 2),
    (4, 1);


-- =========================================================
-- 7. VÉRIFICATION
-- =========================================================

SELECT * FROM roles;

SELECT * FROM annee_scolaires;

SELECT * FROM etablissements;

SELECT * FROM responsables;

SELECT * FROM utilisateurs;

SELECT * FROM classes;

SELECT * FROM eleves;

SELECT * FROM inscriptions;

SELECT * FROM status_transfert;

SELECT * FROM transferts;































































SECTION 2 — Base p6_gestion_notes, version simplifiée (dupliquée 3× à l'identique dans le fichier d'origine, fusionnée ici en une seule copie)

Modèle plus simple : evaluations stocke directement les colonnes devoir1, devoir2, composition par matière/période (pas de table de jonction matière-classe).

sql
\c p6_gestion_notes

CREATE TABLE anneeScolaires(
    id SERIAL PRIMARY KEY,
    nom VARCHAR(30) UNIQUE NOT NULL,
    date DATE DEFAULT CURRENT_DATE
);

ALTER TABLE anneeScolaires
ADD COLUMN actif INT DEFAULT 1;

INSERT INTO anneeScolaires (nom, actif)
VALUES
('2025-2026', 1),
('2024-2025', 0),
('2023-2024', 0);

SELECT * FROM anneeScolaires;

CREATE TABLE classes(
    id SERIAL PRIMARY KEY,
    nomClasse VARCHAR(30) UNIQUE NOT NULL
);

INSERT INTO classes (nomClasse)
VALUES
('3em A'),
('3em B'),
('4em A'),
('4em B');

SELECT * FROM classes;

CREATE TABLE eleves(
    id SERIAL PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    matricule VARCHAR(30) UNIQUE NOT NULL
);

INSERT INTO eleves (nom, prenom, matricule)
VALUES
('Fall', 'Moussa', 'JE-26002'),
('Ndiaye', 'Fatou', 'JE-26003'),
('Diallo', 'Ibrahima', 'JE-26004'),
('Sow', 'Khadija', 'JE-26005'),
('Faye', 'Ousmane', 'JE-26006');

SELECT * FROM eleves;

-- ============================================================
-- 4. INSCRIPTIONS
-- ============================================================

CREATE TABLE inscriptions(
    id SERIAL PRIMARY KEY,
    annee_id INT REFERENCES anneeScolaires(id) ON DELETE CASCADE,
    eleve_id INT REFERENCES eleves(id) ON DELETE CASCADE,
    classe_id INT REFERENCES classes(id) ON DELETE CASCADE
);

INSERT INTO inscriptions (annee_id, eleve_id, classe_id)
VALUES
(1, 1, 3),
(1, 2, 3),
(1, 3, 3),
(1, 4, 1),
(1, 5, 1);

SELECT * FROM inscriptions;

CREATE TABLE roles(
    id SERIAL PRIMARY KEY,
    nomRole VARCHAR(50) UNIQUE NOT NULL
);

INSERT INTO roles (nomRole)
VALUES
('Direction'),
('Professeur'),
('Surveillant');

SELECT * FROM roles;

CREATE TABLE utilisateurs(
    id SERIAL PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    telephone VARCHAR(30) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    role_id INT REFERENCES roles(id)
);

INSERT INTO utilisateurs
(nom, prenom, telephone, email, role_id)
VALUES
('Sall', 'Fatou', '77888888', 'fatouSall@gmail.com', 1);

-- (commande tapée directement dans le prompt psql, laissée telle quelle)
p6_gestion_notes=# alter table utilisateurs add column mdp varchar default 1234;

SELECT * FROM utilisateurs;

CREATE TABLE matieres(
    id SERIAL PRIMARY KEY,
    nomMatiere VARCHAR(40) UNIQUE NOT NULL
);

INSERT INTO matieres (nomMatiere)
VALUES
('Mathematique'),
('Francais'),
('Histoire-Geographie'),
('Science-physique');

SELECT * FROM matieres;

CREATE TABLE matiere_classes(
    id SERIAL PRIMARY KEY,
    classe_id INT REFERENCES classes(id) ON DELETE CASCADE,
    matiere_id INT REFERENCES matieres(id) ON DELETE CASCADE
);

INSERT INTO matiere_classes (classe_id, matiere_id)
VALUES
(3, 1),
(3, 2),
(3, 3),
(3, 4);

SELECT * FROM matiere_classes;

CREATE TABLE periodes(
    id SERIAL PRIMARY KEY,
    nomPeriode VARCHAR(50) UNIQUE NOT NULL
);

INSERT INTO periodes (nomPeriode)
VALUES
('Trimestre 1'),
('Trimestre 2'),
('Trimestre 3');

SELECT * FROM periodes;

CREATE TABLE evaluations(
    id SERIAL PRIMARY KEY,
    inscription_id INT REFERENCES inscriptions(id) ON DELETE CASCADE,
    matiere_id INT REFERENCES matieres(id) ON DELETE CASCADE,
    periode_id INT REFERENCES periodes(id) ON DELETE CASCADE,
    devoir1 NUMERIC(4,2),
    devoir2 NUMERIC(4,2),
    composition NUMERIC(4,2)
);

INSERT INTO evaluations
(inscription_id, matiere_id, periode_id, devoir1, devoir2, composition)
VALUES
(1, 1, 1, 10, 10, 15),
(2, 1, 1, 13, 13, 19),
(3, 1, 1, 5, 10, 17),
(4, 1, 1, 10, 18, 12),
(5, 1, 1, 5, 8, 10);

SELECT * FROM evaluations;

Requêtes associées à cette version :

sql
-- Authentification (utilisateur + son rôle)
SELECT
    u.*,
    r.*
FROM utilisateurs u
INNER JOIN roles r
    ON u.role_id = r.id
WHERE u.email = :email;

-- Moyenne générale d'une classe pour une matière/période données
SELECT
    ROUND(COALESCE(AVG(moyenne_eleve), 0), 2) AS moyenne_generale
FROM (
    SELECT
        inscription_id,
        ROUND(
            AVG(
                (
                    COALESCE(devoir1, 0)
                    + COALESCE(devoir2, 0)
                    + 2 * COALESCE(composition, 0)
                ) / 4
            ),
            2
        ) AS moyenne_eleve
    FROM evaluations ev
    INNER JOIN inscriptions i
        ON i.id = ev.inscription_id
    WHERE i.classe_id = 3
      AND ev.matiere_id = 1
      AND ev.periode_id = 1
    GROUP BY inscription_id
) AS moyennes;

SECTION 3 — Base p6_gestion_notes, version normalisée (dupliquée 3× à l'identique, fusionnée ici en une seule copie)

Cette version remplace le trio devoir1/devoir2/composition par une table evaluations générique (une ligne par évaluation, avec type_evaluation), et ajoute la table de jonction matiere_classes pour savoir quelle matière est enseignée dans quelle classe. C'est une évolution du modèle de la Section 2.

sql
CREATE TABLE IF NOT EXISTS roles (
    id SERIAL PRIMARY KEY,
    nom_role VARCHAR(50) NOT NULL
);

CREATE TABLE IF NOT EXISTS utilisateurs (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    role_id INT NOT NULL REFERENCES roles(id)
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

select * from classes;

CREATE TABLE IF NOT EXISTS matieres (
    id SERIAL PRIMARY KEY,
    nom_matiere VARCHAR(100) NOT NULL,
    code VARCHAR(20) UNIQUE
);

CREATE TABLE IF NOT EXISTS periodes (
    id SERIAL PRIMARY KEY,
    nom_periode VARCHAR(50) NOT NULL
);

CREATE TABLE IF NOT EXISTS matiere_classes (
    id SERIAL PRIMARY KEY,
    classe_id INT NOT NULL REFERENCES classes(id),
    matiere_id INT NOT NULL REFERENCES matieres(id),
    CONSTRAINT uq_matiere_classe UNIQUE (classe_id, matiere_id)
);

CREATE TABLE IF NOT EXISTS inscriptions (
    id SERIAL PRIMARY KEY,
    date_inscription DATE NOT NULL DEFAULT CURRENT_DATE,
    eleve_id INT NOT NULL REFERENCES eleves(id),
    classe_id INT NOT NULL REFERENCES classes(id),
    annee_scolaire_id INT NOT NULL REFERENCES annee_scolaires(id)
);

CREATE TABLE IF NOT EXISTS evaluations (
    id SERIAL PRIMARY KEY,
    note NUMERIC(4,2) CHECK (note >= 0 AND note <= 20) DEFAULT NULL,
    type_evaluation VARCHAR(50) NOT NULL
        CHECK (type_evaluation IN ('Devoir1', 'Devoir2', 'Composition')),
    inscription_id INT NOT NULL REFERENCES inscriptions(id),
    matiere_classe_id INT NOT NULL REFERENCES matiere_classes(id),
    periode_id INT NOT NULL REFERENCES periodes(id),
    utilisateur_id INT NOT NULL REFERENCES utilisateurs(id)
);

ALTER TABLE annee_scolaires ADD COLUMN actif int default 1;

-- insertion cest deja dans la base

Requête 1 — moyennes d'une classe pour une matière/période, avec gestion du cas « matière non enseignée dans cette classe » :

⚠️ Note : cette requête utilise matiereClasses (sans underscore) dans le premier FROM, alors que la table s'appelle matiere_classes partout ailleurs — incohérence de nommage présente dans le fichier d'origine, conservée telle quelle.

sql
WITH matiere_selectionnee AS (
    SELECT 
        mc.id AS matiere_classe_id,
        mc.classe_id,
        mc.matiere_id,
        m.nom_matiere
    FROM matiereClasses mc
    INNER JOIN matieres m 
        ON m.id = mc.matiere_id
    WHERE mc.classe_id = 1
    AND mc.matiere_id = 1
),

notes AS (
    SELECT 
        e.nomComplet,
        e.matricule,

        COALESCE(MAX(
            CASE 
                WHEN ev.type_evaluation = 'Devoir1'
                THEN ev.note
            END
        ), 0) AS devoir1,

        COALESCE(MAX(
            CASE 
                WHEN ev.type_evaluation = 'Devoir2'
                THEN ev.note
            END
        ), 0) AS devoir2,

        COALESCE(MAX(
            CASE 
                WHEN ev.type_evaluation = 'Composition'
                THEN ev.note
            END
        ), 0) AS composition

    FROM inscriptions i

    INNER JOIN eleves e
        ON e.id = i.eleve_id

    INNER JOIN matiere_selectionnee ms
        ON ms.classe_id = i.classe_id

    LEFT JOIN evaluations ev
        ON ev.inscription_id = i.id
        AND ev.matiere_classe_id = ms.matiere_classe_id
        AND ev.periode_id = 2

    WHERE i.classe_id = 1

    GROUP BY e.id, e.nomComplet, e.matricule
)

SELECT 
    nomComplet,
    matricule,
    devoir1,
    devoir2,
    composition,

    ROUND(
        (devoir1 + devoir2 + 2 * composition) / 4,
        2
    ) AS moyenne,

    ROUND(
        AVG(
            (devoir1 + devoir2 + 2 * composition) / 4
        ) OVER (),
        2
    ) AS moyenne_classe,

    CASE
        WHEN (devoir1 + devoir2 + 2 * composition) / 4 >= 16
            THEN 'Tres bien'

        WHEN (devoir1 + devoir2 + 2 * composition) / 4 >= 14
            THEN 'Bien'

        WHEN (devoir1 + devoir2 + 2 * composition) / 4 >= 12
            THEN 'Assez bien'

        WHEN (devoir1 + devoir2 + 2 * composition) / 4 >= 10
            THEN 'Passable'

        ELSE 'Insuffisant'
    END AS appreciation,

    'OK' AS message

FROM notes

WHERE EXISTS (
    SELECT 1
    FROM matiere_selectionnee
)

UNION ALL

SELECT 
    NULL,
    NULL,
    NULL,
    NULL,
    NULL,
    NULL,
    NULL,
    NULL,
    'Cette matière n''est pas enseignée dans cette classe'

WHERE NOT EXISTS (
    SELECT 1
    FROM matiere_selectionnee
);

Requête 2 — insertion (ou mise à jour) d'une note, avec validations en cascade (matière enseignée / élève inscrit / note valide) :

sql
WITH matiere_selectionnee AS (
    SELECT mc.id AS matiere_classe_id
    FROM matiere_classes mc
    WHERE mc.classe_id = 1
      AND mc.matiere_id = 1
),

inscription_selectionnee AS (
    SELECT i.id AS inscription_id
    FROM inscriptions i
    WHERE i.eleve_id = 1
      AND i.classe_id = 1
      AND i.annee_scolaire_id = 1
),

note_valide AS (
    SELECT 16.0::numeric AS valeur
    WHERE 16.0 BETWEEN 0 AND 20
),

insertion AS (
    INSERT INTO evaluations (inscription_id, matiere_classe_id, periode_id, utilisateur_id, type_evaluation, note)
    SELECT 
        ins.inscription_id,
        ms.matiere_classe_id,
        2,              
        1,              
        'Devoir1',       
        nv.valeur
    FROM matiere_selectionnee ms
    CROSS JOIN inscription_selectionnee ins
    CROSS JOIN note_valide nv
    ON CONFLICT (inscription_id, matiere_classe_id, periode_id, type_evaluation)
    DO UPDATE SET 
        note = EXCLUDED.note,
        utilisateur_id = EXCLUDED.utilisateur_id
    RETURNING id, note
)

SELECT 
    id AS evaluation_id,
    note,
    'OK' AS message
FROM insertion

UNION ALL

SELECT NULL, NULL, 'Cette matière n''est pas enseignée dans cette classe'
WHERE NOT EXISTS (SELECT 1 FROM matiere_selectionnee)

UNION ALL

SELECT NULL, NULL, 'Cet élève n''est pas inscrit dans cette classe pour cette année'
WHERE NOT EXISTS (SELECT 1 FROM inscription_selectionnee)

UNION ALL

SELECT NULL, NULL, 'Note invalide : doit être comprise entre 0 et 20'
WHERE NOT EXISTS (SELECT 1 FROM note_valide);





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

CREATE TABLE IF NOT EXISTS status (
    id SERIAL PRIMARY KEY,
    libelle VARCHAR(50)
);
CREATE TABLE IF NOT EXISTS responsables (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(50)
);

CREATE TABLE IF NOT EXISTS etablissements (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(50)
);

CREATE TABLE IF NOT EXISTS inscriptions (
    id SERIAL PRIMARY KEY,
    date_inscription DATE NOT NULL DEFAULT CURRENT_DATE,
    
    eleve_id INT NOT NULL REFERENCES eleves(id),
    classe_id INT NOT NULL REFERENCES classes(id),
    annee_scolaire_id INT NOT NULL REFERENCES annee_scolaires(id),

    status_id INT NOT NULL REFERENCES status(id),
    etablissement INT NOT NULL REFERENCES etablissement(id),
    responsable_id INT NOT NULL REFERENCES responsable(id)
    transfert_id INT NOT NULL REFERENCES transfert(id)
    
);

CREATE TABLE IF NOT EXISTS transferts (
    id SERIAL PRIMARY KEY,
    type VARCHAR check(type in ('entrant', 'sortant')), 
    insc_id INT NOT NULL REFERENCES inscriptions(id)
);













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









