<?php
namespace App\Model\Entity;
use stdClass;
class Etablissement
{

    private ?int $id;
    private ?string $nom;

    public function __construct(?int $id, ?string $nom)
    {
        $this->id = $id;
        $this->nom = $nom;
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

    // public function getNom(): ?string
    // {
    //     return $this->nom;
    // }
    // public function setNom(?string $nom): void
    // {
    //     $this->nom = $nom;
    // }

    public static function toEntity(stdClass $obj): Etablissement
    {
        return new Etablissement(id: $obj->etablissement, nom: $obj->nometablissement);
    }


}
