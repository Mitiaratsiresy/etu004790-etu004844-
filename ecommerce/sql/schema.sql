PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL
);

DELETE FROM categorie;

INSERT INTO categorie (nom) VALUES ('Men''s'), ('Women''s'), ('Kid''s'), ('Senior''s');