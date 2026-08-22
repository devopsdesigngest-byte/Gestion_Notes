<?php

class AnneeScolaire
{

    private ?int $id;
    private int $annee_debut;
    private int $annee_fin;
    private int $estActif;

    public function __construct(?int $id, int $annee_debut, int $annee_fin, int $estActif)
    {
        $this->id = $id;
        $this->annee_debut = $annee_debut;
        $this->annee_fin = $annee_fin;
        $this->estActif = $estActif;
    }

    public function getId(): ?int
    {
        return $this->id;
    }
    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getAnneeDebut(): int
    {
        return $this->annee_debut;
    }
    public function setAnneeDebut(int $annee_debut): void
    {
        $this->annee_debut = $annee_debut;
    }

    public function getAnneeFin(): int
    {
        return $this->annee_fin;
    }
    public function setAnneeFin(int $annee_fin): void
    {
        $this->annee_fin = $annee_fin;
    }
    public function getEstActif(): int
    {
        return $this->estActif;
    }
    public function setEstActif(int $estActif): void
    {
        $this->estActif = $estActif;
    }



    public static function toEntity(stdClass $obj): AnneeScolaire
    {
        return new AnneeScolaire(id: $obj->annee_scolaire, annee_debut: $obj->annee_debut, annee_fin: $obj->annee_fin, estActif: $obj->estactif);
    }

}
