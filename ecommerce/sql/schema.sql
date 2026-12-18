PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL
);

DELETE FROM categorie;

INSERT INTO categorie (nom) VALUES ('Men''s'), ('Women''s'), ('Kid''s');

CREATE TABLE IF NOT EXISTS produit (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prix REAL NOT NULL,
    description TEXT NOT NULL,
    note INTEGER,
    photo TEXT,
    categorie_id INTEGER NOT NULL,
    FOREIGN KEY (categorie_id) REFERENCES categorie(id)
);

Données de test pour la table produit (noms simples)
categorie_id : 4 = Men's, 5 = Women's, 6 = Kid's, 7 = Senior's (ids de shop.db)

DELETE FROM produit;

INSERT INTO produit (nom, prix, description, note, photo, categorie_id) VALUES
('Chemise', 35.00, 'Chemise en coton, coupe droite.', 4, 'men-01.jpg', 17),
('Baskets', 90.00, 'Baskets en cuir, confortables.', 5, 'men-02.jpg', 17),
('Veste', 120.00, 'Veste légère avec poches zippées.', 3, 'men-03.jpg', 17),
('Robe', 45.00, 'Robe légère à col V.', 5, 'women-01.jpg', 18),
('Veste', 75.00, 'Veste verte cintrée.', 4, 'women-02.jpg', 18),
('Pull', 50.00, 'Pull en maille douce.', 4, 'women-03.jpg', 18),
('Sweat', 40.00, 'Sweat à capuche pour enfant.', 4, 'kid-01.jpg', 19),
('Casquette', 12.00, 'Casquette en coton réglable.', 5, 'kid-02.jpg', 19),
('Short', 20.00, 'Short de sport léger.', 3, 'kid-03.jpg', 19);
