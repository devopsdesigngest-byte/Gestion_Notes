<?php
namespace App\Model\DTO;
class ResponsableDTO {
    public function __construct(
        public readonly string $nomresponsable, 
        public readonly string $telephone, 
        public readonly string $email, 
        public readonly string $adresse){

    }
} 