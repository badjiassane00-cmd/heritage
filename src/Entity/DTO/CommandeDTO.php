<?php

namespace App\Entity\DTO;

readonly class CommandeDTO
{
    public function __construct(
        public float $prixInitial,
        public ?string $codePromo = null,
    ) {
    }
}