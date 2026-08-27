<?php
namespace App\Model\Repository;
use App\Core\Debug as DD;
use App\Core\Database as db;
use App\Model\Entity\Classe as CL;
class ClasseRepository {

    public static function getAllClasse() : array {
        $sql = "SELECT c.id AS classe, c.nom_niveau FROM classes c;";
        $datas = db::query($sql, false);
        
        $resultats = array_map(function($data) {
            return CL::toEntity($data);
        }, $datas);

        return $resultats;
    }
}