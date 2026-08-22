<?php

/**
 * Types de pièces justificatives attendues dans le dossier d'inscription.
 *
 * Toute la logique d'upload (vue + contrôleur) boucle sur DocumentType::cases()
 * au lieu d'avoir un bloc "if / elseif" par document : ajouter un document
 * consiste juste à ajouter un "case" ici.
 */
enum DocumentType: string
{
    case EXTRAIT_NAISSANCE = 'extrait_naissance';
    case CERTIFICAT_MEDICAL = 'certificat_medical';
    case ANCIENS_BULLETINS = 'anciens_bulletins';
    case PHOTOS_IDENTITE = 'photos_identite';

    public function label(): string
    {
        return match ($this) {
            self::EXTRAIT_NAISSANCE => 'Extrait de naissance',
            self::CERTIFICAT_MEDICAL => 'Certificat médical',
            self::ANCIENS_BULLETINS => 'Anciens bulletins',
            self::PHOTOS_IDENTITE => "Photos d'identité",
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::EXTRAIT_NAISSANCE => 'Copie lisible du document',
            self::CERTIFICAT_MEDICAL => 'Aptitude à la vie scolaire',
            self::ANCIENS_BULLETINS => 'Dernière année fréquentée',
            self::PHOTOS_IDENTITE => 'Deux photos récentes ou un document regroupé',
        };
    }

    public function isRequired(): bool
    {
        return match ($this) {
            self::EXTRAIT_NAISSANCE => true,
            default => false,
        };
    }

    /** Nom du champ <input type="file"> correspondant dans le formulaire. */
    public function fieldName(): string
    {
        return 'doc_' . $this->value;
    }
}
