<?php

class Transfert
{

    private ?int $id;

    private Inscription $inscription;

    private StatusTransfert $statusTransfert;

    public function __construct(?int $id, Inscription $inscription, StatusTransfert $statusTransfert)
    {
        $this->id = $id;
        $this->inscription = $inscription;
        $this->statusTransfert = $statusTransfert;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        if ($id > 0) {
            $this->id = $id;
        }
    }

    public function getInscription(): Inscription
    {
        return $this->inscription;
    }

    public function setInscription(Inscription $inscription): void
    {
        $this->inscription = $inscription;
    }

    public function getStatusTransfert(): StatusTransfert
    {
        return $this->statusTransfert;
    }

    public function setStatusTransfert(StatusTransfert $statusTransfert): void
    {
        $this->statusTransfert = $statusTransfert;
    }
}
