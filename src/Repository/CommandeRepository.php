<?php

namespace App\Model;

use App\Core\Database;
use App\Entity\CommandeDTO;

class CommandeRepository
{
    public function insertCommande(CommandeDTO $dto): int
    {
        $sql = 'INSERT INTO commande (prix_final, reduction_appliquee)
                VALUES (:prix_final, :reduction_appliquee)
                RETURNING id';

        $result = Database::executeQuery($sql, [
            'prix_final' => $dto->prixFinal,
            'reduction_appliquee' => $dto->reductionAppliquee,
        ]);

        return (int) $result->id;
    }
}