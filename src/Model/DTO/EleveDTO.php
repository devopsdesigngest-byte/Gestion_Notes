<?php
namespace App\Model\DTO;
class EleveDTO{
    public function __construct(
        public readonly string $prenom,
        public readonly string $nom,
        public readonly string $sexe,
        public readonly string $datNaiss,
        public readonly string $lieuNaiss
        ){

    }

}

