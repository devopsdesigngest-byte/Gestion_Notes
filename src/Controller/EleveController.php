<?php

require_once dirname(__DIR__). "/Core/Debug.php";
require_once dirname(__DIR__). "/Model/Repository/InscriptionRepository.php";

class EleveController {
    public static function ecole() : void {
        $eleves = InscriptionRepository::getAllInscriptionsAndEleves(3);
        Debug::dd($eleves);
        require_once dirname(__DIR__). "/views/ecole.html.php";
    }
}