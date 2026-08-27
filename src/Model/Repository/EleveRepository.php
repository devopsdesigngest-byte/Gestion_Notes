<?php
namespace App\Model\Repository;
use App\Core\Debug as DD;
use App\Core\Database as db;
use App\Model\Entity\Inscription as ISC;
use App\Model\DTO\InscriptionFilterDTO as IFDTO;
use App\Model\DTO\PaginationDTO as PDTO;
class EleveRepository
{

    public static function getListe(
        PDTO $pagination, IFDTO $filtre): array
    {
        $offset = ($pagination->page - 1) * $pagination->size;

        $sql = "SELECT a.annee,
            u.nom as nomutilisateur, u.prenom as prenomutilisateur,
            rl.libelle, 
            e.nom_complet, e.dtaNaiss, e.matricule, 
            c.nom_niveau,
            et.nom as nometablissement,
            r.prenom as prenomresponsable, r.nom as nomresponsable, r.numero,
            i.status,
            COUNT(*) OVER() AS total

            FROM inscriptions i 

            INNER JOIN eleves e 
            ON i.eleve_id = e.id

            INNER JOIN classes c 
            ON i.classe_id = c.id

            INNER JOIN etablissements et 
            ON c.etablissement_id = et.id

            INNER JOIN responsables r 
            ON e.responsable_id = r.id

            INNER JOIN annee_scolaires a 
            ON a.id = i.annee_scolaire_id

            INNER JOIN utilisateurs u 
            ON i.utilisateur_id = u.id

            INNER JOIN roles rl 
            ON u.role_id = rl.id
            where a.estActif = :anneeactif

            AND (CAST(:classe AS INTEGER) IS NULL OR c.id = :classe)

            AND (CAST(:statut AS TEXT) IS NULL OR i.status = CAST(:statut as statut_inscription))

            AND (CAST(
                :recherche AS TEXT) IS NULL
                OR e.nom_complet ILIKE '%' || :recherche || '%'
                OR e.matricule ILIKE '%' || :recherche || '%'
                OR r.nom ILIKE '%' || :recherche || '%'
                OR r.prenom ILIKE '%' || :recherche || '%'
            )
            ORDER BY i.id DESC
            LIMIT $pagination->size OFFSET $offset
            ;";

        $datas = db::executeQuery($sql, [            
            ':classe' => $filtre->classeId,
            ':statut' => $filtre->status,
            ':recherche' => $filtre->search,
            ':anneeactif' => 1
        ], false);



        $resultats = array_map(function ($data) {
            return ISC::toEntity($data);
        }, $datas);

        
        $total = !empty($datas) ? (int) $datas[0]->total : 0;

        return [
            'datas' => $resultats,
            'pagination' => [
                'nbrElm' => $total, 
                'nbrPage' => (int) ceil($total / $pagination->size), 
                'size' => $pagination->size, 
                'currentPage' => $pagination->page 
            ] 
        ];
    }
}



