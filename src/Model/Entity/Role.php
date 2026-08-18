<?php

class Role {
    
    private ?int $id;
    private string $libelle;
    private array $utilisateur = [];

    public function __construct(?int $id, string $libelle) {
        $this->id = $id;
        $this->libelle = $libelle;
        $this->utilisateur = [];
    }

    public function getId(): ?int {
        return $this->id;
    }
    public function setId(int $id): void {
        $this->id = $id;
    }

    public function getLibelle(): string {
        return $this->libelle;
    }
    public function setLibelle(string $libelle): void {
        $this->libelle = $libelle;
    }

    public function getUtilisateur(): array {
        return $this->utilisateur;
    }

    public function ajouterUtilisateur(Utilisateur $utilisateur): void { 
        $this->utilisateurs[] = $utilisateur; 
    }

}