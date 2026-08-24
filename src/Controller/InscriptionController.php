<?php

require_once dirname(__DIR__) . "/Core/Debug.php";
require_once dirname(__DIR__) . "/Core/SessionManager.php";
require_once dirname(__DIR__) . "/Core/Validator.php";

require_once dirname(__DIR__) . "/Model/DTO/InscriptionFormDTO.php";
require_once dirname(__DIR__) . "/Model/Entity/DocumentType.php";

require_once dirname(__DIR__) . "/Model/Repository/InscriptionRepository.php";
require_once dirname(__DIR__) . "/Model/Repository/ClasseRepository.php";
require_once dirname(__DIR__) . "/Model/Repository/DocumentRepository.php";
require_once dirname(__DIR__) . "/Model/Repository/BourseRepository.php";

class InscriptionController
{
    private const SESSION_DATA_KEY = 'inscription_data';
    private const SESSION_STEP_KEY = 'inscription_step';
    private const SESSION_DOCS_KEY = 'inscription_documents';

    private const TMP_SUBDIR = '/public/uploads/tmp/';
    private const FINAL_SUBDIR = '/public/uploads/documents/';

    private const UTILISATEUR_ID = 3;
    private const ANNEE_SCOLAIRE_ID = 3;

    public static function Inscrire(): void
    {
        SessionManager::init();

        $step = SessionManager::get(self::SESSION_STEP_KEY, 1);
        $dto = InscriptionFormDTO::fromArray(SessionManager::get(self::SESSION_DATA_KEY, []));
        $uploadedDocuments = SessionManager::get(self::SESSION_DOCS_KEY, []);
        $errors = [];
        $success = false;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dto = $dto->withMergedData($_POST);
            $uploadedDocuments = self::stageUploadedFiles($uploadedDocuments);

            $action = $_POST['action'] ?? null;
            $errors = Validator::validateStep($step, $dto);

            if ($errors === []) {
                [$step, $success, $saveError] = self::handleAction($action, $step, $dto, $uploadedDocuments);

                if ($saveError !== null) {
                    $errors[] = $saveError;
                }
            }

            SessionManager::set(self::SESSION_DATA_KEY, $dto->toArray());
            SessionManager::set(self::SESSION_STEP_KEY, $step);
            SessionManager::set(self::SESSION_DOCS_KEY, $uploadedDocuments);
        }

        $classes = ClasseRepository::getAllClasse();
        $etablissements = self::extractEtablissements($classes);
        $documentTypes = DocumentType::cases();

        require_once dirname(__DIR__) . "/views/inscription.html.php";

        if ($success) {
            SessionManager::remove(self::SESSION_DATA_KEY);
            SessionManager::remove(self::SESSION_STEP_KEY);
            SessionManager::remove(self::SESSION_DOCS_KEY);
        }
    }

    private static function handleAction(?string $action, int $step, InscriptionFormDTO $dto, array $uploadedDocuments): array
    {
        if ($action === 'prev') {
            return [max(1, $step - 1), false, null];
        }

        if ($action === 'save') {
            [$success, $saveError] = self::finaliser($dto, $uploadedDocuments);

            return [$step, $success, $saveError];
        }

        return [min(4, $step + 1), false, null];
    }

    private static function stageUploadedFiles(array $uploadedDocuments): array
    {
        $tmpDir = dirname(__DIR__, 2) . self::TMP_SUBDIR . session_id() . '/';

        foreach (DocumentType::cases() as $type) {
            $field = $type->fieldName();
            $file = $_FILES[$field] ?? null;

            if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
                continue;
            }

            if (!is_dir($tmpDir)) {
                mkdir($tmpDir, 0775, true);
            }

            $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $nomFichier = $type->value . '_' . uniqid() . '.' . $extension;
            $destination = $tmpDir . $nomFichier;

            if (move_uploaded_file($file['tmp_name'], $destination)) {
                $uploadedDocuments[$field] = [
                    'chemin' => $destination,
                    'nom_original' => $file['name'],
                ];
            }
        }

        return $uploadedDocuments;
    }

    private static function finaliser(InscriptionFormDTO $dto, array $uploadedDocuments): array
    {
        $movedFiles = [];

        try {
            Database::beginTransaction();

            $inscriptionId = InscriptionRepository::save($dto, self::UTILISATEUR_ID, self::ANNEE_SCOLAIRE_ID);

            if ($dto->hasBourse()) {
                BourseRepository::save($inscriptionId, $dto->bourse);
            }

            $finalDir = dirname(__DIR__, 2) . self::FINAL_SUBDIR;

            if (!is_dir($finalDir)) {
                mkdir($finalDir, 0775, true);
            }

            foreach (DocumentType::cases() as $type) {
                $staged = $uploadedDocuments[$type->fieldName()] ?? null;

                if (!$staged) {
                    continue;
                }

                $nomFinal = $inscriptionId . '_' . $type->value . '_' . basename($staged['chemin']);
                $destinationFinale = $finalDir . $nomFinal;

                if (!rename($staged['chemin'], $destinationFinale)) {
                    throw new RuntimeException("Impossible d'enregistrer le document \"{$type->label()}\".");
                }
                $movedFiles[$destinationFinale] = $staged['chemin'];

                DocumentRepository::save($inscriptionId, $type, $staged['nom_original'], self::FINAL_SUBDIR . $nomFinal);
            }

            Database::commit();

            return [true, null];
        } catch (Throwable $e) {
            Database::rollBack();
            self::restoreMovedFiles($movedFiles);

            return [false, "L'enregistrement du dossier a échoué, aucune donnée n'a été conservée. Merci de réessayer."];
        }
    }
    private static function restoreMovedFiles(array $movedFiles): void
    {
        foreach ($movedFiles as $destinationFinale => $cheminOrigine) {
            if (is_file($destinationFinale)) {
                rename($destinationFinale, $cheminOrigine);
            }
        }
    }

    private static function extractEtablissements(array $classes): array
    {
        $etablissements = [];

        foreach ($classes as $classe) {
            $etablissement = $classe->getEtablissement();
            $etablissements[$etablissement->getId()] = $etablissement;
        }

        return $etablissements;
    }
}
