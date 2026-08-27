<?php
namespace App\Model\DTO;
class ClasseDTO{
    public function __construct(
        public readonly string $etablissement,
        public readonly string $niveau,
        public readonly string $classe
        ){

    }

}

