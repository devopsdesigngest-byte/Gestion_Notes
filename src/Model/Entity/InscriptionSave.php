<?php
namespace App\Model;

class InscriptionSave
{
    public function __construct(
        public int $etape,
        public string $active,
        public array $classes,
        public ?string $classeSelectionner,
        public array $errors,
        public string $errorMessage,
        public mixed $eleve,
        public mixed $classe,
        public mixed $responsable,
        public mixed $bourse,
        public mixed $document
    ) {
    }
}