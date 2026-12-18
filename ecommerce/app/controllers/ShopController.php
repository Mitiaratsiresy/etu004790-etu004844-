<?php

namespace app\controllers;

use Flight;
use app\models\Categorie;
use app\models\Produit;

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

        public function categorie(int $id)
        {
            $categorieCourante = null;

            $categories = Categorie::getAll(Flight::db());
            $produits = Produit::produitsParCategorie(Flight::db(), $id);

            foreach ($categories as $categorie) {
                if ((int) $categorie['id'] === $id) {
                    $categorieCourante = $categorie;
                    break;
                }
            }

            if ($categorieCourante === null) {
                Flight::notFound();
                return;
            }

            $this->page('produits', [
                'categories' => $categories,
                'categorie' => $categorieCourante,
                'produits' => $produits
            ], $categorieCourante['nom']);
        }

        public function produit(int $id)
        {
            $categories = Categorie::getAll(Flight::db());
            $produit = Produit::fiche_produit(Flight::db(), $id);

            if ($produit == null) {
                Flight::notFound();
                return;
            }

            $this->page('fiche', [
                'categories' => $categories,
                'produit' => $produit
            ], $produit['nom']);
        }
    }
