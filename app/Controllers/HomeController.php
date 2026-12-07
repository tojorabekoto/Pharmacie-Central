<?php

declare(strict_types=1);

namespace App\Controllers;

use Flight;

class HomeController
{
    public function index(): void
    {
        $this->afficher('accueil', 'Accueil', ['version' => PHP_VERSION]);
    }

    public function bonjour(string $nom): void
    {
        $this->afficher('bonjour', 'Bonjour', ['nom' => urldecode($nom)]);
    }

    public function info(): void
    {
        Flight::json([
            'php' => PHP_VERSION,
            'framework' => 'Flight',
        ]);
    }

    private function afficher(string $vue, string $titre, array $donnees): void
    {
        Flight::render($vue, $donnees, 'contenu');
        Flight::render('layout', ['titre' => $titre]);
    }
}
