<?php

require_once dirname(__DIR__, 2) . "/Core/Database.php";

class StatutRepository
{
    public static function getAllStatut(): array
    {
        $sql = "SELECT ROW_NUMBER() OVER (ORDER BY statut) AS id, statut FROM (
                SELECT DISTINCT status AS statut FROM inscriptions) s ORDER BY id";
        return Database::query($sql, false);
    }
}