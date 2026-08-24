<?php
require_once dirname(__DIR__, 2) . "/Core/Database.php";

class BourseRepository
{
    public static function save(int $inscriptionId, string $type): void
    {
        $sql = "INSERT INTO bourses (inscription_id, type) VALUES (:inscription_id, :type)";

        Database::executeUpdate($sql, [
            'inscription_id' => $inscriptionId,
            'type' => $type,
        ]);
    }
}


<?php
require_once dirname(__DIR__) . "/Entity/Classe.php";
require_once dirname(__DIR__, 2) . "/Core/Database.php";

class ClasseRepository
{
    public static function getAllClasse()
    {
        $sql = "SELECT
                    c.id AS classe,
                    c.nom_niveau,
                    e.id AS etablissement,
                    e.nom AS nometablissement
                FROM classes c
                INNER JOIN etablissements e
                    ON e.id = c.etablissement_id";
        $datas = Database::query($sql, false);

        $resultats = [];
        foreach ($datas as $data) {
            $resultats[] = Classe::toEntity($data);
        }

        return $resultats;
    }
}


<?php
require_once dirname(__DIR__) . "/Entity/Classe.php";
require_once dirname(__DIR__, 2) . "/Core/Database.php";

class ClasseRepository
{
    public static function getAllClasse()
    {
        $sql = "SELECT
                    c.id AS classe,
                    c.nom_niveau,
                    e.id AS etablissement,
                    e.nom AS nometablissement
                FROM classes c
                INNER JOIN etablissements e
                    ON e.id = c.etablissement_id";
        $datas = Database::query($sql, false);

        $resultats = [];
        foreach ($datas as $data) {
            $resultats[] = Classe::toEntity($data);
        }

        return $resultats;
    }
}


<?php
require_once dirname(__DIR__, 2) . "/Core/Database.php";
require_once dirname(__DIR__) . "/Entity/DocumentType.php";

class DocumentRepository
{
    public static function save(int $inscriptionId, DocumentType $type, string $nomOriginal, string $chemin): void
    {
        $sql = "INSERT INTO documents (inscription_id, type, nom_original, chemin)
                VALUES (:inscription_id, :type, :nom_original, :chemin)";

        Database::executeUpdate($sql, [
            'inscription_id' => $inscriptionId,
            'type' => $type->value,
            'nom_original' => $nomOriginal,
            'chemin' => $chemin,
        ]);
    }
}


<?php 

require_once dirname(__DIR__) . "/../Core/Database.php";
require_once dirname(__DIR__) . "/Entity/Client.php";

class ClientRepository {

    public static function getAllClient(): array {
        $sql = "SELECT * FROM clients";
        $lignes = Database::query($sql, false);

        $clients = [];

        foreach ($lignes as $ligne) {
            $clients[] = new Client($ligne['id'], $ligne['nom'], $ligne['prenom'], $ligne['email'], $ligne['numero_telephone'], $ligne['limite_credit']);
        }

        return $clients; 
    }

    public static function saveClient(string $nom, string $prenom, string $email, string $numero_telephone, float $limite_credit): int {
        $sql = "INSERT INTO clients(nom, prenom, email, numero_telephone, limite_credit)
            VALUES (:nom, :prenom, :email, :numero_telephone, :limite_credit)";

        return Database::executeUpdate($sql, [
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':email' => $email,
            ':numero_telephone' => $numero_telephone,
            ':limite_credit' => $limite_credit
        ]);
    }

    public static function getNombreClient(): int {
        $sql = "SELECT COUNT(*) AS nombre FROM clients";
        $ligne = Database::query($sql);

        return (int) $ligne['nombre'];
    }
}


<?php
require_once dirname(__DIR__, 2) . "/Core/Database.php";
require_once dirname(__DIR__) . "/Entity/Inscription.php";

class InscriptionRepository {

