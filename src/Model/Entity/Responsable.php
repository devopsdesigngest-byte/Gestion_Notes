<?php
namespace App\Model\Entity;

class Responsable
{

    private ?int $id;
    private ?string $prenom;
    private ?string $nom;
    private ?string $numero;
    private ?string $adresse;


    public function __construct(?int $id, ?string $prenom, ?string $nom, ?string $numero, ?string $adresse)
    {
        $this->id = $id;
        $this->prenom = $prenom;
        $this->nom = $nom;
        $this->numero = $numero;
        $this->adresse = $adresse;
    }

    public function __call($method, $arguments)
    {
        if (str_starts_with($method, 'get')) {
            $propriete = lcfirst(substr($method, 3));
            return $this->$propriete;
        }
        if (str_starts_with($method, 'set')) {
            $propriete = lcfirst(substr($method, 3));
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
    //     $this->id = $id;
    // }

    // public function getPrenom(): ?string
    // {
    //     return $this->prenom;
    // }

    // public function setPrenom(?string $prenom): void
    // {
    //     $this->prenom = $prenom;
    // }

    // public function getNom(): ?string
    // {
    //     return $this->nom;
    // }

    // public function setNom(?string $nom): void
    // {
    //     $this->nom = $nom;
    // }

    // public function getNumero(): ?string
    // {
    //     return $this->numero;
    // }

    // public function setNumero(?string $numero): void
    // {
    //     $this->numero = $numero;
    // }

    // public function getAdresse(): ?string
    // {
    //     return $this->adresse;
    // }

    // public function setAdresse(?string $adresse): void
    // {
    //     $this->adresse = $adresse;
    // }

    public static function toEntity(\stdClass $obj): Responsable
    {
        return new Responsable(id: $obj->responsable, prenom: $obj->prenomresponsable, nom: $obj->nomresponsable, numero: $obj->numero, adresse: $obj->adresse);
    }

}