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