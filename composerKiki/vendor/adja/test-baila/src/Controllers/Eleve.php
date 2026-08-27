<?php

// require_once dirname(__DIR__) . "/Models/Entities/Eleve.php";
// require_once dirname(__DIR__) . "/Models/Repositories/Eleve.php";

namespace App\Controllers;

use App\Models\Entities\Eleve as EleveEntity;
use App\Models\Repositories\Eleve as RepoEleve;
use DateTime;

class Eleve{

    private function __construct() {}

    public static function liste():void{

        $eleves = RepoEleve::selectAll();
        var_dump($eleves);
    }

    public static function save():void{
        $eleve = new EleveEntity();
        
        $eleve->setId(1);
        $eleve->setNom("kiki");
        $eleve->setPrenom("Ndour");
        $eleve->setDateNaissance(new DateTime("05/04/1996"));
   
        RepoEleve::insert($eleve);
    }
}
