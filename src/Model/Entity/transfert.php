<?php

namespace App\Model\Entity;
class Transfert {
    private ?int $id;
    private StatusTransfert $statusTransfert;
    private array $inscription = [];

    public function __construct(?int $id) {
        $this->id = $id;
        $this->inscription = [];        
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

    // public function getType(): string {
    //     return $this->type;
    // }
    // public function setType(string $type): void {
    //     if($trnasfert == "sortant" || $transfert == "entrant")
    //         $this->type = $type;
    // }

    // public function getInscription(): array {
    //     return $this->inscription;
    // }

    public static function toEntity(\stdClass $obj): self
    {
        return new self(id: $obj->transfert);
    }

}