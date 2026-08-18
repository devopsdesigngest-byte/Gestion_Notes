<?php

class Inscription {
    
    private ?int $id;
    private DateTime $date_inscription;

    private Eleve $eleve;
    private Classe $classe;
    private AnneeScolaire $annee_scolaire;
    private Status $status;
    private Etablissement $etablissement;
    private Responsable $responsable;
    private Transfert $transfert;


    public function __construct(?int $id, DateTime $date_inscription, Eleve $eleve, Classe $classe, AnneeScolaire $annee_scolaire, Status $status, Etablissement $etablissement, Responsable $responsable, Transfert $transfert) {
        $this->id = $id;
        $this->date_inscription = $date_inscription;
        $this->eleve = $eleve;
        $this->classe = $classe;
        $this->annee_scolaire = $annee_scolaire;
        $this->status = $status;
        $this->etablissement = $etablissement;
        $this->responsable = $responsable;
        $this->transfert = $transfert;
    }

    public function getId(): ?int {
        return $this->id;
    }
    public function setId(int $id): void {
        if($id > 0)
            $this->id = $id;
    }

    public function getDataInscription(): string {
        return $this->date_inscription;
    }
    public function setDataInscription(string $date_inscription): void {
        $this->date_inscription = $date_inscription;
    }

    public function getEleve(): Eleve {
        return $this->eleve;
    }
    public function setEleve(string $eleve): void {
        $this->eleve = $eleve;
    }

    public function getClasse(): Classe {
        return $this->classe;
    }
    public function setClasse(string $classe): void {
        $this->classe = $classe;
    }

    public function getAnneeScolaire(): AnneeScolaire {
        return $this->annee_scolaire;
    }
    public function setAnneeScolaire(string $annee_scolaire): void {
        $this->annee_scolaire = $annee_scolaire;
    }

    public function getStatus(): Status {
        return $this->status;
    }
    public function setStatus(string $status): void {
        $this->status = $status;
    }

    public function getEtablissement(): Etablissement {
        return $this->etablissement;
    }
    public function setEtablissement(string $etablissement): void {
        $this->etablissement = $etablissement;
    }

    public function getResponsable(): Responsable {
        return $this->responsable;
    }
    public function setResponsable(string $responsable): void {
        $this->responsable = $responsable;
    }

    public function getTransfert(): Transfert {
        return $this->transfert;
    }
    public function setTransfert(string $transfert): void {
        $this->transfert = $transfert;
    }
}