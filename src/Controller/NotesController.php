<?php

require_once "NotesModel.php";

class NotesController {
    public NotesModel $model;

    public function __construct() {
        $this->model = new NotesModel();
    }

    public function showNotes(): void {
        $allClasses = $this->model->getAllTable('classes');
        $allMatieres = $this->model->getAllTable('matieres');
        $allPeriodes = $this->model->getAllTable('periodes');

        $moyennes = 0;

        if (isset($_GET['matiere'], $_GET['periode'], $_GET['classe']) && $_GET['matiere'] !== '' && $_GET['periode'] !== '' && $_GET['classe'] !== '') {
            $moyennes = $this->model->getMoyParClasseAnneePeriode((int) $_GET['matiere'], (int) $_GET['periode'], (int) $_GET['classe'], 1);
            $getAllInfos = $this->model->getAllInfos((int) $_GET['matiere'], (int) $_GET['periode'], (int) $_GET['classe'], 1);
        }

        require_once "saisieNote.html.php";
    }
}