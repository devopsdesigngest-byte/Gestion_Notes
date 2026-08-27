<?php

// namespace App\Core;

// class Request
// {
//     public static function get(string $key, mixed $default = null): mixed
//     {
//         return $_GET[$key] ?? $default;
//     }

//     public static function all(): array
//     {
//         return $_GET;
//     }
// }




// Oui. Si votre objectif est d’enlever complètement $_GET et $_POST du Controller, tout en gardant le formulaire HTML dans la View, il faut déplacer la récupération des paramètres HTTP dans une classe dédiée, par exemple un DTO de requête ou un Request.

// Ton Controller ne doit plus faire :

// $_GET['classe']
// $_GET['statut']
// $_GET['recherche']
// $_GET['page']
// 1. Créer un DTO qui récupère les paramètres

// Par exemple EleveFilterDTO peut avoir une méthode statique qui construit le DTO depuis la requête :

// class InscriptionFilterDTO
// {
//     public function __construct(
//         public readonly ?int $classeId = null,
//         public readonly ?string $status = null,
//         public readonly ?string $search = null
//     ) {}

//     public static function fromRequest(): self
//     {
//         $classe = $_GET['classe'] ?? null;
//         $statut = $_GET['statut'] ?? null;
//         $recherche = $_GET['recherche'] ?? null;

//         return new self(
//             classeId: !empty($classe) ? (int) $classe : null,
//             status: !empty($statut) ? $statut : null,
//             search: !empty($recherche) ? $recherche : null
//         );
//     }
// }

// Mais attention : si le professeur interdit $_GET partout sauf dans la View, alors cette solution ne respecte pas encore sa règle, car le DTO contient $_GET.

// Dans ce cas, il faut une classe Request.

// 2. Créer une classe Request
// class Request
// {
//     public static function query(string $key, mixed $default = null): mixed
//     {
//         return $_GET[$key] ?? $default;
//     }
// }

// Le $_GET est maintenant centralisé dans Request.

// Ton Controller n'a plus besoin de connaître $_GET.

// 3. Ton Controller devient propre
// public static function lister(): void
// {
//     $classesSelectionner = Request::query('classe', '');
//     $statutSelectionne = Request::query('statut', '');

//     $classes = CL::getAllClasse();
//     $status = SI::cases();

//     $classe = Request::query('classe');
//     $statut = Request::query('statut');
//     $recherche = Request::query('recherche');
//     $page = (int) Request::query('page', 1);

//     $classe = !empty($classe) ? (int) $classe : null;
//     $statut = !empty($statut) ? $statut : null;
//     $recherche = !empty($recherche) ? $recherche : null;

//     $pagination = new PDTO($page, 5);
//     $filtre = new IFDTO($classe, $statut, $recherche);

//     $liste = E::getListe($pagination, $filtre);

//     require_once(PATHBASE . "/src/Views/ecole.html.php");
// }

// Mais on peut aller encore plus loin, puisque tu utilises déjà les DTO.

// 4. Le meilleur découpage pour ton architecture

// Le Controller devrait idéalement recevoir directement :

// $pagination = PDTO::fromRequest();
// $filtre = IFDTO::fromRequest();

// Donc :

// public static function lister(): void
// {
//     $classes = CL::getAllClasse();
//     $status = SI::cases();

//     $filtre = IFDTO::fromRequest();
//     $pagination = PDTO::fromRequest();

//     $classesSelectionner = $filtre->classeId;
//     $statutSelectionne = $filtre->status;

//     $liste = E::getListe($pagination, $filtre);

//     require_once(PATHBASE . "/src/Views/ecole.html.php");
// }

// Ainsi le Controller fait essentiellement :

// Request → DTO → Repository → View

// Et non :

// Controller → $_GET → traitement → DTO → Repository

// 5. Pour PaginationDTO

// Tu peux également faire :

// class PaginationDTO
// {
//     public function __construct(
//         public readonly int $page = 1,
//         public readonly int $size = 5
//     ) {}

//     public static function fromRequest(): self
//     {
//         $page = (int) ($_GET['page'] ?? 1);
//         $size = (int) ($_GET['size'] ?? 5);

//         return new self(
//             page: $page > 0 ? $page : 1,
//             size: $size > 0 ? $size : 5
//         );
//     }
// }
// 6. Et InscriptionFilterDTO
// class InscriptionFilterDTO
// {
//     public function __construct(
//         public readonly ?int $classeId = null,
//         public readonly ?string $status = null,
//         public readonly ?string $search = null
//     ) {}

//     public static function fromRequest(): self
//     {
//         $classe = $_GET['classe'] ?? null;
//         $statut = $_GET['statut'] ?? null;
//         $recherche = $_GET['recherche'] ?? null;

//         return new self(
//             classeId: !empty($classe) ? (int) $classe : null,
//             status: !empty($statut) ? $statut : null,
//             search: !empty($recherche) ? $recherche : null
//         );
//     }
// }

// Donc ton appel final devient simplement :

// $pagination = PDTO::fromRequest();
// $filtre = IFDTO::fromRequest();

// $liste = E::getListe($pagination, $filtre);

// Point important : si ton professeur dit précisément « aucun $_GET / $_POST dans le Controller », cette architecture est adaptée. Le $_GET existe toujours techniquement, mais il est encapsulé dans une couche dédiée, et le Controller travaille uniquement avec des objets DTO.

// Et le GET dans :

// <form method="GET">

// reste parfaitement normal : le formulaire HTML est justement l'endroit où le navigateur indique la méthode HTTP.

// Request

// ou et quoi faire exactement

