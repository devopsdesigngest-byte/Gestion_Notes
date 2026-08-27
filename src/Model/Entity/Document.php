<?php

namespace App\Model\Entity;

class Document
{
    private ?int $id;
    private string $type_document;
    private string $nom_fichier;
    private string $chemin_fichier;
    private Inscription $inscription;

    public function __construct(
        string $type_document,
        string $nom_fichier,
        string $chemin_fichier,
        Inscription $inscription,
        ?int $id = null
    ) {
        $this->id = $id;
        $this->type_document = $type_document;
        $this->nom_fichier = $nom_fichier;
        $this->chemin_fichier = $chemin_fichier;
        $this->inscription = $inscription;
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

    // public function getTypeDocument(): string
    // {
    //     return $this->type_document;
    // }

    // public function getNomFichier(): string
    // {
    //     return $this->nom_fichier;
    // }

    // public function getCheminFichier(): string
    // {
    //     return $this->chemin_fichier;
    // }

    // public function getInscription(): Inscription
    // {
    //     return $this->inscription;
    // }
}