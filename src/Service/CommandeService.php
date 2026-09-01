<?php

namespace App\Service;

use App\Core\SingletonTrait;
use App\Entity\Commande;
use App\Entity\DTO\CommandeDTO;
use App\Model\CommandeRepository;

class CommandeService
{
    use SingletonTrait;

    private function __construct()
    {
    }

    public function passerCommande(CommandeDTO $dto): Commande
    {
        $prixFinal = $dto->prixInitial;
        $reductionAppliquee = false;

        if ($this->codePromoEstValide($dto->codePromo)) {
            $prixFinal = $dto->prixInitial * 0.9;
            $reductionAppliquee = true;
        }

        $commande = new Commande(
            prixInitial: $dto->prixInitial,
            prixFinal: $prixFinal,
            reductionAppliquee: $reductionAppliquee
        );

        $id = CommandeRepository::getInstance()->insertCommande($commande);
        $commande->setId($id);

        return $commande;
    }

    private function codePromoEstValide(?string $codePromo): bool
    {
        if ($codePromo === null) {
            return false;
        }

        return trim($codePromo) === 'PROMO10';
    }
}