<?php

declare(strict_types=1);
namespace App\classes;
use App\Trait\LoggerTrait;
use App\Trait\LoggerInterface;
use App\Trait\FileLogger;



class Bibliotheque
{
    use LoggerTrait;

    private string $nom;
    private array $exemplaires = [];

    public function __construct(string $nom, LoggerInterface $logger)
    {
        $this->nom = $nom;
        $this->setLogger($logger);
    }

    public function ajouterLivre(Livre $livre): void
    {
        $this->exemplaires[] = ExemplaireLivre::creer($livre);
        $this->logger->log("Livre ajouté : " . $livre->getDescription());
    }

    public function getExemplaireDisponible(Livre $livre): ?ExemplaireLivre
    {
        foreach ($this->exemplaires as $exemplaire) {
            if ($exemplaire->getLivre() === $livre && $exemplaire->estDisponible()) {
                return $exemplaire;
            }
        }
        return null;
    }

    public function afficherTousLesLivresDisponibles(): void
    {
        echo "<h3>Livres disponibles</h3>";
        foreach ($this->exemplaires as $ex) {
            if ($ex->estDisponible()) {
                echo "- " . $ex->getLivre()->getDescription() . "<br>";
            }
        }
    }

    public function rechercherParAuteur(Auteur $auteur): array
    {
        return array_filter($this->exemplaires, fn($e) =>
            $e->getLivre()->getAuteur() === $auteur
        );
    }

    public function rechercherParCategorie(Categorie $categorie): array
    {
        return array_filter($this->exemplaires, fn($e) =>
            $e->getLivre()->getCategorie() === $categorie
        );
    }
}

