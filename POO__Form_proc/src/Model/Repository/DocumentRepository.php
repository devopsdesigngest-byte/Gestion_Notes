<?php
require_once dirname(__DIR__, 2) . "/Core/Database.php";
require_once dirname(__DIR__) . "/Entity/DocumentType.php";

class DocumentRepository
{
    public static function save(int $inscriptionId, DocumentType $type, string $nomOriginal, string $chemin): void
    {
        $sql = "INSERT INTO documents (inscription_id, type, nom_original, chemin)
                VALUES (:inscription_id, :type, :nom_original, :chemin)";

        Database::executeUpdate($sql, [
            'inscription_id' => $inscriptionId,
            'type' => $type->value,
            'nom_original' => $nomOriginal,
            'chemin' => $chemin,
        ]);
    }
}
