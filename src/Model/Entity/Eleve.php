<?php
namespace App\Model\Entity;
use DateTime;
use stdClass;
class Eleve
{

    private ?int $id;
    private ?string $nom_complet;
    private ?string $matricule;
    private ?DateTime $dtaNaiss;
    private Responsable $responsable;

    private array $inscriptions = [];

    public function __construct(?int $id, ?string $nom_complet, ?string $matricule, Responsable $responsable, ?DateTime $dtaNaiss)
    {
        $this->id = $id;
        $this->nom_complet = $nom_complet;
        $this->matricule = $matricule;
        $this->responsable = $responsable;
        $this->dtaNaiss = $dtaNaiss;
        $this->inscriptions = [];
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

    // public function getNomComplet(): ?string
    // {
    //     return $this->nom_complet;
    // }

    // public function setNomComplet(?string $nom_complet): void
    // {
    //     $this->nom_complet = $nom_complet;
    // }

    // public function getMatricule(): ?string
    // {
    //     return $this->matricule;
    // }

    // public function setMatricule(?string $matricule): void
    // {
    //     $this->matricule = $matricule;
    // }

    // public function getResponsable(): Responsable
    // {
    //     return $this->responsable;
    // }

    // public function setResponsable(Responsable $responsable): void
    // {
    //     $this->responsable = $responsable;
    // }

    // public function getInscriptions(): array
    // {
    //     return $this->inscriptions;
    // }


    // public function getDtaNaiss(): ?DateTime
    // {
    //     return $this->dtaNaiss;
    // }

    // public function setDtaNaiss(?DateTime $dtaNaiss): void
    // {
    //     $this->dtaNaiss = $dtaNaiss;
    // }

    public static function toEntity(stdClass $obj): self
    {
        return new self(id: $obj->eleve, nom_complet: $obj->nom_complet, matricule: $obj->matricule, responsable: Responsable::toEntity($obj), dtaNaiss: new DateTime($obj->dtanaiss));
    }

}