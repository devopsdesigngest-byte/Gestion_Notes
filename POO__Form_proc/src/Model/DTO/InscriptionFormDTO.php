<?php

class InscriptionFormDTO
{
    public function __construct(
        public readonly string $prenom = '',
        public readonly string $nom = '',
        public readonly string $sexe = '',
        public readonly ?string $dateNaissance = null, 
        public readonly string $lieuNaissance = '',

        public readonly ?int $etablissementId = null,
        public readonly ?int $niveauId = null,
        public readonly ?int $classeId = null,

        public readonly string $nomResponsable = '',
        public readonly string $telephone = '',
        public readonly string $email = '',
        public readonly string $adresse = '',
        public readonly string $bourse = 'aucune', 
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            prenom: (string) ($data['prenom'] ?? ''),
            nom: (string) ($data['nom'] ?? ''),
            sexe: (string) ($data['sexe'] ?? ''),
            dateNaissance: $data['datNaiss'] ?? $data['dateNaissance'] ?? null,
            lieuNaissance: (string) ($data['lieuNaiss'] ?? $data['lieuNaissance'] ?? ''),
            etablissementId: isset($data['etablissement']) && $data['etablissement'] !== ''
                ? (int) $data['etablissement'] : ($data['etablissementId'] ?? null),
            niveauId: isset($data['niveau']) && $data['niveau'] !== ''
                ? (int) $data['niveau'] : ($data['niveauId'] ?? null),
            classeId: isset($data['classe']) && $data['classe'] !== ''
                ? (int) $data['classe'] : ($data['classeId'] ?? null),
            nomResponsable: (string) ($data['nomresponsable'] ?? $data['nomResponsable'] ?? ''),
            telephone: (string) ($data['telephone'] ?? ''),
            email: (string) ($data['email'] ?? ''),
            adresse: (string) ($data['adresse'] ?? ''),
            bourse: (string) ($data['bourse'] ?? 'aucune'),
        );
    }
    public function toArray(): array
    {
        return [
            'prenom' => $this->prenom,
            'nom' => $this->nom,
            'sexe' => $this->sexe,
            'datNaiss' => $this->dateNaissance,
            'lieuNaiss' => $this->lieuNaissance,
            'etablissement' => $this->etablissementId,
            'niveau' => $this->niveauId,
            'classe' => $this->classeId,
            'nomresponsable' => $this->nomResponsable,
            'telephone' => $this->telephone,
            'email' => $this->email,
            'adresse' => $this->adresse,
            'bourse' => $this->bourse,
        ];
    }

    public function withMergedData(array $newData): self
    {
        return self::fromArray(array_merge($this->toArray(), $newData));
    }

    public function hasBourse(): bool
    {
        return $this->bourse !== '' && $this->bourse !== 'aucune';
    }
}
