<?php

require __DIR__ . '/vendor/autoload.php';

use App\Entity\DTO\CommandeDTO;
use App\Service\CommandeService;

$dto = new CommandeDTO(
    prixInitial: 5000,
    codePromo: 'PROMO10',
);

$service = CommandeService::getInstance();
$id = $service->passerCommande($dto);

echo "Commande enregistrée ";