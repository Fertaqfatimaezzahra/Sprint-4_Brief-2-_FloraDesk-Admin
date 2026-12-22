
INSERT INTO categorie (nom)
VALUES
    ('Fleurs'),('Cactus'), ('Plantes interieur'), ('Plantes aromatiques'),('Arbres'),('Plantes aquatiques');
INSERT INTO client (nom, ville, telephone, email)
VALUES
    ('Ahmed', 'Casablanca', '0612345671', 'ahmed@example.com'),
    ('Youssef', 'Rabat', '0612345672', 'youssef@example.com'),
    ('Sara', 'Marrakech', '0612345673', 'sara@example.com'),
    ('Fatima', 'Casablanca', '0612345674', 'fatima@example.com'),
    ('Omar', 'Tanger', '0612345675', 'omar@example.com'),
    ('Salma', 'Rabat', '0612345676', 'salma@example.com'),
    ('Hamza', 'Agadir', '0612345677', 'hamza@example.com'),
    ('Amine', 'Fes', '0612345678', 'amine@example.com');  

INSERT INTO fournisseur (nom, ville, telephone)
VALUES
    ('Green Maroc', 'Casablanca', '0522345671'),
    ('Nature Plus', 'Rabat', '0537345672'),
    ('Flora Garden', 'Marrakech', '0524345673'),
    ('Atlas Plantes', 'Agadir', '0528345674');     

INSERT INTO plante (nom, categorie, prix, stock, seuil_alerte)
VALUES
    -- Fleurs
    ('Rose', 1, 25.00, 50, 10),
    ('Jasmin', 1, 35.00, 30, 5),
    ('Tulipe', 1, 20.00, 4, 5),

    -- Cactus
    ('Aloe Vera', 2, 45.00, 25, 5),
    ('Opuntia', 2, 60.00, 15, 5),
    ('Echinocactus', 2, 80.00, 0, 5),

    -- Plantes interieur
    ('Monstera', 3, 120.00, 20, 5),
    ('Ficus', 3, 150.00, 12, 3),
    ('Pothos', 3, 70.00, 30, 5),

    -- Plantes aromatiques
    ('Menthe', 4, 10.00, 60, 15),
    ('Basilic', 4, 15.00, 8, 10),
    ('Romarin', 4, 20.00, 25, 5),

    -- Arbres
    ('Olivier', 5, 250.00, 10, 3),
    ('Citronnier', 5, 180.00, 2, 5),
    ('Oranger', 5, 200.00, 15, 3);     
    -- Catégorie vide (pour la requête "catégorie sans plante")


INSERT INTO commande (date_commande, status_commande, client_id)
VALUES
    ('2026-11-02', 'livree', 1),
    ('2026-11-05', 'livree', 2),
    ('2026-11-08', 'annulee', 3),
    ('2026-11-12', 'livree', 4),
    ('2026-11-15', 'en_attente', 5),
    ('2026-11-20', 'livree', 1),
    ('2026-11-25', 'livree', 6),
    ('2026-12-01', 'en_attente', 7),
    ('2026-12-05', 'livree', 3),
    ('2026-12-10', 'annulee', 2);

INSERT INTO plante_fournisseur (plante_id, fournisseur_id, prix_achat)
VALUES
    (1, 1, 15.00),
    (1, 3, 13.00),
    (2, 3, 20.00),
    (3, 2, 12.00),
    (4, 4, 28.00),
    (4, 1, 25.00),
    (5, 4, 35.00),
    (6, 3, 50.00),
    (7, 1, 75.00),
    (7, 2, 80.00),
    (8, 2, 95.00),
    (9, 1, 40.00),
    (10, 3, 5.00),
    (11, 3, 8.00),
    (12, 4, 11.00),
    (13, 1, 160.00),
    (13, 3, 150.00),
    (13, 4, 170.00),
    (14, 4, 110.00),
    (15, 2, 130.00);

INSERT INTO plante_commande (plante_id, commande_id, quantite, prix_unitaire)
VALUES
    (1, 1, 3, 25.00),
    (7, 1, 1, 120.00),
    (13, 2, 1, 250.00),
    (10, 2, 4, 10.00),
    (8, 3, 1, 150.00),
    (4, 4, 2, 45.00),
    (12, 4, 3, 20.00),
    (2, 5, 2, 35.00),
    (1, 6, 2, 25.00),
    (9, 6, 1, 70.00),
    (14, 7, 1, 180.00),
    (5, 7, 2, 60.00),
    (11, 8, 5, 15.00),
    (3, 8, 3, 20.00),
    (7, 9, 1, 120.00),
    (10, 9, 6, 10.00),
    (4, 10, 1, 45.00),
    (13, 10, 1, 250.00);
    