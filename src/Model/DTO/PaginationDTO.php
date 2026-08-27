<?php
namespace App\Model\DTO;
class PaginationDTO
{

    public function __construct(
        public readonly int $page = 1,
        public readonly int $size = 5
    ) {

    }
}