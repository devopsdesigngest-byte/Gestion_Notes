<!-- CREATE TABLE IF NOT EXISTS archivage (
    id SERIAL PRIMARY KEY,
    date_inscription DATE NOT NULL DEFAULT CURRENT_DATE,
    eleve_id INT NOT NULL REFERENCES eleves(id),
    classe_id INT NOT NULL REFERENCES classes(id),
    annee_scolaire_id INT NOT NULL REFERENCES annee_scolaires(id)

    insc_id INT NOT NULL REFERENCES inscriptions(id)
);
 -->
