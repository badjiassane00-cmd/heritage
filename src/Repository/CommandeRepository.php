<?php

namespace App\Model;

use App\Core\Database;
use App\Entity\Commande;

class CommandeRepository
{
    private Database $database;

    public function __construct()
    {
        $this->database = new Database();
    }

    public function insertCommande(Commande $commande): int
    {
        $sql = 'INSERT INTO commande (prix_final, reduction_appliquee)
                VALUES (:prix_final, :reduction_appliquee)
                RETURNING id';

        $result = $this->database->executeQuery($sql, [
            'prix_final' => $commande->getPrixFinal(),
            'reduction_appliquee' => $commande->isReductionAppliquee(),
        ]);

        return (int) $result->id;
    }
}