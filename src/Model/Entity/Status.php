<?php

class Status {
    
    private ?int $id;
    private int $libelle;
    private array $inscription = [];

    public function __construct(?int $id, string $libelle) {
        $this->id = $id;
        $this->libelle = $libelle;
        $this->inscription = [];        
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

    public function getInscription(): array {
        return $this->inscription;
    }

}