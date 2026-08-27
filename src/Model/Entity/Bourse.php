<?php

namespace App\Model\Entity;

class Bourse
{
    private ?int $id;
    private float $montant;
    private Inscription $inscription;

    public function __construct(
        float $montant,
        Inscription $inscription,
        ?int $id = null
    ) {
        $this->id = $id;
        $this->montant = $montant;
        $this->inscription = $inscription;
    }

    // public function getId(): ?int
    // {
    //     return $this->id;
    // }

    // public function getMontant(): float
    // {
    //     return $this->montant;
    // }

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

    // public function getInscription(): Inscription
    // {
    //     return $this->inscription;
    // }
}