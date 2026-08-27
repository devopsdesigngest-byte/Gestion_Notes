<?php
namespace App\Model\Entity;
class StatusTransfert
{

    private ?int $id;
    private ?string $type;

    public function __construct(?int $id, ?string $type)
    {
        $this->id = $id;
        $this->setType($type);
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

    // public function getId(): ?int
    // {
    //     return $this->id;
    // }

    // public function setId(?int $id): void
    // {
    //     if ($id > 0) {
    //         $this->id = $id;
    //     }
    // }

    // public function getType(): ?string
    // {
    //     return $this->type;
    // }

    // public function setType(?string $type): void
    // {
    //     if ($type === 'entrant' || $type === 'sortant') {
    //         $this->type = $type;
    //     }
    // }

    public static function toEntity(\stdClass $obj): self
    {
        return new self(id: $obj->statustransfert, type: $obj->type);
    }
}