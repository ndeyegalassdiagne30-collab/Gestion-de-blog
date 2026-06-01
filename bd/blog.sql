
-- TABLE : roles
-- Stocke les rôles possibles : admin, auteur, lecteur

CREATE TABLE roles (
    id   SERIAL PRIMARY KEY,
    nom  VARCHAR(50) NOT NULL UNIQUE   -- 'admin', 'auteur', 'lecteur'
);


-- TABLE : utilisateurs
-- Tous les comptes du blog (admins, auteurs, lecteurs)
CREATE TABLE utilisateurs (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,     
    role_id INT NOT NULL ,
    statut VARCHAR(20)  NOT NULL DEFAULT 'actif', -- 'actif' ou 'suspendu'
    bio TEXT,                      
    avatar VARCHAR(255),              
    created_at TIMESTAMP DEFAULT NOW(),

    FOREIGN KEY (role_id) REFERENCES roles(id)
);


-- TABLE : categories

CREATE TABLE categories (
    id  SERIAL PRIMARY KEY,
    nom  VARCHAR(100) NOT NULL UNIQUE,
    slug VARCHAR(100) NOT NULL UNIQUE,  
    created_at TIMESTAMP DEFAULT NOW()
);


-- TABLE : articles
-- Les articles du blog écrits par les auteurs

CREATE TABLE articles (
    id SERIAL PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    slug  VARCHAR(255) NOT NULL UNIQUE,    
    contenu TEXT NOT NULL,
    resume  TEXT,                            
    image_url VARCHAR(500),                    
    temps_lecture  INT DEFAULT 5,                   
    auteur_id INT NOT NULL,
    categorie_id INT NOT NULL,
    statut VARCHAR(20) NOT NULL DEFAULT 'brouillon',
    note_rejet TEXT,                           
    vues INT DEFAULT 0,                   
    created_at TIMESTAMP DEFAULT NOW(),
    updated_at TIMESTAMP DEFAULT NOW(),

    FOREIGN KEY (auteur_id)    REFERENCES utilisateurs(id),
    FOREIGN KEY (categorie_id) REFERENCES categories(id)
);



-- TABLE :  commentaires
-- Les commentaires laissés sur les articles

CREATE TABLE commentaires (
    id         SERIAL PRIMARY KEY,
    article_id INT NOT NULL,
    auteur_id  INT NOT NULL,
    contenu    TEXT NOT NULL,
    statut     VARCHAR(20) NOT NULL DEFAULT 'visible',
    -- statut possible : 'visible', 'cache', 'supprime'
    created_at TIMESTAMP DEFAULT NOW(),

    FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE,
    FOREIGN KEY (auteur_id)  REFERENCES utilisateurs(id)
);


-- TABLE : signalements
-- Quand un utilisateur signale un article ou un commentaire

CREATE TABLE signalements (
    id SERIAL PRIMARY KEY,
    type        VARCHAR(20)  NOT NULL,   -- 'article' ou 'commentaire'
    cible_id    INT          NOT NULL,   -- id de l'article ou commentaire signalé
    motif       VARCHAR(255) NOT NULL,   -- raison du signalement
    signale_par INT          NOT NULL,   -- id de l'utilisateur qui signale
    statut      VARCHAR(20)  NOT NULL DEFAULT 'ouvert',  -- 'ouvert' ou 'resolu'
    created_at  TIMESTAMP DEFAULT NOW(),

    FOREIGN KEY (signale_par) REFERENCES utilisateurs(id)
);


-- INDEX : pour accélérer les recherches fréquentes

CREATE INDEX idx_articles_statut ON articles(statut);
CREATE INDEX idx_articles_auteur ON articles(auteur_id);
CREATE INDEX idx_articles_categorie ON articles(categorie_id);
CREATE INDEX idx_commentaires_article ON commentaires(article_id);
CREATE INDEX idx_signalements_statut ON signalements(statut);




-- Les 3 rôles
INSERT INTO roles (nom) VALUES ('admin'), ('auteur'), ('lecteur');

-- Un compte admin par défaut

INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role_id)
VALUES (
    'Diagne',
    'Ndeye',
    'ndeyediagne@blog.com',
    'password',
    1
);


-- Quelques catégories de départ
INSERT INTO categories (nom, slug) VALUES
    ('Ingénierie', 'ingenierie'),
    ('Design','design'),
    ('Produit', 'produit'),
    ('Intelligence Artificielle', 'ia'),
    ('DevOps',   'devops'),
    ('Carrière', 'carriere'),
    ('Open Source', 'open-source');








    -- TABLE : likes

-- CREATE TABLE likes (
--     id              SERIAL PRIMARY KEY,
--     article_id      INT NOT NULL,
--     utilisateur_id  INT NOT NULL,
--     created_at      TIMESTAMP DEFAULT NOW(),

--     UNIQUE (article_id, utilisateur_id),  -- un utilisateur = un like par article
--     FOREIGN KEY (article_id)     REFERENCES articles(id) ON DELETE CASCADE,
--     FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id)
-- );
