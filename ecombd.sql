-- ============================================
-- Création de la base de données ecombd
-- ============================================

CREATE DATABASE IF NOT EXISTS ecombd CHARACTER SET utf8 COLLATE utf8_general_ci;
USE ecombd;

-- ============================================
-- Table : clients
-- ============================================
CREATE TABLE IF NOT EXISTS clients (
    id       INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
    nom      VARCHAR(255) NOT NULL,
    prenom   VARCHAR(255) NOT NULL,
    adresse  VARCHAR(255),
    ville    VARCHAR(255),
    email    VARCHAR(255) NOT NULL UNIQUE,
    passwrd  VARCHAR(255) NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ============================================
-- Table : articles
-- ============================================
CREATE TABLE IF NOT EXISTS articles (
    id          INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
    nom         VARCHAR(255) NOT NULL,
    type        VARCHAR(255) NOT NULL,
    prix        INT(10) UNSIGNED NOT NULL,
    description TEXT,
    photo       VARCHAR(255),
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ============================================
-- Table : commandes
-- ============================================
CREATE TABLE IF NOT EXISTS commandes (
    id             INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
    id_client      INT(10) UNSIGNED NOT NULL,
    date_commande  DATE NOT NULL,
    PRIMARY KEY (id),
    FOREIGN KEY (id_client) REFERENCES clients(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ============================================
-- Table : ligne_commandes
-- ============================================
CREATE TABLE IF NOT EXISTS ligne_commandes (
    id_commande  INT(10) UNSIGNED NOT NULL,
    id_article   INT(10) UNSIGNED NOT NULL,
    quantite     INT(10) UNSIGNED NOT NULL DEFAULT 1,
    total        INT(10) UNSIGNED NOT NULL,
    PRIMARY KEY (id_commande, id_article),
    FOREIGN KEY (id_commande) REFERENCES commandes(id) ON DELETE CASCADE,
    FOREIGN KEY (id_article)  REFERENCES articles(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ============================================
-- Données de test : articles
-- ============================================
INSERT INTO articles (nom, type, prix, description, photo) VALUES
('Laptop HP',         'Electronique',   300000, 'Ordinateur portable HP 15 pouces, 8Go RAM, 256Go SSD',         'laptop_hp.jpg'),
('Ordinateur PC',     'Electronique',   225000, 'PC de bureau complet avec écran 21 pouces',                     'pc.jpg'),
('HP Pavillon',       'Electronique',   275000, 'Laptop HP Pavillon avec écran tactile, Core i5',                'hp_pavillon.jpg'),
('HP Best Red',       'Electronique',   300000, 'HP édition spéciale rouge, Core i7, 16Go RAM',                  'hp_red.jpg'),
('DELL Inspiron',     'Electronique',   290000, 'Dell Inspiron 15 pouces, SSD 512Go, très performant',           'dell.jpg'),
('Mac Book R',        'Electronique',   400000, 'MacBook avec puce M1, autonomie 18h, écran Retina',             'macbook.jpg'),
('Samsung S6',        'Electronique',   300000, 'Samsung Galaxy S6, 128Go, appareil photo 108MP',                'samsung.jpg'),
('Windows Surface',   'Electronique',   400000, 'Microsoft Surface Pro, tablette et PC 2 en 1',                  'surface.jpg'),
('Réfrigérateur',     'Electromenager', 150000, 'Réfrigérateur 2 portes, 300L, classe A++',                      'frigo.jpg'),
('Machine à laver',   'Electromenager', 180000, 'Machine à laver 7Kg, programmes variés, silencieuse',           'machine.jpg'),
('Chemise Homme',     'Vetement',        30000, 'Chemise élégante 100% coton, disponible en plusieurs tailles',  'chemise.jpg'),
('Robe Femme',        'Vetement',        15000, 'Robe d\'été légère et colorée, tailles S/M/L/XL',              'robe.jpg'),
('Voiture Jouet',     'Joue',             5000, 'Voiture télécommandée pour enfants, vitesse réglable',          'voiture.jpg'),
('Poupée',            'Joue',             8000, 'Poupée avec accessoires, idéale pour les enfants de 3 à 8 ans', 'poupee.jpg');
