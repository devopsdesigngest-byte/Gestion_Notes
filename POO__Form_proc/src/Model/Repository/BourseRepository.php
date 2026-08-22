<?php
require_once dirname(__DIR__, 2) . "/Core/Database.php";

class BourseRepository
{
    public static function save(int $inscriptionId, string $type): void
    {
        $sql = "INSERT INTO bourses (inscription_id, type) VALUES (:inscription_id, :type)";

        Database::executeUpdate($sql, [
            'inscription_id' => $inscriptionId,
            'type' => $type,
        ]);
    }
}
