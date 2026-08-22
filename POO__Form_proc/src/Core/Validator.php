<?php

require_once dirname(__DIR__) . "/Model/DTO/InscriptionFormDTO.php";

class Validator
{
    public static function validateStep(int $step, InscriptionFormDTO $dto): array
    {
        return match ($step) {
            1 => self::validateEleve($dto),
            2 => self::validateResponsable($dto),
            default => [],
        };
    }

    private static function validateEleve(InscriptionFormDTO $dto): array
    {
        $errors = [];

        if ($dto->prenom === '' || $dto->nom === '') {
            $errors[] = "Le prénom et le nom de l'élève sont obligatoires.";
        }

        if (!$dto->dateNaissance) {
            $errors[] = "La date de naissance est obligatoire.";
        }

        if (!$dto->etablissementId || !$dto->niveauId) {
            $errors[] = "L'établissement et le niveau sont obligatoires.";
        }

        return $errors;
    }

    private static function validateResponsable(InscriptionFormDTO $dto): array
    {
        $errors = [];

        if ($dto->nomResponsable === '') {
            $errors[] = "Le nom du responsable est obligatoire.";
        }

        if ($dto->telephone === '') {
            $errors[] = "Le téléphone du responsable est obligatoire.";
        }

        return $errors;
    }
}
