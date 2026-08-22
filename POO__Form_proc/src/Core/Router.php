<?php
require_once dirname(__DIR__) . "/Controller/InscriptionController.php";

class Router
{
    private array $routes = [];
    private function __construct()
    {
        $this->routes = [
            '/' => [
                'controller' => 'InscriptionController',
                'action' => 'Inscrire'
            ]
        ];
    }
    public static function redirection(): void
    {
        $router = new self();
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $controllerClass = $router->routes[$uri]['controller'];
        $action = $router->routes[$uri]['action'];
        $controllerClass::$action();
    }
}