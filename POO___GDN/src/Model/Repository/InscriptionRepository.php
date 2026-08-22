<?php
require_once dirname(__DIR__, 2) . "/Core/Database.php";
require_once dirname(__DIR__) . "/Entity/Inscription.php";
require_once dirname(__DIR__) . "/DTO/PaginationDTO.php";
require_once dirname(__DIR__) . "/DTO/InscriptionFilterDTO.php";

class InscriptionRepository {

    public static function getAllInscriptionsAndEleves(
        PaginationDTO $pagination,
        InscriptionFilterDTO $filter,
        int $annee_debut = 2026, int $annee_fin = 2027
    ): array {

        $page = $pagination->page;
        $size = $pagination->size;

        $classeId = $filter->classeId;
        $status = $filter->status;
        $search = $filter->search;

        $offset = ($page - 1) * $size;
        $search = $search ? "%$search%" : null;

        $sql = "SELECT
            i.id AS inscription, i.date_inscription, i.status,
            e.id AS eleve, e.nom_complet, e.matricule, e.dtaNaiss,
            r.id AS responsable, r.prenom AS prenomresponsable,
            r.nom AS nomresponsable, r.numero, r.adresse,
            c.id AS classe, c.nom_niveau,
            et.id AS etablissement, et.nom AS nometablissement,
            a.id AS annee_scolaire, a.annee_debut, a.annee_fin, a.estactif,
            u.id AS utilisateur, u.prenom AS prenomUtilisateur,
            u.nom AS nomUtilisateur, u.email, u.mot_de_passe,
            ro.id AS role, ro.libelle AS nom_role,
            COUNT(*) OVER() AS total

        FROM inscriptions i
        JOIN eleves e ON e.id = i.eleve_id
        JOIN responsables r ON r.id = e.responsable_id
        JOIN classes c ON c.id = i.classe_id
        JOIN etablissements et ON et.id = c.etablissement_id
        JOIN annee_scolaires a ON a.id = i.annee_scolaire_id
        JOIN utilisateurs u ON u.id = i.utilisateur_id
        JOIN roles ro ON ro.id = u.role_id

        WHERE a.annee_debut = :annee_debut
        AND a.annee_fin = :annee_fin
        AND (CAST(:classeId AS INTEGER) IS NULL OR c.id = :classeId)
        AND (CAST(:status AS TEXT) IS NULL OR i.status::TEXT = :status)
        AND (
            CAST(:search AS TEXT) IS NULL
            OR e.nom_complet ILIKE :search
            OR e.matricule ILIKE :search
            OR r.nom ILIKE :search
            OR r.prenom ILIKE :search
        )

        ORDER BY i.id DESC
        LIMIT $size OFFSET $offset
    ";

        $datas = Database::executeQuery($sql, [
            'annee_debut' => $annee_debut,
            'annee_fin' => $annee_fin,
            'classeId' => $classeId,
            'status' => $status,
            'search' => $search
        ], false);

        $resultats = array_map (function($data) {
            return Inscription::toEntity($data);
        }, $datas);

        $total = !empty($datas) ? (int) $datas[0]->total : 0;
        return [
            'data' => $resultats,
            'pagination' => [
                'nombreElement' => $total,
                'nombrePage' => (int) ceil($total / $size),
                'size' => $size,
                'currentPage' => $page
            ]
        ];
    }

}
