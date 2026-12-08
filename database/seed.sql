-- Données de démonstration (exécutées une seule fois, sur une base neuve).
-- Les comptes utilisateurs sont créés par app/db.php car le hachage se fait en PHP.
INSERT OR IGNORE INTO categories (id, name, description) VALUES
 (1, 'Romans',     'Romans et nouvelles'),
 (2, 'Sciences',   'Ouvrages scientifiques et techniques'),
 (3, 'Jeunesse',   'Albums et livres pour enfants'),
 (4, 'Papeterie',  'Cahiers, stylos, accessoires');

INSERT OR IGNORE INTO products (id, name, description, price, stock, category_id) VALUES
 (1,  'Roman policier – poche',      'Édition de poche',               12000, 25, 1),
 (2,  'Roman historique',            'Grand format',                   35000, 10, 1),
 (3,  'Recueil de nouvelles',        NULL,                             18000, 0,  1),
 (4,  'Initiation à l''algèbre',     'Niveau lycée',                   42000, 8,  2),
 (5,  'Atlas du ciel',               'Illustré',                       55000, 5,  2),
 (6,  'Guide de programmation PHP',  'Débutants',                      48000, 12, 2),
 (7,  'Album illustré 3–6 ans',      NULL,                             22000, 30, 3),
 (8,  'Conte du soir',               'Cartonné',                       15000, 20, 3),
 (9,  'Cahier 96 pages',             'Grands carreaux',                 3000, 200, 4),
 (10, 'Stylo bille (lot de 10)',     'Bleu',                            6000, 150, 4),
 (11, 'Marque-page en tissu',        NULL,                              1500, 0,  4),
 (12, 'Couverture de protection',    'Pour livres de poche',            2500, 80, 4);

INSERT OR IGNORE INTO clients (id, nom, prenom, email, telephone) VALUES
 (1, 'Rakoto',      'Jean',   'jean.rakoto@example.com',  '0340000001'),
 (2, 'Rasoa',       'Marie',  'marie.rasoa@example.com',  '0340000002'),
 (3, 'Randria',     'Paul',   'paul.randria@example.com', '0340000003'),
 (4, 'Rabe',        'Sophie', NULL,                       '0340000004');

INSERT OR IGNORE INTO livres (id, titre, auteur, isbn, exemplaires) VALUES
 (1, 'Le Petit Prince',   'Antoine de Saint-Exupéry', '9782070612758', 3),
 (2, 'Germinal',          'Émile Zola',               '9782070360024', 2),
 (3, 'Les Misérables',    'Victor Hugo',              '9782253096344', 1);
