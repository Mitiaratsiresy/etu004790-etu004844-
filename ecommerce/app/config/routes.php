<?php

use app\controllers\ShopController;


/** 
 * @var Router $router 
 * @var Engine $app
*/

if (empty($app) === true) {
    $app = Flight::app();
    }
    
Flight::register('mysql', PDO::class, [
    'mysql:unix_socket=/opt/lampp/var/mysql/mysql.sock;dbname=cooperative;charset=utf8mb4',
    'root',
    '',
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC],
]);

Flight::route('GET /', [ShopController::class, 'home']);

