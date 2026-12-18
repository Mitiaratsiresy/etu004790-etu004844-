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

    public static function fiche_produit(PDO $pdo, int $id): ?array
    {
        $stmt = $pdo->prepare('SELECT * FROM produit WHERE id = ?');
        $stmt->execute([$id]);
        $produit = $stmt->fetch();

        return $produit ?: null;
    }
}
