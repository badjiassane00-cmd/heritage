<?php

require __DIR__ . '/vendor/autoload.php';

use App\Entity\DTO\CommandeDTO;
use App\Model\CommandeRepository;

$dto = new CommandeDTO(
    prixFinal: 5000,
    reductionAppliquee: true,
);

$repository = new CommandeRepository();
$id = $repository->insertCommande($dto);

echo "Commande enregistrée ";