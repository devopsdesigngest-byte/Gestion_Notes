<?php
// require_once (__DIR__) . "/Controllers/Eleve.php";
require_once __DIR__ . '/vendor/autoload.php';


use App\Controllers\Eleve as EleveController ;

EleveController::save();
EleveController::liste();
