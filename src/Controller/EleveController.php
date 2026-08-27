<?php
namespace App\Controller;
use App\Model\Repository\ClasseRepository as CL;
use App\Model\Entity\StatutInscription as SI;
use App\Model\Repository\EleveRepository as E;
use App\Model\DTO\PaginationDTO as PDTO;
use App\Model\DTO\InscriptionFilterDTO as IFDTO;
use App\Core\Controller as CTR;
use App\Core\Debug as DD;
use App\Core\SessionManager as SM;
class EleveController
{
    public static function lister(): void
    {

        $classesSelectionner = $_GET['classe'] ?? '';
        $classes = CL::getAllClasse();

        $status = SI::cases();
        $statutSelectionne = $_GET['statut'] ?? '';

        // $classe = $_GET['classe'] ?? null;
        // $statut = $_GET['statut'] ?? null;
        // $recherche = $_GET['recherche'] ?? null;
        // $page = $_GET['page'] ?? 1;

        $classe = !empty($_GET['classe']) ? (int) $_GET['classe'] : null;
        $statut = !empty($_GET['statut']) ? $_GET['statut'] : null;
        $recherche = !empty($_GET['recherche']) ? $_GET['recherche'] : null;
        $page = (int) ($_GET['page'] ?? 1);

        // $liste = E::getListe(5, $page, $classe, $statut, $recherche);

        $pagination = new PDTO($page, 5);
        $filtre = new IFDTO($classe, $statut, $recherche);
        $liste = E::getListe($pagination, $filtre);

        SM::init_session();
        if($_SESSION['utilisateur'] == null) {
            SM::set_session('utilisateur', [
                'nom' => 'me',
                'prenom' => 'tiiii',
                'role' => 'Directeur'
            ]);
            SM::set_session('annee', $liste['datas'][0]->getAnneeScolaire()->getAnnee());
        }

        $user = SM::get_session('utilisateur');
        $annee = SM::get_session('annee');

        // require_once(PATHBASE . "/src/Views/ecole.html.php");
        CTR::renderView('ecole', [
            'classes' => $classes,
            'status' => $status,
            'liste' => $liste,
            'classesSelectionner' => $classe,
            'statutSelectionne' => $statut,
            'user' => $user,
            'annee' => $annee
        ]);
        
        
    }
}