    public static function getAllInscriptionsAndEleves(
        int $annee_debut = 2026, int $annee_fin = 2027,
        int $page = 1, int $size = 5,
        ?int $classeId = null, ?string $status = null, ?string $search = null
    ): array {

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

        // $resultats = [];
        // foreach ($datas as $data) {
        //     $resultats[] = Inscription::toEntity($data);
        // }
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




<?php
require_once dirname(__DIR__, 2) . "/Core/Database.php";
require_once dirname(__DIR__) . "/Entity/Inscription.php";

class InscriptionRepository
{

    public static function getAllInscriptionsAndEleves(
        int $annee_debut = 2026,
        int $annee_fin = 2027,
        int $page = 1,
        int $size = 5,
        ?int $classeId = null,
        ?string $status = null,
        ?string $search = null
    ): array {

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


        $resultats = [];

        foreach ($datas as $data) {
            $resultats[] = Inscription::toEntity($data);
        }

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


<?php
require_once dirname(__DIR__, 2) . "/Core/Database.php";
require_once dirname(__DIR__) . "/Entity/Inscription.php";
require_once dirname(__DIR__) . "/DTO/InscriptionFormDTO.php";
require_once (__DIR__) . "/ClasseRepository.php";

class InscriptionRepository
{
    public static function save(InscriptionFormDTO $dto, int $utilisateurId, int $anneeScolaireId): int
    {
        $responsableId = Database::executeUpdate(
            "INSERT INTO responsables (prenom, nom, numero, adresse) VALUES (:prenom, :nom, :numero, :adresse)",
            [
                'prenom' => $dto->nomResponsable,
                'nom' => '',
                'numero' => $dto->telephone,
                'adresse' => $dto->adresse,
            ]
        );

        $matricule = 'MAT' . uniqid();
        $eleveId = Database::executeUpdate(
            "INSERT INTO eleves (nom_complet, matricule, responsable_id, dtaNaiss) VALUES (:nom_complet, :matricule, :responsable_id, :dtaNaiss)",
            [
                'nom_complet' => trim($dto->nom . ' ' . $dto->prenom),
                'matricule' => $matricule,
                'responsable_id' => $responsableId,
                'dtaNaiss' => $dto->dateNaissance,
            ]
        );

        $inscriptionId = Database::executeUpdate(
            "INSERT INTO inscriptions (status, eleve_id, classe_id, annee_scolaire_id, utilisateur_id)
             VALUES ('EN ATTENTE', :eleve_id, :classe_id, :annee_scolaire_id, :utilisateur_id)",
            [
                'eleve_id' => $eleveId,
                'classe_id' => $dto->classeId,
                'annee_scolaire_id' => $anneeScolaireId,
                'utilisateur_id' => $utilisateurId,
            ]
        );

        return (int) $inscriptionId;
    }
}


<?php

require_once dirname(__DIR__, 2) . "/Core/Database.php";

class StatutRepository
{
    public static function getAllStatut(): array
    {
        $sql = "SELECT ROW_NUMBER() OVER (ORDER BY statut) AS id, statut FROM (
                SELECT DISTINCT status AS statut FROM inscriptions) s ORDER BY id";
        return Database::query($sql, false);
    }
}


<?php

require_once dirname(__DIR__, 2) . "/Core/Database.php";

class StatutRepository
{
    public static function getAllStatut(): array
    {
        $sql = "SELECT ROW_NUMBER() OVER (ORDER BY statut) AS id, statut FROM (
                SELECT DISTINCT status AS statut FROM inscriptions) s ORDER BY id";
        return Database::query($sql, false);
    }
}

<?php

require_once dirname(__DIR__, 2) . "/Core/Database.php";

class StatutRepository
{
    public static function getAllStatut(): array
    {
        $sql = "SELECT ROW_NUMBER() OVER (ORDER BY statut) AS id, statut FROM (
                SELECT DISTINCT status AS statut FROM inscriptions) s ORDER BY id";
        return Database::query($sql, false);
    }
}

<?php
require_once dirname(__DIR__, 2) . "/Core/Database.php";
require_once dirname(__DIR__) . "/Entity/Utilisateur.php";

class UtilisateurRepository
{
    public static function findById(int $id): ?Utilisateur
    {
        $sql = "SELECT
            u.id AS utilisateur, u.prenom AS prenomUtilisateur,
            u.nom AS nomUtilisateur, u.email, u.mot_de_passe,
            ro.id AS role, ro.libelle AS nom_role
        FROM utilisateurs u
        JOIN roles ro ON ro.id = u.role_id
        WHERE u.id = :id";

        $data = Database::executeQuery($sql, ['id' => $id], false);

        return !empty($data) ? Utilisateur::toEntity($data[0]) : null;
    }
}







class PeriodeModel {
    public function getAllPeriode():array{
        $pdo =connexionDB();
        $sql = "SELECT * FROM periode";
        return query($pdo,$sql,false);
        $pdo = null;
    }
}

class PeriodeModel {
    public function getAllPeriode():array{
        $pdo =connexionDB();
        $sql = "SELECT * FROM periode";
        return query($pdo,$sql,false);
        $pdo = null;
    }
}

class UtilisateurModel{
    public function getUser(string $email):array{
    $pdo = connexionDB();
    $sql = "SELECT u.*, r.*
FROM Utilisateur u
INNER JOIN Role r
    ON r.id = u.role_id
WHERE u.email = :email";

 return executeQuery($pdo,$sql,['email'=>$email]);
  $pdo=null;
}
}


require_once "database.php";

class NotesModel {
    private PDO $pdo;

