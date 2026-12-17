<?php

namespace app\controllers;

use Flight;
use app\models\Categorie;

class ShopController
    {
        public function page($vue, $donnees = [], $titre = 'Hexashop')
        {
            Flight::render('partials/header', ['categories' => $donnees['categories'] ?? []], 'header');
            Flight::render('partials/footer', [], 'footer');
            Flight::render($vue, $donnees, 'contenu');

            $donnees['titre'] = $titre;
            Flight::render('layout', $donnees);
        }

        public function home()
        {
            $categories = Categorie::getAll(Flight::db());

            $this->page('home', ['categories' => $categories], 'Accueil');
        }
    }
