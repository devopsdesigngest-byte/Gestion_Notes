<?php

class AnneeScolaire {
    
    private ?int $id;
    private int $annee_debut;
    private int $annee_fin;
    private array $inscription = [];

    public function __construct(?int $id, int $annee_debut, int $annee_fin) {
        $this->id = $id;
        $this->annee_debut = $annee_debut;
        $this->annee_fin = $annee_fin;
        $this->inscription = [];        
    }

    public function getId(): ?int {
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

    public function getInscription(): array {
        return $this->inscription;
    }

}