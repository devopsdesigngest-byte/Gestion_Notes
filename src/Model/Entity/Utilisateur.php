<?php
require_once dirname(__DIR__) . "/Entity/Role.php";

class Utilisateur
{

    private int $id;
    private string $nom;
    private string $prenom;
    private string $email;
    private string $mot_de_passe;

    private Role $role;

    public function __construct(int $id, string $nom, string $prenom, string $email, string $mot_de_passe, Role $role)
    {
        $this->id = $id;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->email = $email;
        $this->mot_de_passe = $mot_de_passe;
        $this->role = $role;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function setNom(string $nom): void
    {
        $this->nom = $nom;
    }


    public function getPrenom(): string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): void
    {
        $this->prenom = $prenom;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function getMotDePasse(): string
    {
        return $this->mot_de_passe;
    }

    public function setMotDePasse(string $mot_de_passe): void
    {
        $this->mot_de_passe = $mot_de_passe;
    }

    public function getRole(): Role
    {
        return $this->role;
    }

    public function setRole(Role $role): void
    {
        $this->role = $role;
    }

    public static function toEntity(stdClass $obj): self
    {
        return new self(id: $obj->utilisateur, nom: $obj->nomutilisateur, prenom: $obj->prenomutilisateur, email: $obj->email, mot_de_passe: $obj->mot_de_passe, role: Role::toEntity($obj));
    }
}