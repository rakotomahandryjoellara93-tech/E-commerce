DROP TABLE IF EXISTS produit;
DROP TABLE IF EXISTS categorie;

CREATE TABLE categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL
);

CREATE TABLE produit (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prix REAL NOT NULL,
    description TEXT,
    note INTEGER NOT NULL DEFAULT 5,
    photo TEXT,
    categorie_id INTEGER NOT NULL,
    FOREIGN KEY (categorie_id) REFERENCES categorie(id)
);

INSERT INTO categorie (nom) VALUES ('Men''s'), ('Women''s'), ('Kid''s');

INSERT INTO produit (nom, prix, description, note, photo, categorie_id) VALUES
('Classic Spring', 120.00, 'Chemise classique pour homme.', 5, 'men-01.jpg', 1),
('Air Force 1 X', 90.00, 'Baskets confortables pour homme.', 4, 'men-02.jpg', 1),
('Love Nana 20', 150.00, 'Veste légère pour homme.', 3, 'men-03.jpg', 1),
('New Green Jacket', 75.00, 'Veste verte pour femme.', 4, 'women-01.jpg', 2),
('Robe Été', 60.00, 'Robe légère pour l''été.', 5, 'women-02.jpg', 2),
('Sac Élégant', 110.00, 'Sac à main élégant.', 4, 'women-03.jpg', 2),
('Ensemble Junior', 45.00, 'Ensemble confortable pour enfant.', 5, 'kid-01.jpg', 3),
('T-shirt Fun', 25.00, 'T-shirt coloré pour enfant.', 4, 'kid-02.jpg', 3),
('Short Sport', 30.00, 'Short de sport pour enfant.', 3, 'kid-03.jpg', 3);