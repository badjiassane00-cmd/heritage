<?php

namespace App\Core;

use PDO;
use PDOException;
use PDOStatement;

class Database
{
    private PDO $pdo;

    public function __construct()
    {
        $dsn = "pgsql:host=localhost;dbname=commande_produit";

        try {
            $this->pdo = new PDO($dsn, "postgres", "narutobadji");
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            error_log("Connexion PostgreSQL échouée : " . $e->getMessage());
            throw $e;
        }
    }

    public function query(string $sql, bool $single = true): mixed
    {
        $query = $this->pdo->query($sql);
        return $single ? $query->fetch(PDO::FETCH_OBJ) : $query->fetchAll(PDO::FETCH_OBJ);
    }

    private function prepare(string $sql, array $datas): PDOStatement
    {
        $prepare = $this->pdo->prepare($sql);
        $prepare->execute($datas);
        return $prepare;
    }

    public function executeQuery(string $sql, array $datas, bool $single = true): mixed
    {
        $statement = $this->prepare($sql, $datas);
        return $single ? $statement->fetch(PDO::FETCH_OBJ) : $statement->fetchAll(PDO::FETCH_OBJ);
    }

    public function executeUpdate(string $sql, array $datas): int|string
    {
        $statement = $this->prepare($sql, $datas);
        return (str_starts_with(strtoupper(trim($sql)), 'INSERT')) ? $this->pdo->lastInsertId() : $statement->rowCount();
    }

    public function getAllData(string $tableName): array
    {
        $sql = "SELECT * FROM $tableName";
        return $this->query($sql, false);
    }
}