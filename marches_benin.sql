-- ============================================================
-- MARCHES BENIN - Base de données PostgreSQL
-- À exécuter dans pgAdmin Query Tool
-- ============================================================
-- Créer la base dans pgAdmin:
-- Clic droit Databases > Create > Database > Nom: marchesBenin

-- TABLE 1: Ville
CREATE TABLE IF NOT EXISTS ville (
    idVille    SERIAL PRIMARY KEY,
    nomVille   VARCHAR(100) NOT NULL
);

-- TABLE 2: TypeEmplacement
CREATE TABLE IF NOT EXISTS typeemplacement (
    idType  SERIAL PRIMARY KEY,
    libelle VARCHAR(100) NOT NULL
);

-- TABLE 3: Marche
CREATE TABLE IF NOT EXISTS marche (
    idMarche    SERIAL PRIMARY KEY,
    nomMarche   VARCHAR(150) NOT NULL,
    description TEXT,
    capacite    INTEGER NOT NULL,
    adresse     VARCHAR(200),
    telephone   VARCHAR(20),
    image       VARCHAR(500),
    idVille     INTEGER REFERENCES ville(idVille) ON DELETE SET NULL
);

-- TABLE 4: Emplacement
CREATE TABLE IF NOT EXISTS emplacement (
    idEmplacement SERIAL PRIMARY KEY,
    numero        VARCHAR(20) NOT NULL,
    idMarche      INTEGER REFERENCES marche(idMarche) ON DELETE CASCADE,
    idType        INTEGER REFERENCES typeemplacement(idType) ON DELETE SET NULL
);

-- ============================================================
-- DONNÉES DE TEST
-- ============================================================

-- Insertion des 2 villes
INSERT INTO ville (nomVille) VALUES
    ('Cotonou'),
    ('Porto-Novo');

-- Insertion de 2 types d'emplacement
INSERT INTO typeemplacement (libelle) VALUES
    ('Halle'),
    ('Hangar amélioré');

-- Insertion des 3 marchés (données aléatoires pour les autres attributs)
INSERT INTO marche (nomMarche, description, capacite, adresse, telephone, image, idVille) VALUES
    ('Gbégamey',  'Grand marché urbain du quartier Gbégamey',  1000, 'Quartier Gbégamey, Cotonou',   '+229 97 11 22 33', NULL, 1),
    ('Mènontin',  'Marché de quartier animé de Mènontin',       1500, 'Quartier Mènontin, Cotonou',   '+229 96 44 55 66', NULL, 1),
    ('Wologuèdè', 'Marché régional de Wologuèdè',               800,  'Quartier Wologuèdè, Cotonou',  '+229 95 77 88 99', NULL, 1);
