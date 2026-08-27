<?php

namespace App\Core;

class Router
{
    private function __construct()
    {
    }

    private static array $routes = [

        '/inscription' => [
            'controller' => 'InscriptionController',
            'action' => 'inscription'
        ],

        '/lister' => [
            'controller' => 'EleveController',
            'action' => 'lister'
        ]

    ];

    public static function versController(): void
    {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        if (!isset(self::$routes[$uri])) {
            http_response_code(404);
            die("Erreur de routage");
        }

        $route = self::$routes[$uri];

        $controller = 'App\\Controller\\' . $route['controller'];
        $action = $route['action'];

        if (!class_exists($controller)) {
            http_response_code(500);
            die("Contrôleur introuvable : " . $controller);
        }

        if (!method_exists($controller, $action)) {
            http_response_code(500);
            die("Action introuvable : " . $action);
        }

        $controller::$action();
    }
}





// namespace App\Core;

// use App\Controller\ALL as A;

// class Router
// {
//     private static array $routes = [
//         '/tiers' => [
//             'controller' => A::class,
//             'action' => 'tiers'
//         ],
//         '/appro' => [
//             'controller' => A::class,
//             'action' => 'appro'
//         ],
//     ];
//     private function __construct()
//     {
//     }
//     public static function router(): void
//     {
//         $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
//         $route = self::$routes[$uri];

//         if ($route == null) {
//             http_response_code(404);
//             die("Page 404 LNO MBOW");
//         }

//         $controller = $route['controller'];
//         $action = $route['action'];

//         $ctr = new $controller();
//         $ctr->$action();
//     }
// }