    public function __construct() {
        $this->pdo = connexionDB();
    }

    public function getMoyParClasseAnneePeriode(int $matiere, int $periode, int $classe, int $actif): float {

        $sql = "SELECT ROUND(COALESCE(AVG(moyenne_eleve), 0), 2) AS moyenne_generale
            FROM (
                SELECT ROUND((
                    COALESCE(AVG(ev.devoir1), 0) +
                    COALESCE(AVG(ev.devoir2), 0) +
                    2 * COALESCE(AVG(ev.composition), 0)
                ) / 4, 2) AS moyenne_eleve

                FROM inscriptions i
                INNER JOIN anneeScolaires a ON a.id = i.annee_id
                LEFT JOIN evaluations ev
                    ON ev.inscription_id = i.id
                    AND ev.matiere_id = :matiere
                    AND ev.periode_id = :periode

                WHERE i.classe_id = :classe
                AND a.actif = :actif

                GROUP BY i.id
            ) moyennes
        ";

        $data = executeQuery($this->pdo, $sql, [
            'matiere' => $matiere,
            'periode' => $periode,
            'classe' => $classe,
            'actif' => $actif
        ]);

        return (float) $data['moyenne_generale'];
    }


    public function getAllInfos(int $classe, int $matiere, int $periode) : array {

        $sql = "SELECT
                ev.id AS evid,
                i.id AS inscription_id,
                e.id AS eleve_id,
                e.nom,
                e.prenom,

                COALESCE(ev.devoir1, 0) AS devoir1,
                COALESCE(ev.devoir2, 0) AS devoir2,
                COALESCE(ev.composition, 0) AS composition,

                ROUND((
                    COALESCE(ev.devoir1, 0) +
                    COALESCE(ev.devoir2, 0) +
                    2 * COALESCE(ev.composition, 0)
                ) / 4, 2) AS moyenne_eleve,

                CASE
                    WHEN (
                        COALESCE(ev.devoir1, 0) +
                        COALESCE(ev.devoir2, 0) +
                        2 * COALESCE(ev.composition, 0)
                    ) / 4 < 10 THEN 'Insuffisant'

                    WHEN (
                        COALESCE(ev.devoir1, 0) +
                        COALESCE(ev.devoir2, 0) +
                        2 * COALESCE(ev.composition, 0)
                    ) / 4 <= 12 THEN 'Passable'

                    WHEN (
                        COALESCE(ev.devoir1, 0) +
                        COALESCE(ev.devoir2, 0) +
                        2 * COALESCE(ev.composition, 0)
                    ) / 4 <= 14 THEN 'Assez bien'

                    WHEN (
                        COALESCE(ev.devoir1, 0) +
                        COALESCE(ev.devoir2, 0) +
                        2 * COALESCE(ev.composition, 0)
                    ) / 4 <= 16 THEN 'Bien'

                    ELSE 'Très bien'
                END AS appreciation

            FROM inscriptions i
            INNER JOIN eleves e ON e.id = i.eleve_id

            LEFT JOIN evaluations ev
                ON ev.inscription_id = i.id
                AND ev.matiere_id = :matiere
                AND ev.periode_id = :periode

            WHERE i.classe_id = :classe
            AND i.annee_id = (
                SELECT id
                FROM anneeScolaires
                WHERE actif = 1
            )

            ORDER BY e.nom, e.prenom
        ";

        return executeQuery($this->pdo, $sql, [
            'classe' => $classe,
            'matiere' => $matiere,
            'periode' => $periode
        ]);
    }
}



//             // $sql = "SELECT ROUND(COALESCE(AVG(moyenne_eleve), 0), 2) AS moyenne_generale
//             //         FROM (
//             //             SELECT ev.inscription_id,
//             //                 ROUND((
//             //                     COALESCE(MAX(CASE
//             //                         WHEN ev.type_evaluation = 'Devoir1'
//             //                         THEN ev.note
//             //                     END), 0)

//             //                     + COALESCE(MAX(CASE
//             //                         WHEN ev.type_evaluation = 'Devoir2'
//             //                         THEN ev.note
//             //                     END), 0)

//             //                     + 2 * COALESCE(MAX(CASE
//             //                         WHEN ev.type_evaluation = 'Composition'
//             //                         THEN ev.note
//             //                     END), 0)
//             //                 ) / 4, 2) AS moyenne_eleve

//             //             FROM evaluations ev

//             //             INNER JOIN inscriptions i
//             //                 ON i.id = ev.inscription_id

//             //             INNER JOIN matiere_classes mc
//             //                 ON mc.id = ev.matiere_classe_id

//             //             INNER JOIN annee_scolaires a
//             //                 ON a.id = i.annee_scolaire_id

//             //             WHERE mc.matiere_id = :matiere_id
//             //             AND i.classe_id = :classe_id
//             //             AND ev.periode_id = :periode_id
//             //             AND a.actif = 1

//             //             GROUP BY ev.inscription_id
//             //         ) AS moyennes
//             // ";        



function getMoyParClasseAnneePeriode(int $matiere, int $periode, int $classe, int $actif) : float {
    $pdo = connexionDB();

    $sql = "SELECT
            ROUND(COALESCE(AVG(moyenne_eleve), 0), 2) AS moyenne_generale
        FROM (
            SELECT
                i.id AS inscription_id,

                ROUND(
                    (
                        COALESCE(AVG(ev.devoir1), 0)
                        + 
                        COALESCE(AVG(ev.devoir2), 0)
                        + 
                        2 * COALESCE(AVG(ev.composition), 0)
                    ) / 4,
                    2
                ) AS moyenne_eleve

            FROM inscriptions i

            INNER JOIN anneeScolaires ac
                ON i.annee_id = ac.id
            INNER JOIN classes c
                ON i.classe_id = c.id

            LEFT JOIN evaluations ev
                ON ev.inscription_id = i.id
                AND ev.matiere_id = :matiere_id
                AND ev.periode_id = :periode_id

            WHERE 
            i.classe_id = :classe_id
            AND 
            ac.actif = :actif

            GROUP BY i.id
        ) AS moyennes;
    ";

    $datas = executeQuery($pdo, $sql, [
        'matiere_id' => $matiere,
        'periode_id' => $periode,
        'classe_id' => $classe,
        'actif' => $actif
    ]);


    $pdo = null;

    return (float) $datas['moyenne_generale'];
}

function getAllInfos(int $classe, int $matiere, int $periode): array
{
    $pdo = connexionDB();

    $sql = "SELECT ev.id AS evid, i.id AS inscription_id,
            e.nom,
            e.id AS eleve_id,
            e.prenom,

            COALESCE(ev.devoir1, 0) AS devoir1,
            COALESCE(ev.devoir2, 0) AS devoir2,
            COALESCE(ev.composition, 0) AS composition,

            ROUND(
                (
                    COALESCE(ev.devoir1, 0)
                    + COALESCE(ev.devoir2, 0)
                    + 2 * COALESCE(ev.composition, 0)
                ) / 4,
                2
            ) AS moyenne_eleve,

            CASE
                WHEN ROUND(
                    (
                        COALESCE(ev.devoir1, 0)
                        + COALESCE(ev.devoir2, 0)
                        + 2 * COALESCE(ev.composition, 0)
                    ) / 4,
                    2
                ) < 10
                    THEN 'Insuffisant'

                WHEN ROUND(
                    (
                        COALESCE(ev.devoir1, 0)
                        + COALESCE(ev.devoir2, 0)
                        + 2 * COALESCE(ev.composition, 0)
                    ) / 4,
                    2
                ) BETWEEN 10 AND 12
                    THEN 'Passable'

                WHEN ROUND(
                    (
                        COALESCE(ev.devoir1, 0)
                        + COALESCE(ev.devoir2, 0)
                        + 2 * COALESCE(ev.composition, 0)
                    ) / 4,
                    2
                ) > 12
                AND ROUND(
                    (
                        COALESCE(ev.devoir1, 0)
                        + COALESCE(ev.devoir2, 0)
                        + 2 * COALESCE(ev.composition, 0)
                    ) / 4,
                    2
                ) <= 14
                    THEN 'Assez bien'

                WHEN ROUND(
                    (
                        COALESCE(ev.devoir1, 0)
                        + COALESCE(ev.devoir2, 0)
                        + 2 * COALESCE(ev.composition, 0)
                    ) / 4,
                    2
                ) > 14
                AND ROUND(
                    (
                        COALESCE(ev.devoir1, 0)
                        + COALESCE(ev.devoir2, 0)
                        + 2 * COALESCE(ev.composition, 0)
                    ) / 4,
                    2
                ) <= 16
                    THEN 'Bien'

                WHEN ROUND(
                    (
                        COALESCE(ev.devoir1, 0)
                        + COALESCE(ev.devoir2, 0)
                        + 2 * COALESCE(ev.composition, 0)
                    ) / 4,
                    2
                ) > 16
                    THEN 'Très bien'
            END AS appreciation

        FROM inscriptions i

        INNER JOIN eleves e
            ON e.id = i.eleve_id

        LEFT JOIN evaluations ev
            ON ev.inscription_id = i.id
            AND ev.matiere_id = :matiere
            AND ev.periode_id = :periode

        WHERE i.classe_id = :classe
        AND i.annee_id = (
            SELECT id
            FROM anneeScolaires
            WHERE actif = 1
        )

        ORDER BY e.nom, e.prenom
    ";

    return executeQuery($pdo, $sql, [
        'classe' => $classe,
        'matiere' => $matiere,
        'periode' => $periode
    ]);
}





