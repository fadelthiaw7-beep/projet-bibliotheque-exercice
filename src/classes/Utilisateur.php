<?php

declare(strict_types=1);

namespace App\classes;

use App\Trait\LoggerTrait;
use App\Trait\LoggerInterface;
use App\Exception\AucunExemplaireDisponibleException;

class Utilisateur extends Personne
{
    use LoggerTrait;

    private string $email;
    private array $emprunts = [];

    public function __construct(string $nom, string $email, LoggerInterface $logger)
    {
        parent::__construct($nom);
        $this->email = $email;
        $this->setLogger($logger);
    }

    public function getType(): string
    {
        return 'Utilisateur';
    }

    public function emprunter(Bibliotheque $bibliotheque, Livre $livre): void
    {
        $exemplaire = $bibliotheque->getExemplaireDisponible($livre);

        if (!$exemplaire) {
            throw new AucunExemplaireDisponibleException("Aucun exemplaire disponible.");
        }

        $exemplaire->marquerEmprunte();
        $this->emprunts[] = $exemplaire;

        $this->logger->log("{$this->getNom()} a emprunté {$livre->getDescription()}");
    }

    public function afficherLivresEmpruntés(): void
    {
        echo "<h3>Livres empruntés par {$this->getNom()}</h3>";
        foreach ($this->emprunts as $e) {
            echo "- " . $e->getLivre()->getDescription() . "<br>";
        }
    }
}
