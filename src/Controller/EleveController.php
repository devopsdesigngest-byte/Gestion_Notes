<?php

require_once dirname(__DIR__). "/Core/Debug.php";
require_once dirname(__DIR__). "/Model/Repository/InscriptionRepository.php";
require_once dirname(__DIR__). "/Model/Repository/ClasseRepository.php";
require_once dirname(__DIR__). "/Model/Repository/StatutRepository.php";

class EleveController {
//     public static function ecole() : void {
//         $eleves = InscriptionRepository::getAllInscriptionsAndEleves(3);
// $allClasse = ClasseRepository::getAllClasse();
//         // Debug::dd($eleves);
//         require_once dirname(__DIR__). "/views/ecole.html.php";
//     }

    public static function ecole() : void {

        $page = max(1, (int) ($_GET['page'] ?? 1));

        $resultats = InscriptionRepository::getAllInscriptionsAndEleves($page);

        $eleves = $resultats['data'];
        $pagination = $resultats['pagination'];

        $allClasse = ClasseRepository::getAllClasse();
        $allStatus = StatutRepository::getAllStatut();
        
        


        require_once dirname(__DIR__) . "/views/ecole.html.php";
    }

}



