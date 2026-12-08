
-- Insertion des roles

INSERT INTO roles (nom, description) VALUES
('utilisateur', 'Adherent de la bibliotheque'),
('gestionnaire', 'Bibliothecaire'),
('administrateur', 'Administrateur du systeme');

-- Insertion des adherents

INSERT INTO clients
(nom, prenom, email, telephone, adresse)
VALUES
('Rakoto', 'Jean', 'jean@example.com',
 '0340000001', 'Antananarivo'),

('Rabe', 'Marie', 'marie@example.com',
 '0340000002', 'Antsirabe'),

('Rasoa', 'Paul', 'paul@example.com',
 '0340000003', 'Antananarivo'),

('Andriana', 'Sarah', 'sarah@example.com',
 '0340000004', 'Fianarantsoa'),

('Randria', 'Lucas', 'lucas@example.com',
 '0340000005', 'Toamasina'),

('Ravel', 'Anna', 'anna@example.com',
 '0340000006', 'Antananarivo');

-- Insertion des categories

INSERT INTO categories (nom, description) VALUES
('Roman', 'Romans et recits'),
('Informatique', 'Programmation et technologies'),
('Histoire', 'Histoire et civilisations'),
('Science', 'Sciences et decouvertes'),
('Litterature', 'Ouvrages litteraires');

-- Insertion des auteurs

INSERT INTO auteurs (nom, prenom, nationalite) VALUES
('Hugo', 'Victor', 'Francaise'),
('de Saint-Exupery', 'Antoine', 'Francaise'),
('Coelho', 'Paulo', 'Bresilienne'),
('Zola', 'Emile', 'Francaise'),
('Camus', 'Albert', 'Francaise');

-- Insertion des livres

INSERT INTO livres
(titre, auteur_id, categorie_id, annee_publication)
VALUES
('Les Misérables', 1, 1, 1862),
('Le Petit Prince', 2, 5, 1943),
('L''Alchimiste', 3, 1, 1988),
('Germinal', 4, 1, 1885),
('L''Étranger', 5, 1, 1942);

-- Insertion des exemplaires

INSERT INTO exemplaires
(livre_id, code_inventaire, etat)
VALUES
(1, 'BIB-001', 'disponible'),
(1, 'BIB-002', 'disponible'),
(2, 'BIB-003', 'disponible'),
(2, 'BIB-004', 'disponible'),
(3, 'BIB-005', 'disponible'),
(4, 'BIB-006', 'disponible'),
(5, 'BIB-007', 'disponible'),
(5, 'BIB-008', 'disponible');
