<?php
require __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/controllers/ShopController.php';
require_once __DIR__ . '/../app/models/Categorie.php';
require_once __DIR__ . '/../app/models/Produit.php';

Flight::set('flight.views.path', __DIR__ . '/../app/views');

Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

Flight::route('/', function () {
    $controller = new \app\controllers\ShopController();
    $controller->home();
});

Flight::route('/categorie/@id', function ($id) {
    $controller = new \app\controllers\ShopController();
    $controller->categorie((int) $id);
});

Flight::route('/produit/@id:[0-9]+', function ($id) {
    $controller = new \app\controllers\ShopController();
    $controller->produit((int) $id);
});


Flight::start();