<?php
require_once dirname(__DIR__) . "/Entity/Classe.php";
require_once dirname(__DIR__, 2) . "/Core/Database.php";

class ClasseRepository
{
    public static function getAllClasse()
    {
        $sql = "SELECT
                    c.id AS classe,
                    c.nom_niveau,
                    e.id AS etablissement,
                    e.nom AS nometablissement
                FROM classes c
                INNER JOIN etablissements e
                    ON e.id = c.etablissement_id";
        $datas = Database::query($sql, false);

        $resultats = [];
        foreach ($datas as $data) {
            $resultats[] = Classe::toEntity($data);
        }

        return $resultats;
    }
}