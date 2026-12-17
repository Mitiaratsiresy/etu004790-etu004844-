<?php

namespace app\models;

use PDO;

class Categorie
{
    public static function getAll(PDO $pdo): array
    {
        $stmt = $pdo->query('SELECT id, nom FROM categorie ORDER BY id');
        return $stmt->fetchAll();
    }
}
