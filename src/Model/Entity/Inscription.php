<?php
namespace App\Model\Entity;
use DateTime;
class Inscription {
    private ?int $id;
    private ?DateTime $date_inscription;
    private Eleve $eleve;
    private Classe $classe;
    private AnneeScolaire $annee_scolaire;
    private StatutInscription $status;
    private Utilisateur $utilisateur;

    public function __construct(?int $id, ?DateTime $date_inscription, Eleve $eleve, Classe $classe, AnneeScolaire $annee_scolaire, Utilisateur $utilisateur, StatutInscription $status = StatutInscription::EN_ATTENTE)
    {
        $this->id = $id;
        $this->date_inscription = $date_inscription;
        $this->eleve = $eleve;
        $this->classe = $classe;
        $this->annee_scolaire = $annee_scolaire;
        $this->status = $status;
        $this->utilisateur = $utilisateur;
    }



    public function __call($method, $arguments)
    {
        if (str_starts_with($method, 'get')) {
            $propriete = lcfirst(substr($method, 3));
            $propriete = strtolower(
                preg_replace('/([a-z])([A-Z])/', '$1_$2', $propriete)
            );
            return $this->$propriete;
        }
        if (str_starts_with($method, 'set')) {
            $propriete = lcfirst(substr($method, 3));
            $propriete = strtolower(
                preg_replace('/([a-z])([A-Z])/', '$1_$2', $propriete)
            );
            $this->$propriete = $arguments[0];
            return;
        }
    }

    // public function getId(): ?int
    // {
    //     return $this->id;
    // }

    // public function setId(?int $id): void
    // {
    //     if ($id > 0) {
    //         $this->id = $id;
    //     }
    // }

    // public function getDateInscription(): ?DateTime
    // {
    //     return $this->date_inscription;
    // }

    // public function setDateInscription(?DateTime $date_inscription): void
    // {
    //     $this->date_inscription = $date_inscription;
    // }

    // public function getEleve(): Eleve
    // {
    //     return $this->eleve;
    // }

    // public function setEleve(Eleve $eleve): void
    // {
    //     $this->eleve = $eleve;
    // }

    // public function getClasse(): Classe
    // {
    //     return $this->classe;
    // }

    // public function setClasse(Classe $classe): void
    // {
    //     $this->classe = $classe;
    // }

    // public function getAnneeScolaire(): AnneeScolaire
    // {
    //     return $this->annee_scolaire;
    // }

    // public function setAnneeScolaire(AnneeScolaire $annee_scolaire): void
    // {
    //     $this->annee_scolaire = $annee_scolaire;
    // }

    // public function getStatus(): StatutInscription
    // {
    //     return $this->status;
    // }

    // public function setStatus(StatutInscription $status): void
    // {
    //     $this->status = $status;
    // }

    // public function getUtilisateur(): Utilisateur
    // {
    //     return $this->utilisateur;
    // }

    // public function setUtilisateur(Utilisateur $utilisateur): void
    // {
    //     $this->utilisateur = $utilisateur;
    // }

    public static function toEntity(\stdClass $obj): Inscription
    {
        return new Inscription(
            $obj->inscription,
            new DateTime($obj->date_inscription),
            Eleve::toEntity($obj),
            Classe::toEntity($obj),
            AnneeScolaire::toEntity($obj),
            Utilisateur::toEntity($obj),
            StatutInscription::from($obj->status)
        );
    }
}