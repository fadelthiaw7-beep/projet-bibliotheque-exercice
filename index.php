<?php

require './autoload.php';

use App\classes\Auteur;
use App\classes\Livre;
use App\classes\Categorie;
use App\classes\Bibliotheque;
use App\classes\Utilisateur;

use App\enum\CategorieEnum;
use App\Trait\FileLogger;
use App\Exception\AucunExemplaireDisponibleException;
use App\Trait\LoggerTrait;

$logger = new FileLogger();

$auteur1 = new Auteur("Victor Hugo");
$auteur2 = new Auteur("Jules Verne");

$roman = new Categorie(CategorieEnum::ROMAN);
$science = new Categorie(CategorieEnum::SCIENCE);

$livre1 = new Livre("Les Misérables", $auteur1, $roman);
$livre2 = new Livre("20 000 lieues sous les mers", $auteur2, $science);

$biblio = new Bibliotheque("Bibliothèque Municipale", $logger);
$biblio->ajouterLivre($livre1);
$biblio->ajouterLivre($livre2);

$biblio->afficherTousLesLivresDisponibles();

$user = new Utilisateur("Fallou", "fallou@mail.com", $logger);

try {
    $user->emprunter($biblio, $livre1);
} catch (AucunExemplaireDisponibleException $e) {
    echo "Erreur : " . $e->getMessage();
}

$user->afficherLivresEmpruntés();
$biblio->afficherTousLesLivresDisponibles();
