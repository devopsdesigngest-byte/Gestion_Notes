<?php

class Fournisseur {
    
    private int $id;
    private string $nom_complet;
    private string $email;
    private string $matricule;
    private string $adresse;

    public function __construct(int $id, string $nom, string $email, string $numero_telephone, string $adresse) {
        $this->id = $id;
        $this->nom = $nom;
        $this->email = $email;
        $this->numero_telephone = $numero_telephone;
        $this->adresse = $adresse;
    }

    public function getId(): int {
        return $this->id;
    }

    public function setId(int $id): void {
        $this->id = $id;
    }

    public function getNom(): string {
        return $this->nom;
    }

    public function setNom(string $nom): void {
        $this->nom = $nom;
    }

    public function getEmail(): string {
        return $this->email;
    }

    public function setEmail(string $email): void {
        $this->email = $email;
    }

    public function getNumeroTelephone(): string {
        return $this->numero_telephone;
    }

    public function setNumeroTelephone(string $numero_telephone): void {
        $this->numero_telephone = $numero_telephone;
    }

    public function getAdresse(): string {
        return $this->adresse;
    }

    public function setAdresse(string $adresse): void {
        $this->adresse = $adresse;
    }
}





// CREATE TABLE IF NOT EXISTS utilisateurs (
//     id SERIAL PRIMARY KEY,
//     nom VARCHAR(100) NOT NULL,
//     prenom VARCHAR(100) NOT NULL,
//     email VARCHAR(150) UNIQUE NOT NULL,
//     mot_de_passe VARCHAR(255) NOT NULL,
//     role_id INT NOT NULL REFERENCES roles(id)
// );

