<?php

class InscriptionFilterDTO
{
    public function __construct(
        public readonly ?int $classeId = null,
        public readonly ?string $status = null,
        public readonly ?string $search = null
    ) {

    }
}