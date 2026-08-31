<?php

namespace App\Model;

use App\Core\Database;
use App\Entity\DTO\CommandeDTO;

class CommandeRepository
{
    private Database $database;

    public function __construct()
    {
        $this->database = new Database();
    }

    public function insertCommande(CommandeDTO $dto): int
    {
        $sql = 'INSERT INTO commande (prix_final, reduction_appliquee)
                VALUES (:prix_final, :reduction_appliquee)
                RETURNING id';

        $result = $this->database->executeQuery($sql, [
            'prix_final' => $dto->prixFinal,
            'reduction_appliquee' => $dto->reductionAppliquee,
        ]);

        return (int) $result->id;
    }
}