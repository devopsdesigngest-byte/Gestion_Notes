<?php
namespace App\Model\Repository;
use App\Core\Debug as DD;
use App\Core\Database as db;
use App\Model\Entity\Etablissement as E;
class EtablissementRepository {

    public static function getAllEtablissement() : array {
        $sql = "SELECT e.id AS etablissement, e.nom FROM etablissements e;";
        $datas = db::query($sql, false);
        
        $resultats = array_map(function($data) {
            return E::toEntity($data);
        }, $datas);

        return $resultats;
    }
}