// Oui. Si l'objectif du professeur est de ne plus voir $_GET / $_POST dans le Controller, alors il faut mettre la récupération des paramètres HTTP dans une classe Request.

// L'idée devient :

// View → Request → Controller → DTO → Repository → BDD

// Le Controller ne connaît plus $_GET ni $_POST.

// 1. Crée Request.php

// Par exemple :

// src/Core/Request.php


// namespace App\Core;

// class Request
// {
//     public static function get(string $key, mixed $default = null): mixed
//     {
//         return $_GET[$key] ?? $default;
//     }

//     public static function all(): array
//     {
//         return $_GET;
//     }
// }

// Ici, le seul endroit où $_GET existe est Request.

// 2. Dans ton Controller, utilise Request

// Tu ajoutes :

// use App\Core\Request;

// Puis tu remplaces tout ceci :

// $_GET['classe']
// $_GET['statut']
// $_GET['recherche']
// $_GET['page']

// par :

// Request::get('classe')
// Request::get('statut')
// Request::get('recherche')
// Request::get('page')

// Mais on peut faire encore mieux avec tes DTO.


// namespace App\Controller;

// use App\Model\Repository\ClasseRepository as CL;
// use App\Model\Entity\StatutInscription as SI;
// use App\Model\Repository\EleveRepository as E;
// use App\Model\DTO\PaginationDTO as PDTO;
// use App\Model\DTO\InscriptionFilterDTO as IFDTO;
// use App\Core\Request;

// class EleveController
// {
//     public static function lister(): void
//     {
//         $classes = CL::getAllClasse();

//         $status = SI::cases();

//         $classe = !empty(Request::get('classe'))
//             ? (int) Request::get('classe')
//             : null;

//         $statut = !empty(Request::get('statut'))
//             ? Request::get('statut')
//             : null;

//         $recherche = !empty(Request::get('recherche'))
//             ? Request::get('recherche')
//             : null;

//         $page = (int) Request::get('page', 1);

//         $pagination = new PDTO($page, 5);

//         $filtre = new IFDTO(
//             $classe,
//             $statut,
//             $recherche
//         );

//         $liste = E::getListe($pagination, $filtre);

//         $classesSelectionner = $classe;
//         $statutSelectionne = $statut;

//         require_once PATHBASE . "/src/Views/ecole.html.php";
//     }
// }
// 3. Encore mieux : faire les conversions dans Request

// Ton Controller contient encore beaucoup de traitement :

// !empty(...)
// (int) ...

// On peut créer des méthodes spécialisées :

// Request::int('page', 1)
// Request::int('classe')
// Request::string('statut')
// Request::string('recherche')

// Ainsi le Controller devient beaucoup plus propre.

// Par exemple :


// namespace App\Core;

// class Request
// {
//     public static function get(string $key, mixed $default = null): mixed
//     {
//         return $_GET[$key] ?? $default;
//     }

//     public static function int(string $key, ?int $default = null): ?int
//     {
//         $value = self::get($key);

//         if ($value === null || $value === '') {
//             return $default;
//         }

//         return (int) $value;
//     }

//     public static function string(string $key, ?string $default = null): ?string
//     {
//         $value = self::get($key);

//         if ($value === null || $value === '') {
//             return $default;
//         }

//         return (string) $value;
//     }
// }

// Et ton Controller devient :

// $classe = Request::int('classe');
// $statut = Request::string('statut');
// $recherche = Request::string('recherche');
// $page = Request::int('page', 1);
// 4. Le résultat final

// Ton architecture sera :

// Navigateur
//     ↓
// GET /lister?page=2&classe=3&statut=EN ATTENTE
//     ↓
// Request
//     ↓
// Controller
//     ↓
// PaginationDTO
// InscriptionFilterDTO
//     ↓
// EleveRepository
//     ↓
// PostgreSQL

// Et surtout :

// ❌ Controller
// $_GET
// $_POST

// ✅ Controller
// Request::get()
// Request::int()
// Request::string()

// Attention : dans ta View, garder un formulaire HTML avec method="GET" est parfaitement normal. Le navigateur doit bien envoyer les paramètres HTTP. Ce que ton professeur veut éviter, c'est que le Controller manipule directement $_GET / $_POST.

// non il ne veut plus voi $_GET soit simple et bref

// Oui. Si le prof ne veut voir $_GET nulle part, même dans Request, alors ne crée pas une classe qui contient $_GET.

// Le plus simple : le Router récupère les paramètres et les transmet au Controller.

// 1. Router

// Ton Router récupère la query string :

// $params = $_GET;

// ⚠️ Mais si le prof interdit aussi $_GET dans le Router, utilise :

// $params = parse_url($_SERVER['REQUEST_URI'], PHP_URL_QUERY);
// parse_str($params ?? '', $params);

// Puis :

// $controller::lister($params);
// 2. Controller
// public static function lister(array $params): void
// {
//     $classe = !empty($params['classe']) ? (int)$params['classe'] : null;
//     $statut = !empty($params['statut']) ? $params['statut'] : null;
//     $recherche = !empty($params['recherche']) ? $params['recherche'] : null;
//     $page = (int)($params['page'] ?? 1);

//     $pagination = new PDTO($page, 5);
//     $filtre = new IFDTO($classe, $statut, $recherche);

//     $liste = E::getListe($pagination, $filtre);
// }

// Donc :

// View
//   ↓
// Router récupère les paramètres
//   ↓
// Controller reçoit array $params
//   ↓
// DTO
//   ↓
// Repository

// Le Controller ne contient plus $_GET ni $_POST.