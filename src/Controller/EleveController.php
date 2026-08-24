<?php

require_once dirname(__DIR__) . "/Core/Debug.php";
require_once dirname(__DIR__) . "/Model/Repository/InscriptionRepository.php";
require_once dirname(__DIR__) . "/Model/Repository/ClasseRepository.php";
require_once dirname(__DIR__) . "/Model/Repository/StatutRepository.php";

class EleveController
{
    public static function ecole(): void
    {
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $search = $_GET['search'] ?? null;

        $classeId = !empty($_GET['classe']) ? (int) $_GET['classe'] : null;
        $statusFilter = !empty($_GET['status']) ? $_GET['status'] : null;

        $annee_debut = 2026; $annee_fin = 2027;

        $data = InscriptionRepository::getAllInscriptionsAndEleves(
            annee_debut: $annee_debut,
            annee_fin: $annee_fin,
            page: $page,
            size: 5,
            classeId: $classeId,
            status: $statusFilter,
            search: $search
        );

        $eleves = $data['data'];
        $pagination = $data['pagination'];

        $allClasse = ClasseRepository::getAllClasse();
        $allStatus = StatutRepository::getAllStatut();

        require_once dirname(__DIR__) . "/views/ecole.html.php";
    }
}

// require_once dirname(__DIR__). "/Core/Debug.php";
// require_once dirname(__DIR__). "/Model/Repository/InscriptionRepository.php";

// class EleveController {
//     public static function ecole() : void {
//         $eleves = InscriptionRepository::getAllInscriptionsAndEleves(3);
//         Debug::dd($eleves);
//         require_once dirname(__DIR__). "/views/ecole.html.php";
//     }
// }








require_once dirname(__DIR__) . "/Core/Debug.php";
require_once dirname(__DIR__) . "/Model/Repository/InscriptionRepository.php";
require_once dirname(__DIR__) . "/Model/Repository/ClasseRepository.php";
require_once dirname(__DIR__) . "/Model/Repository/StatutRepository.php";

class EleveController
{
    public static function ecole(): void
    {
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $search = $_GET['search'] ?? null;

        $classeId = !empty($_GET['classe']) ? (int) $_GET['classe'] : null;
        $statusFilter = !empty($_GET['status']) ? $_GET['status'] : null;

        $annee_debut = 2026; $annee_fin = 2027;

        $data = InscriptionRepository::getAllInscriptionsAndEleves(
            annee_debut: $annee_debut,
            annee_fin: $annee_fin,
            page: $page,
            size: 5,
            classeId: $classeId,
            status: $statusFilter,
            search: $search
        );

        $eleves = $data['data'];
        $pagination = $data['pagination'];

        $allClasse = ClasseRepository::getAllClasse();
        $allStatus = StatutRepository::getAllStatut();

        require_once dirname(__DIR__) . "/views/ecole.html.php";
    }
}











require_once dirname(__DIR__) . "/Core/Debug.php";
require_once dirname(__DIR__) . "/Core/SessionManager.php";
require_once dirname(__DIR__) . "/Model/Repository/InscriptionRepository.php";
require_once dirname(__DIR__) . "/Model/Repository/ClasseRepository.php";
require_once dirname(__DIR__) . "/Model/Repository/StatutRepository.php";
require_once dirname(__DIR__) . "/Model/Repository/UtilisateurRepository.php";
require_once dirname(__DIR__) . "/Model/DTO/PaginationDTO.php";
require_once dirname(__DIR__) . "/Model/DTO/InscriptionFilterDTO.php";

class EleveController
{
    private const UTILISATEUR_ID = 1;

    public static function ecole(): void
    {
        SessionManager::init();

        $page = max(1, (int) ($_GET['page'] ?? 1));
        $search = $_GET['search'] ?? null;

        $classeId = !empty($_GET['classe']) ? (int) $_GET['classe'] : null;
        $statusFilter = !empty($_GET['status']) ? $_GET['status'] : null;

        $annee_debut = SessionManager::get('annee_debut', 2026);
        $annee_fin = SessionManager::get('annee_fin', 2027);
        SessionManager::set('annee_debut', $annee_debut);
        SessionManager::set('annee_fin', $annee_fin);

        $pagination = new PaginationDTO(page: $page, size: 5);
        $filter = new InscriptionFilterDTO(classeId: $classeId, status: $statusFilter, search: $search);

        $data = InscriptionRepository::getAllInscriptionsAndEleves(
            pagination: $pagination,
            filter: $filter,
            annee_debut: $annee_debut,
            annee_fin: $annee_fin
        );

        $eleves = $data['data'];
        $pagination = $data['pagination'];

        $allClasse = ClasseRepository::getAllClasse();
        $allStatus = StatutRepository::getAllStatut();

        $utilisateurConnecte = UtilisateurRepository::findById(self::UTILISATEUR_ID);

        require_once dirname(__DIR__) . "/views/ecole.html.php";
    }
}
