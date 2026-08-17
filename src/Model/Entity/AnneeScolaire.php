<?php

class AnneeScolaire {
    
    private int $id;
    private string $nom_matiere;

    public function __construct(int $id, int $annee_debut, int $annee_fin) {
        $this->id = $id;
        $this->annee_debut = $annee_debut;
        $this->annee_fin = $annee_fin;
    }

    public function getId(): int {
        return $this->id;
    }
    public function setId(int $id): void {
        $this->id = $id;
    }

    public function getAnneeDebut(): string {
        return $this->nom_matiere;
    }
    public function setAnneeDebut(string $nom_matiere): void {
        $this->nom_matiere = $nom_matiere;
    }

    public function getCode(): string {
        return $this->code;
    }
    public function setCode(string $code): void {
        $this->code = $code;
    }

}



// CREATE TABLE IF NOT EXISTS annee_scolaires (
//     id SERIAL PRIMARY KEY,
//      INT NOT NULL,
//      INT NOT NULL
// );