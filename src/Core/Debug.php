<?php 

require_once dirname(__DIR__, 2) . "/Database.php";
require_once dirname(__DIR__, 2) . "/Model/Entity/Client.php";

class Debug {
    public static function dump (mixed $data) : void {
        echo "<pre>";
            var_dump($data);
        echo "<pre>";
    }

    public static function dd (mixed $data) : void {
        dump($data);
        die;
    }

    // mes tests apres
}
