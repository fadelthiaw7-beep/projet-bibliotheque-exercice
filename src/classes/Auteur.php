<?php

namespace App\classes;

class Auteur extends Personne
{
    private array $livres = [];

    public function getType(): string
    {
        return 'Auteur';
    }

    public function ajouterLivre(Livre $livre): void
    {
        $this->livres[] = $livre;
    }

    public function getLivres(): array
    {
        return $this->livres;
    }
}
