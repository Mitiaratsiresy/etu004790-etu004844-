<?php

namespace app\models;

use PDO;

class Produit
{
    public static function produitsParCategorie(PDO $pdo, int $categorieId): array
    {
        $stmt = $pdo->prepare(
            'SELECT * FROM produit WHERE categorie_id = ? ORDER BY id'
        );
        $stmt->execute([$categorieId]);
        return $stmt->fetchAll();
    }
}
