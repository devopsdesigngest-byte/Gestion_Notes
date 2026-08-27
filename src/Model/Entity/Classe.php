<?php

namespace App\Model\Entity;

class Classe
{
    private ?int $id;
    private ?string $nom_niveau;
    private Etablissement $etablissement;

    public function __construct(
        ?int $id,
        ?string $nom_niveau,
        Etablissement $etablissement
    ) {
        $this->id = $id;
        $this->nom_niveau = $nom_niveau;
        $this->etablissement = $etablissement;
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
    //     $this->id = $id;
    // }

    // public function getNomNiveau(): ?string
    // {
    //     return $this->nom_niveau;
    // }
    // public function setNomNiveau(?string $nom_niveau): void
    // {
    //     $this->nom_niveau = $nom_niveau;
    // }

    // public function getEtablissement(): Etablissement
    // {
    //     return $this->etablissement;
    // }
    // public function setEtablissement(Etablissement $etablissement): void
    // {
    //     $this->etablissement = $etablissement;
    // }

    public static function toEntity(\stdClass $obj): Classe
    {
        return new Classe(
            id: $obj->classe,
            nom_niveau: $obj->nom_niveau,
            etablissement: Etablissement::toEntity($obj)
        );
    }
}
