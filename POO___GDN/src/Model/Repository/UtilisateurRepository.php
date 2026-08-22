<?php
require_once dirname(__DIR__, 2) . "/Core/Database.php";
require_once dirname(__DIR__) . "/Entity/Utilisateur.php";

class UtilisateurRepository
{
    public static function findById(int $id): ?Utilisateur
    {
        $sql = "SELECT
            u.id AS utilisateur, u.prenom AS prenomUtilisateur,
            u.nom AS nomUtilisateur, u.email, u.mot_de_passe,
            ro.id AS role, ro.libelle AS nom_role
        FROM utilisateurs u
        JOIN roles ro ON ro.id = u.role_id
        WHERE u.id = :id";

        $data = Database::executeQuery($sql, ['id' => $id], false);

        return !empty($data) ? Utilisateur::toEntity($data[0]) : null;
    }
}
