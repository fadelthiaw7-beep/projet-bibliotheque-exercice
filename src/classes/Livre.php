<?php

declare(strict_types=1);
namespace App\classes;
class Livre
{
    private static int $compteur = 0;

    private string $titre;
    private Auteur $auteur;
    private categorie $categorie;

    public function __construct(string $titre, Auteur $auteur, categorie $categorie)
    {
        $this->titre = $titre;
        $this->auteur = $auteur;
        $this->categorie = $categorie;

        self::$compteur++;

        $auteur->ajouterLivre($this);
        $categorie->ajouterLivre($this);
    }

    public function getDescription(): string
    {
        return "{$this->titre} - {$this->auteur->getNom()} ({$this->categorie->getLibelle()->value})";
    }

    public static function getCompteur(): int
    {
        return self::$compteur;
    }

    public function getAuteur(): Auteur
    {
        return $this->auteur;
    }

    public function getCategorie(): Categorie
    {
        return $this->categorie;
    }
}

