<?php

namespace App\Model\DTO;

class DocumentDTO
{
    public function __construct(
        public readonly string $extrait_naissance,
        public readonly string $certificat_medical,
        public readonly string $bulletin,
        public readonly string $photo_identite
    ) {
    }
}