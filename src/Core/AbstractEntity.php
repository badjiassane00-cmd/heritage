<?php

namespace App\Core;

class AbstractEntity
{
    private int $id;
    private \DateTimeImmutable $dateCreation;

    public function __construct(?\DateTimeImmutable $dateCreation = null)
    {
        $this->dateCreation = $dateCreation ?? new \DateTimeImmutable();
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getDateCreation(): \DateTimeImmutable
    {
        return $this->dateCreation;
    }
}