            // $sql = "SELECT ROUND(COALESCE(AVG(moyenne_eleve), 0), 2) AS moyenne_generale
            //         FROM (
            //             SELECT ev.inscription_id,
            //                 ROUND((
            //                     COALESCE(MAX(CASE
            //                         WHEN ev.type_evaluation = 'Devoir1'
            //                         THEN ev.note
            //                     END), 0)

            //                     + COALESCE(MAX(CASE
            //                         WHEN ev.type_evaluation = 'Devoir2'
            //                         THEN ev.note
            //                     END), 0)

            //                     + 2 * COALESCE(MAX(CASE
            //                         WHEN ev.type_evaluation = 'Composition'
            //                         THEN ev.note
            //                     END), 0)
            //                 ) / 4, 2) AS moyenne_eleve

            //             FROM evaluations ev

            //             INNER JOIN inscriptions i
            //                 ON i.id = ev.inscription_id

            //             INNER JOIN matiere_classes mc
            //                 ON mc.id = ev.matiere_classe_id

            //             INNER JOIN annee_scolaires a
            //                 ON a.id = i.annee_scolaire_id

            //             WHERE mc.matiere_id = :matiere_id
            //             AND i.classe_id = :classe_id
            //             AND ev.periode_id = :periode_id
            //             AND a.actif = 1

