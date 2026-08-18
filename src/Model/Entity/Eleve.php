<?php

class Eleve {
    
    private ?int $id;
    private string $nom_complet;
    private string $matricule;
    private array $inscription = [];

    public function __construct(?int $id, string $nom_complet, string $matricule) {
        $this->id = $id;
        $this->nom_complet = $nom_complet;
        $this->matricule = $matricule;
        $this->inscription = [];
    }

    public function getId(): ?int {
        return $this->id;
    }
    public function setId(int $id): void {
        if($id > 0)
            $this->id = $id;
    }

    public function getNomComplet(): string {
        return $this->nom_complet;
    }
    public function setNomComplet(string $nom_complet): void {
        $this->nom_complet = $nom_complet;
    }

    public function getMatricule(): string {
        return $this->matricule;
    }
    public function setMatricule(string $matricule): void {
        $this->matricule = $matricule;
    }

    public function getInscription(): array {
        return $this->inscription;
    }

}