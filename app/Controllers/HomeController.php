<?php

declare(strict_types=1);

namespace App\Controllers;

use Flight;
use App\model\PharmacieModel;

class HomeController
{
    public function index(): void
    {
        try {
            $model = new PharmacieModel();

            $connected = $model->testConnection();
            if ($connected) {
                Flight::render('accueil', ['connected' => true]);
            } else {
                Flight::render('accueil', ['connected' => false]);
            }
            
            // var_dump($connected);

        } catch (\Throwable $e) {
            echo '<pre>';
            echo get_class($e) . "\n";
            echo $e->getMessage() . "\n";
            echo $e->getFile() . ':' . $e->getLine();
            echo '</pre>';
        }
    }

    public function accueil(): void
    {
        Flight::render('accueil');
    }

    public function register(): void
    {
        Flight::render('register');
    }

    public function login(): void
    {
        Flight::render('login');
    }

    public function home(): void
    {
        Flight::render('home');
    }
    
    
}
