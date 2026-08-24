<?php

require_once "AuthModel.php";
require_once "SessionManager.php";

class AuthController {
    public SessionManager $session;

    public function __construct() {
        $this->session = new SessionManager();
        $this->session->init();
    }

    public function login(): void {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $email = $_POST['email'];
            $mdp = $_POST['mdp'];

            $this->session->set('userConnect', $con);

            if (!empty($con) && $mdp == $con['mdp']) {
                $this->session->set('userConnect', $con);
                header('Location: http://localhost:8000/');
                exit;
            }
        }

        require_once "login.html.php";
    }

    public function logout(): void {
        $this->session->destroy();
        header('Location: http://localhost:8000/login');
        exit;
    }
}









require_once(PATHBASE . "/app/models/Notes.Model.php");
require_once(PATHBASE . "/app/models/Connect.model.php");


function login() : void {
    
    
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        
        $email = $_POST['email'];
        $mdp = $_POST['mdp'];
        
        $con = getConnect($email);
        
        if(!empty($con) && $mdp == $con['mdp']){
            set_session('userConnect', $con);
            
            header('Location: http://localhost:8000/');
            exit;
        }
        
    }
    require_once(PATHBASE . "/app/views/login.html.php");
}

function logout() : void {
    destroy_session();
    header('Location: http://localhost:8000/login');
    exit; 
}