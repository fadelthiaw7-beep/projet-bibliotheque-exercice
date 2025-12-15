<?php

declare(strict_types=1);

namespace App\classes;

abstract class Personne
{
    private string $nom;

    public function __construct(string $nom)
    {
        $this->nom = $nom;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function setNom(string $nom): void
    {
        $this->nom = $nom;
    }

    abstract public function getType(): string;
}
