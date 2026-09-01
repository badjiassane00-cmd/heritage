<?php

namespace App\Http;

use App\Core\SingletonTrait;
use App\Entity\Commande;
use App\Entity\DTO\CommandeDTO;
use App\Service\CommandeService;

class CommandeController
{
    use SingletonTrait;

    private function __construct()
    {
    }

    public function enregistrer(array $post): string
    {
        $prixInitial = isset($post['prix_initial']) ? (float) $post['prix_initial'] : 0.0;
        $codePromo = !empty($post['code_promo']) ? trim($post['code_promo']) : null;

        if ($prixInitial <= 0) {
            return "Erreur : le prix initial doit être supérieur à 0.";
        }

        $dto = new CommandeDTO(
            prixInitial: $prixInitial,
            codePromo: $codePromo
        );

        $commande = CommandeService::getInstance()->passerCommande($dto);

        return $this->formaterFacture($commande);
    }

    private function formaterFacture(Commande $commande): string
    {
        $facture  = "--- Facture ---\n";
        $facture .= "Commande n° : {$commande->getId()}\n";
        $facture .= "Prix initial : {$commande->getPrixInitial()} FCFA\n";
        $facture .= "Réduction appliquée : " . ($commande->isReductionAppliquee() ? "oui (-10%)" : "non") . "\n";
        $facture .= "Prix final : {$commande->getPrixFinal()} FCFA\n";

        return $facture;
    }
}