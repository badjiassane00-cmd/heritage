<?php

namespace App\Model;

use App\Core\Database;
use App\Core\SingletonTrait;
use App\Entity\Commande;

class CommandeRepository
{
    use SingletonTrait;

    private Database $database;

    private function __construct()
    {
        $this->database = new Database();
    }

    public function insertCommande(Commande $commande): int
    {
        $sql = 'INSERT INTO commandes (prix_initial, prix_final, reduction_appliquee)
                VALUES (:prix_initial, :prix_final, :reduction_appliquee)
                RETURNING id';

        $id = $this->database->executeUpdate($sql, [
            ':prix_initial' => $commande->getPrixInitial(),
            ':prix_final' => $commande->getPrixFinal(),
            ':reduction_appliquee' => $commande->isReductionAppliquee(),
        ]);

        return (int) $id;
    }
}