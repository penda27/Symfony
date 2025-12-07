<?php

namespace App\Entity;

class Departement
{
    private ?int $id = null;
    private string $name;

    public function __construct(string $name)
    {
        $this->name = $name;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

   public function __toString(): string
    {
        return "ID: " . $this->id . " Name: " . $this->name;
    }

}
