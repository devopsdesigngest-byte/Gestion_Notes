<?php

class Transfert {
    
    private ?int $id;
    private int $type;
    private StatusTransfert $statusTransfert;
    private array $inscription = [];

    public function __construct(?int $id, string $type) {
        $this->id = $id;
        $this->type = $type;
        $this->inscription = [];        
    }

    public function getId(): ?int {
        return $this->id;
    }
    public function setId(int $id): void {
        $this->id = $id;
    }

    public function getType(): string {
        return $this->type;
    }
    public function setType(string $type): void {
        if($trnasfert == "sortant" || $transfert == "entrant")
            $this->type = $type;
    }

    public function getInscription(): array {
        return $this->inscription;
    }

}