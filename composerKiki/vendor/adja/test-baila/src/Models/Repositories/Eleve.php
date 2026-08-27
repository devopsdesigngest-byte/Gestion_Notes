<?php
// require_once dirname(__DIR__) . "/Entities/Eleve.php";
namespace App\Models\Repositories;

use App\Models\Entities\Eleve as EleveEntity;

class Eleve
{
    public static array $eleves = [];

    private function __construct() {}

    public static function insert(EleveEntity $eleve): void
    {
        self::$eleves[] = $eleve;
    }

    public static function selectAll(): array
    {
        return self::$eleves;
    }

    public static function selectById(int $id): ?EleveEntity
    {
        $result = array_filter( self::$eleves,function (EleveEntity $eleve) use ($id) {
                return $eleve->getId() == $id;
            }
        );

        return !empty($result) ? $result[0] : null;
    }
}
