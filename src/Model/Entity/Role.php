<?php
namespace App\Model\Entity;
use App\Model\Entity\Utilisateur;
use stdClass;
class Role {
    
    private ?int $id;
    private ?string $libelle;
    private array $utilisateurs = [];

    public function __construct(?int $id = null, ?string $libelle = null) {
        $this->id = $id;
        $this->libelle = $libelle;
        $this->utilisateurs = [];
    }


    public function __call($method, $arguments)
    {
        if (str_starts_with($method, 'get')) {
            $propriete = lcfirst(substr($method, 3));
            return $this->$propriete;
        }
        if (str_starts_with($method, 'set')) {
            $propriete = lcfirst(substr($method, 3));
            $this->$propriete = $arguments[0];
            return;
        }
    }

    // public function getId(): ?int {
    //     return $this->id;
    // }
    // public function setId(?int $id): void {
    //     $this->id = $id;
    // }

    // public function getLibelle(): ?string {
    //     return $this->libelle;
    // }
    // public function setLibelle(?string $libelle): void {
    //     $this->libelle = $libelle;
    // }

    // public function getUtilisateurs(): array {
    //     return $this->utilisateurs;
    // }

    // public function ajouterUtilisateur(Utilisateur $utilisateurs): void { 
    //     $this->utilisateurs[] = $utilisateurs; 
    // }

    public static function toEntity(stdClass $obj) : self {
        return new self(
            id: $obj->role,
            libelle: $obj->libelle
        );
    }

}