            //             GROUP BY ev.inscription_id
            //         ) AS moyennes
            // ";        



function getMoyParClasseAnneePeriode(int $matiere, int $periode, int $classe, int $actif) : float {
    $pdo = connexionDB();

    $sql = "SELECT
            ROUND(COALESCE(AVG(moyenne_eleve), 0), 2) AS moyenne_generale
        FROM (
            SELECT
                i.id AS inscription_id,

                ROUND(
                    (
                        COALESCE(AVG(ev.devoir1), 0)
                        + 
                        COALESCE(AVG(ev.devoir2), 0)
                        + 
                        2 * COALESCE(AVG(ev.composition), 0)
                    ) / 4,
                    2
                ) AS moyenne_eleve

            FROM inscriptions i

            INNER JOIN anneeScolaires ac
                ON i.annee_id = ac.id
            INNER JOIN classes c
                ON i.classe_id = c.id

            LEFT JOIN evaluations ev
                ON ev.inscription_id = i.id
                AND ev.matiere_id = :matiere_id
                AND ev.periode_id = :periode_id

            WHERE 
            i.classe_id = :classe_id
            AND 
            ac.actif = :actif

            GROUP BY i.id
        ) AS moyennes;
    ";

    $datas = executeQuery($pdo, $sql, [
        'matiere_id' => $matiere,
        'periode_id' => $periode,
        'classe_id' => $classe,
        'actif' => $actif
    ]);


    $pdo = null;

    return (float) $datas['moyenne_generale'];
}

function getAllInfos(int $classe, int $matiere, int $periode): array
{
    $pdo = connexionDB();

    $sql = "SELECT ev.id AS evid, i.id AS inscription_id,
            e.nom,
            e.id AS eleve_id,
            e.prenom,

            COALESCE(ev.devoir1, 0) AS devoir1,
            COALESCE(ev.devoir2, 0) AS devoir2,
            COALESCE(ev.composition, 0) AS composition,

            ROUND(
                (
                    COALESCE(ev.devoir1, 0)
                    + COALESCE(ev.devoir2, 0)
                    + 2 * COALESCE(ev.composition, 0)
                ) / 4,
                2
            ) AS moyenne_eleve,

            CASE
                WHEN ROUND(
                    (
                        COALESCE(ev.devoir1, 0)
                        + COALESCE(ev.devoir2, 0)
                        + 2 * COALESCE(ev.composition, 0)
                    ) / 4,
                    2
                ) < 10
                    THEN 'Insuffisant'

                WHEN ROUND(
                    (
                        COALESCE(ev.devoir1, 0)
                        + COALESCE(ev.devoir2, 0)
                        + 2 * COALESCE(ev.composition, 0)
                    ) / 4,
                    2
                ) BETWEEN 10 AND 12
                    THEN 'Passable'

                WHEN ROUND(
                    (
                        COALESCE(ev.devoir1, 0)
                        + COALESCE(ev.devoir2, 0)
                        + 2 * COALESCE(ev.composition, 0)
                    ) / 4,
                    2
                ) > 12
                AND ROUND(
                    (
                        COALESCE(ev.devoir1, 0)
                        + COALESCE(ev.devoir2, 0)
                        + 2 * COALESCE(ev.composition, 0)
                    ) / 4,
                    2
                ) <= 14
                    THEN 'Assez bien'

                WHEN ROUND(
                    (
                        COALESCE(ev.devoir1, 0)
                        + COALESCE(ev.devoir2, 0)
                        + 2 * COALESCE(ev.composition, 0)
                    ) / 4,
                    2
                ) > 14
                AND ROUND(
                    (
                        COALESCE(ev.devoir1, 0)
                        + COALESCE(ev.devoir2, 0)
                        + 2 * COALESCE(ev.composition, 0)
                    ) / 4,
                    2
                ) <= 16
                    THEN 'Bien'

                WHEN ROUND(
                    (
                        COALESCE(ev.devoir1, 0)
                        + COALESCE(ev.devoir2, 0)
                        + 2 * COALESCE(ev.composition, 0)
                    ) / 4,
                    2
                ) > 16
                    THEN 'Très bien'
            END AS appreciation

        FROM inscriptions i

        INNER JOIN eleves e
            ON e.id = i.eleve_id

        LEFT JOIN evaluations ev
            ON ev.inscription_id = i.id
            AND ev.matiere_id = :matiere
            AND ev.periode_id = :periode

        WHERE i.classe_id = :classe
        AND i.annee_id = (
            SELECT id
            FROM anneeScolaires
            WHERE actif = 1
        )

        ORDER BY e.nom, e.prenom
    ";

    return executeQuery($pdo, $sql, [
        'classe' => $classe,
        'matiere' => $matiere,
        'periode' => $periode
    ]);
}





