<?php

declare(strict_types=1);

namespace App\classes;

use App\Enum\categorieEnum;
use App\classes\livre;

class categorie
{
    private categorieEnum $libelle;
    private array $livres = [];

    public function __construct(categorieEnum $libelle)
    {
        $this->libelle = $libelle;
    }

    public function getLibelle(): categorieEnum
    {
        return $this->libelle;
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
