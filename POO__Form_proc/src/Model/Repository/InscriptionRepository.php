<?php
require_once dirname(__DIR__, 2) . "/Core/Database.php";
require_once dirname(__DIR__) . "/Entity/Inscription.php";
require_once dirname(__DIR__) . "/DTO/InscriptionFormDTO.php";
require_once (__DIR__) . "/ClasseRepository.php";

class InscriptionRepository
{
    public static function save(InscriptionFormDTO $dto, int $utilisateurId, int $anneeScolaireId): int
    {
        $responsableId = Database::executeUpdate(
            "INSERT INTO responsables (prenom, nom, numero, adresse) VALUES (:prenom, :nom, :numero, :adresse)",
            [
                'prenom' => $dto->nomResponsable,
                'nom' => '',
                'numero' => $dto->telephone,
                'adresse' => $dto->adresse,
            ]
        );

        $matricule = 'MAT' . uniqid();
        $eleveId = Database::executeUpdate(
            "INSERT INTO eleves (nom_complet, matricule, responsable_id, dtaNaiss) VALUES (:nom_complet, :matricule, :responsable_id, :dtaNaiss)",
            [
                'nom_complet' => trim($dto->nom . ' ' . $dto->prenom),
                'matricule' => $matricule,
                'responsable_id' => $responsableId,
                'dtaNaiss' => $dto->dateNaissance,
            ]
        );

        $inscriptionId = Database::executeUpdate(
            "INSERT INTO inscriptions (status, eleve_id, classe_id, annee_scolaire_id, utilisateur_id)
             VALUES ('EN ATTENTE', :eleve_id, :classe_id, :annee_scolaire_id, :utilisateur_id)",
            [
                'eleve_id' => $eleveId,
                'classe_id' => $dto->classeId,
                'annee_scolaire_id' => $anneeScolaireId,
                'utilisateur_id' => $utilisateurId,
            ]
        );

        return (int) $inscriptionId;
    }
}