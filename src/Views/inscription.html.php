<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle inscription - Dossier Élève</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #1e6f5c;
            --primary-dark: #165a4a;
            --primary-light: #e8f4f1;
            --bg: #f8fafb;
            --white: #ffffff;
            --text: #1a202c;
            --text-muted: #718096;
            --border: #e2e8f0;
            --warning: #f59e0b;
            --warning-bg: #fef3c7;
            --success: #10b981;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--bg);
            color: var(--text);
            height: 100vh;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        /* Header */
        .header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            padding: 24px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-shrink: 0;
            box-shadow: 0 4px 20px rgba(30, 111, 92, 0.3);
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .header-icon {
            width: 48px;
            height: 48px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(10px);
        }

        .header-icon svg {
            width: 24px;
            height: 24px;
            fill: white;
        }

        .header-breadcrumb {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 1px;
            opacity: 0.9;
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        .header-title {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 2px;
        }

        .header-subtitle {
            font-size: 12px;
            opacity: 0.85;
        }

        .btn-back {
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 10px 20px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .btn-back:hover {
            background: rgba(255, 255, 255, 0.25);
        }

        /* Stepper */
        .stepper {
            background: var(--white);
            padding: 20px 40px;
            border-bottom: 1px solid var(--border);
            flex-shrink: 0;
        }

        .stepper-container {
            display: flex;
            justify-content: space-between;
            max-width: 900px;
            margin: 0 auto;
            position: relative;
        }

        .stepper-line {
            position: absolute;
            top: 16px;
            left: 0;
            right: 0;
            height: 2px;
            background: var(--border);
            z-index: 0;
        }

        .stepper-line-fill {
            position: absolute;
            top: 16px;
            left: 0;
            height: 2px;
            background: var(--primary);
            z-index: 1;
            transition: width 0.5s ease;
        }

        .step {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            position: relative;
            z-index: 2;
            flex: 1;
        }

        .step-circle {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 14px;
            background: var(--white);
            border: 3px solid var(--border);
            color: var(--text-muted);
            transition: all 0.3s ease;
        }

        .step.active .step-circle {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
            box-shadow: 0 4px 12px rgba(30, 111, 92, 0.4);
        }

        .step.completed .step-circle {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
        }

        .step-label {
            font-size: 11px;
            font-weight: 600;
            color: var(--text-muted);
        }

        .step.active .step-label {
            color: var(--primary);
            font-weight: 700;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            overflow-y: auto;
            padding: 24px 40px;
        }

        .main-content::-webkit-scrollbar {
            width: 6px;
        }

        .main-content::-webkit-scrollbar-track {
            background: var(--bg);
        }

        .main-content::-webkit-scrollbar-thumb {
            background: var(--border);
            border-radius: 3px;
        }

        .step-content {
            display: none;
            animation: fadeIn 0.4s ease;
        }

        .step-content.active {
            display: block;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .section {
            background: var(--white);
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 16px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.04);
            border: 1px solid var(--border);
        }

        .section-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
            padding-bottom: 14px;
            border-bottom: 2px solid var(--bg);
        }

        .section-number {
            width: 30px;
            height: 30px;
            background: var(--primary-light);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 13px;
            color: var(--primary);
        }

        .section-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--text);
        }

        .section-subtitle {
            font-size: 12px;
            color: var(--text-muted);
        }

        /* Form */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--text);
        }

        .form-label .optional {
            font-weight: 400;
            color: var(--text-muted);
            font-size: 11px;
        }

        .form-input,
        .form-select {
            padding: 11px 14px;
            border: 2px solid var(--border);
            border-radius: 9px;
            font-size: 14px;
            font-family: inherit;
            background: var(--white);
            transition: all 0.3s ease;
            color: var(--text);
        }

        .form-input:focus,
        .form-select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(30, 111, 92, 0.1);
        }

        /* Upload Cards */
        .upload-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .upload-card {
            background: var(--white);
            border: 2px solid var(--border);
            border-radius: 12px;
            padding: 18px;
            transition: all 0.3s ease;
        }

        .upload-card:hover {
            border-color: var(--primary);
            box-shadow: 0 4px 12px rgba(30, 111, 92, 0.1);
        }

        .upload-card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 12px;
        }

        .upload-card-icon {
            width: 36px;
            height: 36px;
            background: var(--primary-light);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .upload-card-icon svg {
            width: 18px;
            height: 18px;
            stroke: var(--primary);
        }

        .upload-badge {
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 10px;
            font-weight: 700;
            background: var(--warning-bg);
            color: var(--warning);
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .upload-badge::before {
            content: '';
            width: 6px;
            height: 6px;
            background: var(--warning);
            border-radius: 50%;
        }

        .upload-card-title {
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 2px;
        }

        .upload-card-desc {
            font-size: 11px;
            color: var(--text-muted);
            margin-bottom: 4px;
        }

        .upload-card-note {
            font-size: 11px;
            color: var(--warning);
            font-weight: 600;
            margin-bottom: 12px;
        }

        .upload-btn {
            width: 100%;
            padding: 10px;
            background: var(--bg);
            border: 2px dashed var(--border);
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            color: var(--text);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .upload-btn:hover {
            border-color: var(--primary);
            background: var(--primary-light);
            color: var(--primary);
        }

        /* Alert Box */
        .alert-box {
            background: var(--warning-bg);
            border: 1px solid #fde68a;
            border-radius: 10px;
            padding: 16px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 16px;
        }

        .alert-box-title {
            font-size: 13px;
            font-weight: 700;
            color: var(--warning);
            margin-bottom: 4px;
        }

        .alert-box-text {
            font-size: 12px;
            color: var(--text-muted);
        }

        .alert-box-btn {
            background: var(--white);
            border: 1px solid var(--border);
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            color: var(--text);
            display: flex;
            align-items: center;
            gap: 6px;
            transition: all 0.3s ease;
        }

        .alert-box-btn:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        /* Summary */
        .summary-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 16px;
        }

        .summary-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 16px;
            border-bottom: 1px solid var(--border);
            margin-bottom: 16px;
        }

        .summary-avatar {
            width: 48px;
            height: 48px;
            background: var(--primary-light);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 16px;
            color: var(--primary);
        }

        .summary-name {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 2px;
        }

        .summary-school {
            font-size: 12px;
            color: var(--text-muted);
        }

        .summary-status {
            padding: 6px 14px;
            background: var(--warning-bg);
            color: var(--warning);
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .summary-status::before {
            content: '';
            width: 6px;
            height: 6px;
            background: var(--warning);
            border-radius: 50%;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .summary-item {
            padding: 12px 0;
        }

        .summary-item-label {
            font-size: 10px;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }

        .summary-item-value {
            font-size: 14px;
            font-weight: 600;
            color: var(--text);
        }

        .summary-info {
            background: var(--primary-light);
            border: 1px solid rgba(30, 111, 92, 0.2);
            border-radius: 10px;
            padding: 14px 18px;
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 16px;
        }

        .summary-info-icon {
            width: 24px;
            height: 24px;
            background: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .summary-info-icon svg {
            width: 14px;
            height: 14px;
            stroke: white;
        }

        .summary-info-text {
            font-size: 13px;
            color: var(--primary-dark);
            font-weight: 500;
        }

        /* Footer */
        .footer {
            background: var(--white);
            padding: 18px 40px;
            border-top: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-shrink: 0;
            box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.05);
        }

        .btn {
            padding: 12px 24px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            font-family: inherit;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-secondary {
            background: var(--white);
            color: var(--text);
            border: 2px solid var(--border);
        }

        .btn-secondary:hover {
            background: var(--bg);
            border-color: var(--text-muted);
        }

        .btn-primary {
            background: var(--primary);
            color: white;
            box-shadow: 0 4px 12px rgba(30, 111, 92, 0.3);
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(30, 111, 92, 0.4);
        }

        .btn svg {
            transition: transform 0.3s ease;
        }

        .btn:hover svg {
            transform: translateX(3px);
        }

        .btn-secondary:hover svg {
            transform: translateX(-3px);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header {
                padding: 16px 20px;
            }

            .stepper {
                padding: 16px 20px;
            }

            .main-content {
                padding: 16px 20px;
            }

            .form-grid,
            .upload-grid,
            .summary-grid {
                grid-template-columns: 1fr;
            }

            .footer {
                padding: 14px 20px;
                flex-direction: column;
                gap: 10px;
            }

            .btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>



</head>

<body>

    <header class="header">
        <div class="header-left">
            <div class="header-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M12 3L1 9l11 6 9-4.91V17h2V9M5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z" />
                </svg>
            </div>
            <div>
                <div class="header-breadcrumb">Scolarité · Dossier Élève</div>
                <h1 class="header-title">Nouvelle inscription</h1>
                <p class="header-subtitle">Complétez les informations obligatoires puis validez le dossier.</p>
            </div>
        </div>
        <a class="btn-back" href="/lister">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 12H5M12 19l-7-7 7-7" />
            </svg>
            Retour aux élèves
        </a>
    </header>












    <!-- les num 1 a 4 -->
    <div class="stepper">
        <div class="stepper-container">

            <div class="stepper-line"></div>

            <div class="stepper-line-fill" id="stepperFill" style="width: 0%;"></div>


            <div class="step <?= $viewData['active'] === 'step1' ? 'active' : '' ?>" data-step="1">

                <div class="step-circle">
                    1
                </div>

                <div class="step-label">
                    Élève
                </div>

            </div>


            <div class="step <?= $viewData['active'] === 'step2' ? 'active' : '' ?>" data-step="2">

                <div class="step-circle">
                    2
                </div>

                <div class="step-label">
                    Responsable
                </div>

            </div>


            <div class="step <?= $viewData['active'] === 'step3' ? 'active' : '' ?>" data-step="3">

                <div class="step-circle">
                    3
                </div>

                <div class="step-label">
                    Justificatifs
                </div>

            </div>


            <div class="step <?= $viewData['active'] === 'step4' ? 'active' : '' ?>" data-step="4">

                <div class="step-circle">
                    4
                </div>

                <div class="step-label">
                    Validation
                </div>

            </div>

        </div>
    </div>















    <form class="main-content" method="POST" action="" enctype="multipart/form-data">
        <div class="error-box">
            <?= $viewData['errorMessage'] ?>
        </div>




        <!-- Le 1 -->
        <div class="step-content <?= $viewData['active'] === 'step1' ? 'active' : '' ?>" id="step1">


            <div class="section">

                <div class="section-header">

                    <div class="section-number">1</div>

                    <div>
                        <div class="section-title">
                            Identité de l'élève
                        </div>

                        <div class="section-subtitle">
                            Informations d'état civil
                        </div>
                    </div>

                </div>

                <div class="form-grid">

                    <div class="form-group">

                        <label class="form-label">Prénom</label>

                        <input name="prenom" type="text" class="form-input" placeholder="Prénom de l'élève"
                            value="<?= $viewData['eleve']?->prenom ?? '' ?>">

                    </div>

                    <div class="form-group">

                        <label class="form-label">Nom</label>

                        <input name="nom" type="text" class="form-input" placeholder="Nom de famille"
                            value="<?= $viewData['eleve']?->nom ?? '' ?>">

                    </div>

                    <div class="form-group">

                        <label class="form-label">Sexe</label>

                        <select class="form-select" name="sexe">

                            <option value="">Sélectionner...</option>

                            <option value="F" <?= ($viewData['eleve']?->sexe === 'F') ? 'selected' : '' ?>>
                                Féminin
                            </option>

                            <option value="M" <?= ($viewData['eleve']?->sexe === 'M') ? 'selected' : '' ?>>
                                Masculin
                            </option>

                        </select>

                    </div>

                    <div class="form-group">

                        <label class="form-label">Date de naissance</label>

                        <input name="datNaiss" type="date" class="form-input"
                            value="<?= $viewData['eleve']?->datNaiss ?? '' ?>">

                    </div>

                    <div class="form-group full-width">

                        <label class="form-label">Lieu de naissance</label>

                        <input name="lieuNaiss" type="text" class="form-input" placeholder="Ville, Pays"
                            value="<?= $viewData['eleve']?->lieuNaiss ?? '' ?>">

                    </div>

                </div>
            </div>


            <div class="section">

                <div class="section-header">

                    <div class="section-number">2</div>

                    <div>
                        <div class="section-title">
                            Affectation scolaire
                        </div>

                        <div class="section-subtitle">
                            Établissement, niveau et classe
                        </div>
                    </div>

                </div>


                <div class="form-grid">

                    <div class="form-group">
                        <label class="form-label"> Établissement </label>
                        <select name="etablissement" class="form-select">
                            <option value=""> Toutes les établissements </option>
                            <option value="1"> Groupe Scolaire Les Almadies </option>
                            <option value="2"> Institution Sainte-Marie </option>
                            <option value="3"> Cours Privé Excellence </option>
                        </select>
                    </div>


                    <div class="form-group">
                        <label class="form-label"> Niveau </label>
                        <select name="niveau" class="form-select">
                            <option value=""> Sélectionner un niveau </option>
                            <?php foreach ($viewData['classes'] as $classe): ?>
                                <option value="<?= $classe->getId() ?>" <?= $classesSelectionner == $classe->getId() ? 'selected' : '' ?>>
                                    <!-- <?= $classe->getNomNiveau() ?> -->
                                    <?= $classe->getNomNiveau() ?>
                                </option>
                            <?php endforeach ?>
                        </select>

                    </div>


                    <div class="form-group full-width">
                        <label class="form-label"> Classe <span class="optional"> (facultatif) </span> </label>
                        <select name="classe" class="form-select">
                            <option value=""> Non chargé </option>
                            <option value="1"> CM2 A </option>
                            <option value="2"> CM2 B </option>
                        </select>
                    </div>

                </div>

            </div>

        </div>














        <!-- Le 2 -->
        <div class="step-content <?= $viewData['active'] === 'step2' ? 'active' : '' ?>" id="step2">

            <div class="section">

                <div class="section-header">

                    <div class="section-number">2</div>

                    <div>
                        <div class="section-title">
                            Responsable légal
                        </div>

                        <div class="section-subtitle">
                            Contact et prise en charge
                        </div>
                    </div>

                </div>


                <div class="form-grid">

                    <div class="form-group">

                        <label class="form-label">Nom complet</label>

                        <input name="nomresponsable" type="text" class="form-input" placeholder="Nom du responsable"
                            value="<?= $viewData['responsable']?->nomresponsable ?? '' ?>">

                    </div>

                    <div class="form-group">

                        <label class="form-label">Téléphone</label>

                        <input name="telephone" type="tel" class="form-input" placeholder="+221 77 000 00 00"
                            value="<?= $viewData['responsable']?->telephone ?? '' ?>">

                    </div>

                    <div class="form-group">

                        <label class="form-label">Email <span class="optional">(facultatif)</span></label>

                        <input name="email" type="text" class="form-input" placeholder="email@exemple.com"
                            value="<?= $viewData['responsable']?->email ?? '' ?>">

                    </div>

                    <div class="form-group">

                        <label class="form-label">Adresse <span class="optional">(facultatif)</span></label>

                        <input name="adresse" type="text" class="form-input" placeholder="Adresse complète"
                            value="<?= $viewData['responsable']?->adresse ?? '' ?>">

                    </div>

                    <div class="form-group">

                        <label class="form-label">Bourse</label>

                        <select name="bourse" class="form-select">

                            <option value="aucune">Aucune</option>
                            <option value="partielle">Bourse partielle</option>
                            <option value="totale">Bourse totale</option>

                        </select>

                    </div>

                </div>

            </div>

        </div>










        <!-- Le 3 -->

        <div class="step-content <?= $viewData['active'] === 'step3' ? 'active' : '' ?>" id="step3">

            <div class="section">

                <div class="section-header">

                    <div class="section-number">3</div>

                    <div>

                        <div class="section-title">
                            Pièces justificatives
                        </div>

                        <div class="section-subtitle">
                            Ajoutez les pièces justificatives obligatoires au dossier de l'apprenant
                        </div>

                    </div>

                </div>

                <div class="upload-grid">

                    <div class="upload-card">

                        <div class="upload-card-header">

                            <div class="upload-card-icon">📄</div>

                            <div class="upload-badge">
                                <?= !empty($viewData['document']?->extrait_naissance)
                                    ? 'Déposé'
                                    : 'Obligatoire' ?>
                            </div>

                        </div>

                        <div class="upload-card-title">
                            Extrait de naissance
                        </div>

                        <div class="upload-card-desc">
                            Copie de l'acte de naissance de l'élève
                        </div>

                        <div class="upload-card-note">

                            <?php if (!empty($viewData['document']?->extrait_naissance)): ?>

                                Déposé :
                                <?= htmlspecialchars(
                                    $viewData['document']->extrait_naissance,
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>

                            <?php else: ?>

                                À fournir

                            <?php endif; ?>

                        </div>

                        <label class="upload-btn" style="display:inline-block; text-align:center; cursor:pointer;">

                            Choisir un fichier

                            <input type="file" name="extrait_naissance" style="display:none;">

                        </label>

                    </div>


                    <div class="upload-card">

                        <div class="upload-card-header">

                            <div class="upload-card-icon">📄</div>

                            <div class="upload-badge">
                                <?= !empty($viewData['document']?->certificat_medical)
                                    ? 'Déposé'
                                    : 'Obligatoire' ?>
                            </div>

                        </div>

                        <div class="upload-card-title">
                            Certificat médical
                        </div>

                        <div class="upload-card-desc">
                            Certificat attestant de l'aptitude scolaire
                        </div>

                        <div class="upload-card-note">

                            <?php if (!empty($viewData['document']?->certificat_medical)): ?>

                                Déposé :
                                <?= htmlspecialchars(
                                    $viewData['document']->certificat_medical,
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>

                            <?php else: ?>

                                À fournir

                            <?php endif; ?>

                        </div>

                        <label class="upload-btn" style="display:inline-block; text-align:center; cursor:pointer;">

                            Choisir un fichier

                            <input type="file" name="certificat_medical" style="display:none;">

                        </label>

                    </div>


                    <div class="upload-card">

                        <div class="upload-card-header">

                            <div class="upload-card-icon">📄</div>

                            <div class="upload-badge">
                                <?= !empty($viewData['document']?->bulletin)
                                    ? 'Déposé'
                                    : 'Obligatoire' ?>
                            </div>

                        </div>

                        <div class="upload-card-title">
                            Bulletin du dernier trimestre
                        </div>

                        <div class="upload-card-desc">
                            Dernier bulletin scolaire de l'élève
                        </div>

                        <div class="upload-card-note">

                            <?php if (!empty($viewData['document']?->bulletin)): ?>

                                Déposé :
                                <?= htmlspecialchars(
                                    $viewData['document']->bulletin,
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>

                            <?php else: ?>

                                À fournir

                            <?php endif; ?>

                        </div>

                        <label class="upload-btn" style="display:inline-block; text-align:center; cursor:pointer;">

                            Choisir un fichier

                            <input type="file" name="bulletin" style="display:none;">

                        </label>

                    </div>


                    <div class="upload-card">

                        <div class="upload-card-header">

                            <div class="upload-card-icon">📄</div>

                            <div class="upload-badge">
                                <?= !empty($viewData['document']?->photo_identite)
                                    ? 'Déposé'
                                    : 'Obligatoire' ?>
                            </div>

                        </div>

                        <div class="upload-card-title">
                            Photo d'identité
                        </div>

                        <div class="upload-card-desc">
                            Photo récente format identité
                        </div>

                        <div class="upload-card-note">

                            <?php if (!empty($viewData['document']?->photo_identite)): ?>

                                Déposé :
                                <?= htmlspecialchars(
                                    $viewData['document']->photo_identite,
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>

                            <?php else: ?>

                                À fournir

                            <?php endif; ?>

                        </div>

                        <label class="upload-btn" style="display:inline-block; text-align:center; cursor:pointer;">

                            Choisir un fichier

                            <input type="file" name="photo_identite" style="display:none;">

                        </label>

                    </div>

                </div>

            </div>

        </div>









        <!-- Le 4 -->

        <div class="step-content <?= $viewData['active'] === 'step4' ? 'active' : '' ?>" id="step4">

            <div class="section">

                <div class="section-header">

                    <div class="section-number">4</div>

                    <div>

                        <div class="section-title">
                            Vérification du dossier
                        </div>

                        <div class="section-subtitle">
                            Contrôlez les informations avant l'envoi
                        </div>

                    </div>

                </div>

                <div class="summary-card">

                    <div class="summary-header">

                        <div>

                            <div class="summary-avatar">

                                <?= strtoupper(
                                    substr($viewData['eleve']->prenom, 0, 1) .
                                    substr($viewData['eleve']->nom, 0, 1)
                                ) ?>

                            </div>

                            <div>

                                <div class="summary-name">

                                    <?= htmlspecialchars(
                                        $viewData['eleve']->prenom . ' ' .
                                        $viewData['eleve']->nom,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>

                                </div>

                                <div class="summary-school">

                                    <?= htmlspecialchars(
                                        $viewData['classe']->etablissement,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>

                                    ·

                                    <?= htmlspecialchars(
                                        $viewData['classe']->niveau,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>

                                </div>

                            </div>

                        </div>

                        <div class="summary-status">
                            Préinscription
                        </div>

                    </div>

                    <div class="summary-grid">

                        <div class="summary-item">

                            <div class="summary-item-label">
                                Naissance
                            </div>

                            <div class="summary-item-value">

                                <?= htmlspecialchars(
                                    $viewData['eleve']->datNaiss,
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>

                            </div>

                        </div>

                        <div class="summary-item">

                            <div class="summary-item-label">
                                Responsable
                            </div>

                            <div class="summary-item-value">

                                <?= htmlspecialchars(
                                    $viewData['responsable']->nomresponsable,
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>

                                ·

                                <?= htmlspecialchars(
                                    $viewData['responsable']->telephone,
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>

                            </div>

                        </div>

                        <div class="summary-item">

                            <div class="summary-item-label">
                                Classe
                            </div>

                            <div class="summary-item-value">

                                <?= htmlspecialchars(
                                    $viewData['classe']->classe,
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>

                            </div>

                        </div>

                        <div class="summary-item">

                            <div class="summary-item-label">
                                Pièces justificatives
                            </div>

                            <div class="summary-item-value">

                                Extrait de naissance :
                                <?= htmlspecialchars($viewData['document']->extrait_naissance, ENT_QUOTES, 'UTF-8') ?>
                                <br>

                                Certificat médical :
                                <?= htmlspecialchars($viewData['document']->certificat_medical, ENT_QUOTES, 'UTF-8') ?>
                                <br>

                                Bulletin :
                                <?= htmlspecialchars($viewData['document']->bulletin, ENT_QUOTES, 'UTF-8') ?>
                                <br>

                                Photo d'identité :
                                <?= htmlspecialchars($viewData['document']->photo_identite, ENT_QUOTES, 'UTF-8') ?>

                            </div>

                        </div>

                        <div class="summary-item">

                            <div class="summary-item-label">
                                Bourse
                            </div>

                            <div class="summary-item-value">

                                <?= htmlspecialchars(
                                    $viewData['bourse']->bourse,
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>

                            </div>

                        </div>

                    </div>

                    <div class="summary-info">

                        <div class="summary-info-icon">
                            ✓
                        </div>

                        <div class="summary-info-text">

                            Le dossier sera créé « En étude ».
                            Il devra être accepté avant l'encaissement
                            des frais d'inscription.

                        </div>

                    </div>

                </div>

            </div>

        </div>

        </div>












        <footer class="footer">

            <button class="btn btn-secondary" type="submit" name="action" value="precedent">
                ← Précédent
            </button>

            <div style="display: flex; gap: 12px;">

                <button class="btn btn-primary" type="submit" name="action" value="suivant">
                    Continuer →
                </button>

                <button class="btn btn-primary" name="save" type="submit" value="env" id="btnSave"
                    style="display: none;">
                    ✓ Créer le dossier
                </button>

            </div>

        </footer>







    </form>


</body>

</html>