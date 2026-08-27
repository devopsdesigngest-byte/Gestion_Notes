<?php

namespace App\Models\Entities;
use DateTime;

class Eleve
{
    private int $id;
    private string $prenom;
    private string $nom;
    private DateTime $dateNaissance;



    public function getId(): int
    {
        return $this->id ?? 0;
    }

    public function getPrenom(): string
    {
        return $this->prenom;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getDateNaissance(): DateTime
    {
        return $this->dateNaissance;
    }


    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setPrenom(string $prenom): void
    {
        $this->prenom = $prenom;
    }

    public function setNom(string $nom): void
    {
        $this->nom = $nom;
    }

    public function setDateNaissance(DateTime $dateNaissance): void
    {
        $this->dateNaissance = $dateNaissance;
    }

  

 
}
