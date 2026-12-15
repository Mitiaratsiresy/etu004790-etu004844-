<?php

namespace app\controllers;

use Flight;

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
            $this->page('home', [], 'Accueil');
        }
    }
