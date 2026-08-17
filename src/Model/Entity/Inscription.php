<!-- 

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


 -->
