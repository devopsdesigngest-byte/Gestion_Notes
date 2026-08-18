<?php

class Etablissement {
    
    private ?int $id;
    private int $nom;
    private array $inscription = [];

    public function __construct(?int $id, string $nom) {
        $this->id = $id;
        $this->nom = $nom;
        $this->inscription = [];        
    }

    public function getId(): ?int {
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

    public function getInscription(): array {
        return $this->inscription;
    }

}