            // $sql = "SELECT ROUND(COALESCE(AVG(moyenne_eleve), 0), 2) AS moyenne_generale
            //         FROM (
            //             SELECT ev.inscription_id,
            //                 ROUND((
            //                     COALESCE(MAX(CASE
            //                         WHEN ev.type_evaluation = 'Devoir1'
            //                         THEN ev.note
            //                     END), 0)

            //                     + COALESCE(MAX(CASE
            //                         WHEN ev.type_evaluation = 'Devoir2'
            //                         THEN ev.note
            //                     END), 0)

            //                     + 2 * COALESCE(MAX(CASE
            //                         WHEN ev.type_evaluation = 'Composition'
            //                         THEN ev.note
            //                     END), 0)
            //                 ) / 4, 2) AS moyenne_eleve

            //             FROM evaluations ev

            //             INNER JOIN inscriptions i
            //                 ON i.id = ev.inscription_id

            //             INNER JOIN matiere_classes mc
            //                 ON mc.id = ev.matiere_classe_id

            //             INNER JOIN annee_scolaires a
            //                 ON a.id = i.annee_scolaire_id

            //             WHERE mc.matiere_id = :matiere_id
            //             AND i.classe_id = :classe_id
            //             AND ev.periode_id = :periode_id
            //             AND a.actif = 1

