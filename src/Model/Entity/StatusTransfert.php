<?php

class StatusTransfert
{

    private ?int $id;
    private string $type;

    public function __construct(?int $id, string $type)
    {
        $this->id = $id;
        $this->setType($type);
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

    public function getType(): string
    {
        return $this->type;
    }

    public function setType(string $type): void
    {
        if ($type === 'entrant' || $type === 'sortant') {
            $this->type = $type;
        }
    }
}