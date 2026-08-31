<?php

require __DIR__ . '/vendor/autoload.php';

use App\Entity\CommandeDTO;
use App\Model\CommandeRepository;


$dto = new CommandeDTO();
$dto->prixFinal = 5000;
$dto->reductionAppliquee = true;

$repository = new CommandeRepository();
$id = $repository->insertCommande($dto);

echo "Commande enregistrée " ;
