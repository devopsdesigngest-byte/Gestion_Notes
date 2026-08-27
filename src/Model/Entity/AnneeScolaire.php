<?php
namespace App\Model\Entity;

class AnneeScolaire
{

    private ?int $id;
    private ?string $annee;
    private ?int $estActif;

    public function __construct(?int $id, ?string $annee, ?int $estActif)
    {
        $this->id = $id;
        $this->annee = $annee;
        $this->estActif = $estActif;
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

    // public function getAnnee(): ?string
    // {
    //     return $this->annee;
    // }
    // public function setAnnee(?string $annee): void
    // {
    //     $this->annee = $annee;
    // }

    // public function getEstActif(): ?int
    // {
    //     return $this->estActif;
    // }
    // public function setEstActif(?int $estActif): void
    // {
    //     $this->estActif = $estActif;
    // }



    public static function toEntity(\stdClass $obj): self
    {
        return new self(id: $obj->annee_scolaire, annee: $obj->annee, estActif: $obj->estactif);
    }

}
