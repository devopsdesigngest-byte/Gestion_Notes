<?php

namespace App\Controller;

use App\Model\Repository\ClasseRepository as CL;
use App\Model\Repository\EtablissementRepository as ETA;
use App\Model\Repository\InscriptionRepository as IR;
use App\Model\InscriptionSave as IS;

use App\Model\DTO\EleveDTO as EDTO;
use App\Model\DTO\ClasseDTO as CDTO;
use App\Model\DTO\BourseDTO as BDTO;
use App\Model\DTO\ResponsableDTO as RDTO;
use App\Model\DTO\DocumentDTO as DDTO;

use App\Core\Controller as CTR;

use App\Core\Validator as V;
use App\Core\SessionManager as SM;

class InscriptionController
{
    public static function inscription(): void
    {
        SM::init_session();

        $etape = SM::get_session('etape', 1);

        $eleve = SM::get_session('eleve');
        $classe = SM::get_session('classe');
        $responsable = SM::get_session('responsable');
        $bourse = SM::get_session('bourse');
        $document = SM::get_session('document');

        $tableau = [
            1 => 'step1',
            2 => 'step2',
            3 => 'step3',
            4 => 'step4'
        ];

        $active = $tableau[$etape];
        $classesSelectionner = $_GET['classe'] ?? '';
        $classes = CL::getAllClasse();

        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $action = $_POST['action'] ?? '';

            if ($action === 'suivant') {

                switch ($etape) {

                    case 1:

                        $prenom = V::clean($_POST['prenom'] ?? '');
                        $nom = V::clean($_POST['nom'] ?? '');
                        $sexe = V::clean($_POST['sexe'] ?? '');
                        $datNaiss = V::clean($_POST['datNaiss'] ?? '');
                        $lieuNaiss = V::clean($_POST['lieuNaiss'] ?? '');

                        $etablissement = V::clean($_POST['etablissement'] ?? '');
                        $niveau = V::clean($_POST['niveau'] ?? '');
                        $classe = V::clean($_POST['classe'] ?? '');

                        V::required($prenom, 'prenom', $errors);
                        V::required($nom, 'nom', $errors);
                        V::required($sexe, 'sexe', $errors);
                        V::required($datNaiss, 'datNaiss', $errors);
                        V::required($lieuNaiss, 'lieuNaiss', $errors);

                        V::required($etablissement, 'etablissement', $errors);
                        V::required($niveau, 'niveau', $errors);

                        if (empty($errors)) {

                            $eleve = new EDTO($prenom, $nom, $sexe, $datNaiss, $lieuNaiss);

                            $classeDTO = new CDTO(
                                $etablissement,
                                $niveau,
                                $classe
                            );

                            SM::set_session('eleve', $eleve);
                            SM::set_session('classe', $classeDTO);
                            SM::set_session('etape', 2);
                        }

                        break;

                    case 2:

                        $nomresponsable = V::clean($_POST['nomresponsable'] ?? '');
                        $telephone = V::clean($_POST['telephone'] ?? '');
                        $email = V::clean($_POST['email'] ?? '');
                        $adresse = V::clean($_POST['adresse'] ?? '');
                        $bourse = V::clean($_POST['bourse'] ?? '');

                        V::required(
                            $nomresponsable,
                            'nomresponsable',
                            $errors
                        );

                        V::required(
                            $telephone,
                            'telephone',
                            $errors
                        );

                        V::email(
                            $email,
                            'email',
                            $errors,
                            false
                        );

                        V::required(
                            $bourse,
                            'bourse',
                            $errors
                        );

                        if (empty($errors)) {

                            $responsable = new RDTO(
                                $nomresponsable,
                                $telephone,
                                $email,
                                $adresse
                            );

                            $bourseDTO = new BDTO($bourse);

                            SM::set_session(
                                'responsable',
                                $responsable
                            );

                            SM::set_session(
                                'bourse',
                                $bourseDTO
                            );

                            SM::set_session('etape', 3);
                        }

                        break;

                    case 3:

                        $extrait = $_FILES['extrait_naissance'] ?? [];
                        $certificat = $_FILES['certificat_medical'] ?? [];
                        $bulletin = $_FILES['bulletin'] ?? [];
                        $photo = $_FILES['photo_identite'] ?? [];

                        V::required(
                            $extrait['name'] ?? '',
                            'extrait_naissance',
                            $errors
                        );

                        V::required(
                            $certificat['name'] ?? '',
                            'certificat_medical',
                            $errors
                        );

                        V::required(
                            $bulletin['name'] ?? '',
                            'bulletin',
                            $errors
                        );

                        V::required(
                            $photo['name'] ?? '',
                            'photo_identite',
                            $errors
                        );

                        if (empty($errors)) {

                            $dossier = PATHBASE . '/public/uploads/documents/';

                            if (!is_dir($dossier)) {
                                mkdir($dossier, 0777, true);
                            }

                            $nomExtrait = uniqid() . '_' . basename($extrait['name']);
                            $nomCertificat = uniqid() . '_' . basename($certificat['name']);
                            $nomBulletin = uniqid() . '_' . basename($bulletin['name']);
                            $nomPhoto = uniqid() . '_' . basename($photo['name']);

                            move_uploaded_file(
                                $extrait['tmp_name'],
                                $dossier . $nomExtrait
                            );

                            move_uploaded_file(
                                $certificat['tmp_name'],
                                $dossier . $nomCertificat
                            );

                            move_uploaded_file(
                                $bulletin['tmp_name'],
                                $dossier . $nomBulletin
                            );

                            move_uploaded_file(
                                $photo['tmp_name'],
                                $dossier . $nomPhoto
                            );

                            $document = new DDTO(
                                $nomExtrait,
                                $nomCertificat,
                                $nomBulletin,
                                $nomPhoto
                            );

                            SM::set_session(
                                'document',
                                $document
                            );

                            SM::set_session(
                                'etape',
                                4
                            );
                        }

                        break;

                    case 4:

                        IR::saveInscription(
                            $eleve,
                            $classe,
                            $responsable,
                            $bourse,
                            $document
                        );

                        break;
                }
            } elseif ($action === 'precedent') {

                if ($etape > 1) {
                    SM::set_session('etape', $etape - 1);
                }
            }

            $etape = SM::get_session('etape', 1);
            $active = $tableau[$etape];
        }

        $errorMessage = implode('<br>', $errors);

        // require_once PATHBASE . "/src/Views/inscription.html.php";
        CTR::renderView('inscription', [
            'etape' => $etape,
            'active' => $active,
            'classes' => $classes,
            'classesSelectionner' => $classesSelectionner,
            'errors' => $errors,
            'errorMessage' => $errorMessage,
            'eleve' => $eleve,
            'classe' => $classe,
            'responsable' => $responsable,
            'bourse' => $bourse,
            'document' => $document
        ]);

        // $viewModel = new InscriptionSave(
        //     $etape,
        //     $active,
        //     $classes,
        //     $classesSelectionner,
        //     $errors,
        //     $errorMessage,
        //     $eleve,
        //     $classe,
        //     $responsable,
        //     $bourse,
        //     $document
        // );

        // IS::renderViewObj('inscription', $viewModel);
    }
}