<?php
namespace App\Model\Repository;
use App\Model\DTO\EleveDTO as EDTO;
use App\Model\DTO\ClasseDTO as CDTO;
use App\Model\DTO\BourseDTO as BDTO;
use App\Model\DTO\ResponsableDTO as RDTO;
use App\Model\DTO\DocumentDTO as DDTO;
use App\Core\Database as db;
use App\Core\Debug as DD;
class InscriptionRepository
{

    // public static function saveInscription(EDTO $edto, CDTO $cdto, RDTO $rdto, BDTO $bdto, DDTO $ddto): void {
    //     DD::dd($_SESSION);
    // }

    public static function saveInscription(EDTO $edto, CDTO $cdto, RDTO $rdto, BDTO $bdto, DDTO $ddto): void {

        try {
            DB::beginTransaction();
            $sql = "INSERT INTO responsables (prenom, nom, numero, adresse)
                VALUES (:prenom, :nom, :numero, :adresse)";
            DB::executeUpdate($sql, ['prenom' => $rdto->nomresponsable, 'nom' => $rdto->nomresponsable, 'numero' => $rdto->telephone, 'adresse' => $rdto->adresse]);
            $responsable = DB::query("SELECT id FROM responsables ORDER BY id DESC LIMIT 1");
            $responsableId = $responsable->id;

            $matricule = 'MAT' . date('YmdHis');
            $sql = "INSERT INTO eleves (nom_complet, matricule, responsable_id, dtaNaiss)
                VALUES (:nom_complet, :matricule, :responsable_id, :dtaNaiss)";
            DB::executeUpdate($sql, ['nom_complet' => $edto->prenom . ' ' . $edto->nom, 'matricule' => $matricule,
                'responsable_id' => $responsableId, 'dtaNaiss' => $edto->datNaiss]);
            $eleve = DB::query("SELECT id FROM eleves ORDER BY id DESC LIMIT 1");
            $eleveId = $eleve->id;

            $annee = DB::query("SELECT id FROM annee_scolaires WHERE estActif = 1 LIMIT 1");

            if (!$annee) throw new \Exception("Aucune année scolaire active.");
            $anneeId = $annee->id;

            $sql = "INSERT INTO inscriptions (status, eleve_id, classe_id, annee_scolaire_id, utilisateur_id)
                VALUES (:status, :eleve_id, :classe_id, :annee_scolaire_id, :utilisateur_id)";
            DB::executeUpdate($sql, ['status' => 'EN ATTENTE', 'eleve_id' => $eleveId, 'classe_id' => $cdto->classe, 'annee_scolaire_id' => $anneeId, 'utilisateur_id' => 3]);

            $inscription = DB::query("SELECT id FROM inscriptions ORDER BY id DESC LIMIT 1");
            $inscriptionId = $inscription->id;

            self::saveDocument($inscriptionId, 'EXTRAIT_NAISSANCE', $ddto->extrait_naissance);
            self::saveDocument($inscriptionId, 'CERTIFICAT_MEDICAL', $ddto->certificat_medical);
            self::saveDocument($inscriptionId, 'BULLETIN', $ddto->bulletin);
            self::saveDocument($inscriptionId, 'PHOTO_IDENTITE',  $ddto->photo_identite);

            $montant = self::getMontantBourse($bdto->bourse);

            $sql = "INSERT INTO bourses (montant, inscription_id)
                VALUES (:montant, :inscription_id)";

            DB::executeUpdate($sql, ['montant' => $montant, 'inscription_id' => $inscriptionId]);
            DB::commit();

        } catch (\Throwable $e) {

            if (DB::inTransaction()) 
                DB::rollBack();
            throw $e;
        }
    }

    private static function saveDocument(int $inscriptionId, string $type, string $nomFichier): void {
        $sql = "INSERT INTO documents (inscription_id, type_document, nom_fichier, chemin_fichier)
            VALUES (:inscription_id, :type_document, :nom_fichier, :chemin_fichier)
        ";

        DB::executeUpdate($sql, [
            'inscription_id' => $inscriptionId,
            'type_document' => $type,
            'nom_fichier' => $nomFichier,
            'chemin_fichier' =>
                '/uploads/documents/' . $nomFichier

        ]);
    }


    private static function getMontantBourse(string $bourse): float {
        return match ($bourse) {
            'aucune' => 0,
            'partielle' => 50000,
            'totale' => 100000,
            default => throw new \InvalidArgumentException(
                "Type de bourse invalide."
            )
        };
    }

}