            //             GROUP BY ev.inscription_id
            //         ) AS moyennes
            // ";        



namespace App\Core;
use App\Core\Database as db;
class Model
{
    public static function getAllTable(string $table): array
    {
        $pdo = db::connexionDB();
        $sql = "SELECT * FROM $table";
        $datas = db::query($pdo, $sql, false);
        return $datas;

    }

    public static function getModelById(array $datas, int $id, string $key = 'id'): array|null
    {
        foreach ($datas as $data) {
            if ($data[$key] === $id) {
                return $data;
            }
        }
        return null;
    }
}


class MatiereModel {
    public function getAllMatiere():array{
        $pdo =connexionDB();
        $sql = "SELECT * FROM matiere";
        return query($pdo,$sql,false);
        $pdo = null;
    }
}



class MatiereModel {
    public function getAllMatiere():array{
        $pdo =connexionDB();
        $sql = "SELECT * FROM matiere";
        return query($pdo,$sql,false);
        $pdo = null;
    }
}


class EvaluationModel{
    function getMoyenne(int $id_classe,int $id_matiere,int $id_periode):float{
    $pdo = connexionDB();
    $sql="SELECT ev.id as evid , i.id AS inscription_id, e.nom, e.id AS eleve_id, e.prenom,
    COALESCE(ev.devoir1, 0) AS devoir1,
    COALESCE(ev.devoir2, 0) AS devoir2,
    COALESCE(ev.composition, 0) AS composition,
    ROUND( ( COALESCE(ev.devoir1, 0) + COALESCE(ev.devoir2, 0) + 2 * COALESCE(ev.composition, 0) ) / 4, 2 ) AS moyenne_eleve,
    CASE WHEN ROUND( ( COALESCE(ev.devoir1, 0) + COALESCE(ev.devoir2, 0) + 2 * COALESCE(ev.composition, 0) ) / 4, 2 ) < 10 THEN 'Insuffisant'
        WHEN ROUND( ( COALESCE(ev.devoir1, 0) + COALESCE(ev.devoir2, 0) + 2 * COALESCE(ev.composition, 0) ) / 4, 2 ) BETWEEN 10 AND 12 THEN 'Passable'
        WHEN ROUND( ( COALESCE(ev.devoir1, 0) + COALESCE(ev.devoir2, 0) + 2 * COALESCE(ev.composition, 0) ) / 4, 2 ) > 12 AND ROUND( ( COALESCE(ev.devoir1, 0) + COALESCE(ev.devoir2, 0) + 2 * COALESCE(ev.composition, 0) ) / 4, 2 ) <= 14 THEN 'Assez bien'
        WHEN ROUND( ( COALESCE(ev.devoir1, 0) + COALESCE(ev.devoir2, 0) + 2 * COALESCE(ev.composition, 0) ) / 4, 2 ) > 14 AND ROUND( ( COALESCE(ev.devoir1, 0) + COALESCE(ev.devoir2, 0) + 2 * COALESCE(ev.composition, 0) ) / 4, 2 ) <= 16 THEN 'Bien'
        WHEN ROUND( ( COALESCE(ev.devoir1, 0) + COALESCE(ev.devoir2, 0) + 2 * COALESCE(ev.composition, 0) ) / 4, 2 ) > 16 THEN 'Très bien'
    END AS appreciation
FROM inscriptions i
INNER JOIN eleves e ON e.id = i.eleve_id
LEFT JOIN evaluations ev ON ev.inscription_id = i.id AND ev.matiere_id = 1 AND ev.periode_id = 1
WHERE i.classe_id = 1 AND i.annee_id = ( SELECT id FROM anneeScolaires WHERE actif = 1)
ORDER BY e.nom, e.prenom;";

    }


}





class EvaluationModel{
    function getMoyenne(int $id_classe,int $id_matiere,int $id_periode):float{
    $pdo = connexionDB();
    $sql="SELECT ev.id as evid , i.id AS inscription_id, e.nom, e.id AS eleve_id, e.prenom,
    COALESCE(ev.devoir1, 0) AS devoir1,
    COALESCE(ev.devoir2, 0) AS devoir2,
    COALESCE(ev.composition, 0) AS composition,
    ROUND( ( COALESCE(ev.devoir1, 0) + COALESCE(ev.devoir2, 0) + 2 * COALESCE(ev.composition, 0) ) / 4, 2 ) AS moyenne_eleve,
    CASE WHEN ROUND( ( COALESCE(ev.devoir1, 0) + COALESCE(ev.devoir2, 0) + 2 * COALESCE(ev.composition, 0) ) / 4, 2 ) < 10 THEN 'Insuffisant'
        WHEN ROUND( ( COALESCE(ev.devoir1, 0) + COALESCE(ev.devoir2, 0) + 2 * COALESCE(ev.composition, 0) ) / 4, 2 ) BETWEEN 10 AND 12 THEN 'Passable'
        WHEN ROUND( ( COALESCE(ev.devoir1, 0) + COALESCE(ev.devoir2, 0) + 2 * COALESCE(ev.composition, 0) ) / 4, 2 ) > 12 AND ROUND( ( COALESCE(ev.devoir1, 0) + COALESCE(ev.devoir2, 0) + 2 * COALESCE(ev.composition, 0) ) / 4, 2 ) <= 14 THEN 'Assez bien'
        WHEN ROUND( ( COALESCE(ev.devoir1, 0) + COALESCE(ev.devoir2, 0) + 2 * COALESCE(ev.composition, 0) ) / 4, 2 ) > 14 AND ROUND( ( COALESCE(ev.devoir1, 0) + COALESCE(ev.devoir2, 0) + 2 * COALESCE(ev.composition, 0) ) / 4, 2 ) <= 16 THEN 'Bien'
        WHEN ROUND( ( COALESCE(ev.devoir1, 0) + COALESCE(ev.devoir2, 0) + 2 * COALESCE(ev.composition, 0) ) / 4, 2 ) > 16 THEN 'Très bien'
    END AS appreciation
FROM inscriptions i
INNER JOIN eleves e ON e.id = i.eleve_id
LEFT JOIN evaluations ev ON ev.inscription_id = i.id AND ev.matiere_id = 1 AND ev.periode_id = 1
WHERE i.classe_id = 1 AND i.annee_id = ( SELECT id FROM anneeScolaires WHERE actif = 1)
ORDER BY e.nom, e.prenom;";

    }


}





class EleveModel{
function getElevebymatricule(string  $matricule):int{
    $pdo =connexionDB();
    $sql="SELECT * FROM eleve
    WHERE matricule =:matricule";
   return executeQuery($pdo,$sql,['matricule'=>$matricule]);
   $pdo=null;
}


}

class EleveModel{
function getElevebymatricule(string  $matricule):int{
    $pdo =connexionDB();
    $sql="SELECT * FROM eleve
    WHERE matricule =:matricule";
   return executeQuery($pdo,$sql,['matricule'=>$matricule]);
   $pdo=null;
}


}

function getConnect(string $email) : array{
    $pdo = connexionDB();
    $sql = "SELECT u.*, r.* 
        FROM utilisateurs u 
        INNER JOIN roles r
            ON u.role_id = r.id
        WHERE u.email = :email";

        

    $datas = executeQuery2($pdo, $sql, [
        'email' => $email
    ]);
    
    $pdo = null;
    return $datas;
    
}


function getConnect(string $email) : array{
    $pdo = connexionDB();
    $sql = "SELECT u.*, r.* 
        FROM utilisateurs u 
        INNER JOIN roles r
            ON u.role_id = r.id
        WHERE u.email = :email";

        

    $datas = executeQuery2($pdo, $sql, [
        'email' => $email
    ]);
    
    $pdo = null;
    return $datas;
    
}



require_once "database.php";

class AuthModel {
    public database $database;

    public function __construct() {
        $this->database = new Database();
    }

    public function getConnect(string $email): array {
        $sql = "SELECT u.*, r.*
                FROM utilisateurs u
                INNER JOIN roles r
                    ON u.role_id = r.id
                WHERE u.email = :email";
        return $this->database->executeQuery($sql, ['email' => $email]);
    }
}



