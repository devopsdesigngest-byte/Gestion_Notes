<?php 

// require_once dirname(__DIR__, 2) . "/Core/Database.php";
// require_once dirname(__DIR__) . "/Entity/Inscription.php";

// class InscriptionRepository {

//     public static function getAllInscriptionsAndEleves(int $idAnnee) : array {
//         $sql = "select i.id, e.nom_complet, e.matricule, c.nom_niveau as classe, 
//                r.prenom as prenomresponsable, r.nom as nomresponsable, r.numero,
//                et.nom as nometablissement, e.id as eleve, c.id as classe, 
//                r.id as responsable, et.id as etablissement, 
//                e.dtaNaiss, an.annee_debut, an.annee_fin, u.nom as prenomUtilisateur, u.nom as nomUtilisateur, 
//                u.email, u.mot_de_passe, ro.libelle as nom_role

//             from inscriptions i
//             inner join eleves e on e.id = i.eleve_id
//             inner join responsables r on r.id = e.responsable_id
//             inner join classes c on c.id = i.classe_id
//             inner join etablissements et on et.id = c.etablissement_id
//             inner join anneescolaires an on an.id = i.annee_scolaire_id
//             inner join utilisateurs u on u.id = i.utilisateur_id
//             inner join roles ro on ro.id = u.role_id

//             where i.annee_id = :idAnnee";

//         $resultats = Database::executeQuery($sql, ["idAnnee" => $idAnnee], false);

//         $inscriptions = [];
//         foreach ($resultats as $resultat) { 
//             $inscriptions[] = Inscription::toEntity($resultat);
//         }
//         return $inscriptions;
//     }
// }











require_once dirname(__DIR__, 2) . "/Core/Database.php";
require_once dirname(__DIR__) . "/Entity/Inscription.php";

class InscriptionRepository {

    // public static function getAllInscriptionsAndEleves(int $idAnnee): array {

    //     $sql = "SELECT
    //             i.id,
    //             i.date_inscription,
    //             i.status,

    //             e.id AS eleve,
    //             e.nom_complet,
    //             e.matricule,
    //             e.dtaNaiss,

    //             r.id AS responsable,
    //             r.prenom AS prenomresponsable,
    //             r.nom AS nomresponsable,
    //             r.numero,
    //             r.adresse,

    //             c.id AS classe,
    //             c.nom_niveau,

    //             et.id AS etablissement,
    //             et.nom AS nometablissement,

    //             an.id AS annee_scolaire,
    //             an.annee_debut,
    //             an.annee_fin,
    //             an.estactif,

    //             u.id AS utilisateur,
    //             u.prenom AS prenomUtilisateur,
    //             u.nom AS nomUtilisateur,
    //             u.email,
    //             u.mot_de_passe,

    //             ro.id AS role,
    //             ro.libelle AS nom_role

    //         FROM inscriptions i
    //         INNER JOIN eleves e ON e.id = i.eleve_id
    //         INNER JOIN responsables r ON r.id = e.responsable_id
    //         INNER JOIN classes c ON c.id = i.classe_id
    //         INNER JOIN etablissements et ON et.id = c.etablissement_id
    //         INNER JOIN annee_scolaires an ON an.id = i.annee_scolaire_id
    //         INNER JOIN utilisateurs u ON u.id = i.utilisateur_id
    //         INNER JOIN roles ro ON ro.id = u.role_id
    //         WHERE i.annee_scolaire_id = :idAnnee";

    //     $resultats = Database::executeQuery($sql, ["idAnnee" => $idAnnee], false);

    //     $inscriptions = [];
    //     foreach ($resultats as $resultat) {
    //         $inscriptions[] = Inscription::toEntity($resultat);
    //     }

    //     return $inscriptions;
    // }



    public static function getAllInscriptionsAndEleves(int $page = 1, int $size = 5): array {
        $offset = ($page - 1) * $size;

        $sql = "SELECT
                i.id AS inscription,
                i.date_inscription,
                i.status,

                e.id AS eleve,
                e.nom_complet,
                e.matricule,
                e.dtaNaiss,

                r.id AS responsable,
                r.prenom AS prenomresponsable,
                r.nom AS nomresponsable,
                r.numero,
                r.adresse,

                c.id AS classe,
                c.nom_niveau,

                et.id AS etablissement,
                et.nom AS nometablissement,

                a.id AS annee_scolaire,
                a.annee_debut,
                a.annee_fin,
                a.estactif,

                u.id AS utilisateur,
                u.prenom AS prenomUtilisateur,
                u.nom AS nomUtilisateur,
                u.email,
                u.mot_de_passe,

                ro.id AS role,
                ro.libelle AS nom_role

            FROM inscriptions i

            INNER JOIN eleves e
                ON e.id = i.eleve_id

            INNER JOIN responsables r
                ON r.id = e.responsable_id

            INNER JOIN classes c
                ON c.id = i.classe_id

            INNER JOIN etablissements et
                ON et.id = c.etablissement_id

            INNER JOIN annee_scolaires a
                ON a.id = i.annee_scolaire_id

            INNER JOIN utilisateurs u
                ON u.id = i.utilisateur_id

            INNER JOIN roles ro
                ON ro.id = u.role_id

            WHERE a.estactif = 1

            ORDER BY i.id DESC
            LIMIT :size OFFSET :offset";

        $rows = Database::executeQuery(
            $sql,
            [
                'size' => $size,
                'offset' => $offset
            ],
            false
        );

        $sqlCount = "SELECT COUNT(i.id) AS total
                    FROM inscriptions i
                    INNER JOIN annee_scolaires a
                        ON a.id = i.annee_scolaire_id
                    WHERE a.estactif = 1";

        $result = Database::query($sqlCount);

        $total = (int) $result['total'];

        $inscriptions = [];

        foreach ($rows as $row) {
            $inscriptions[] = Inscription::toEntity($row);
        }

        return [
            'data' => $inscriptions,
            'pagination' => [
                'totalElements' => $total,
                'totalPages' => (int) ceil($total / $size),
                'currentPage' => $page,
                'size' => $size
            ]
        ];
    }

}