<?php

namespace App\Entity\DTO;

readonly class CommandeDTO
{
    public function __construct(
        public float $prixFinal,
        public bool $reductionAppliquee,
    ) {
    }
}