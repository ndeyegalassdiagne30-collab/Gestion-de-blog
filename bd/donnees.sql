

INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role_id, statut) VALUES
('Diagne', 'Ndeye', 'ndeye.auteur1@blog.com',   'password', 2, 'actif'),   
('Diagne', 'Ndeye', 'ndeye.auteur2@blog.com',   'password', 2, 'actif'),    
('Diagne', 'Ndeye', 'ndeye.auteur3@blog.com',   'password', 2, 'actif'),    
('Diagne', 'Ndeye', 'ndeye.lecteur1@gmail.com', 'password', 3, 'actif'),    
('Diagne', 'Ndeye', 'ndeye.lecteur2@gmail.com', 'password', 3, 'suspendu'); 

-- ---- ARTICLES -----------------------------------------------
INSERT INTO articles (titre, slug, contenu, resume, auteur_id, categorie_id, statut, temps_lecture, vues) VALUES
(
  'La latence comme materiau de design',
  'latence-design',
  'Un editeur de texte n est pas un formulaire. C est une conversation continue entre l intention de l utilisateur et la memoire du document.

On parle souvent de p99, de jitter, de cout en CDN. Tres peu regardent la latence comme une emotion. Pourtant c est ce qu elle est.

Une interface rapide ne se remarque pas. Une interface lente se remarque tellement qu on oublie le travail qu on essayait de faire.',
  'Quand on traite la milliseconde comme une contrainte creative, l interface change de nature.',
  2, 2, 'valide', 9, 12480
),
(
  'Notre monorepo a grossi plus vite que notre equipe',
  'monorepo-croissance',
  'Six mois avec Turborepo, Nx et un peu de regret. Ce qui marche, ce qui casse, ce qu on aurait du faire des le premier jour.

Un monorepo bien configure est invisible. Mal configure, il devient le sujet de toutes les conversations.',
  'Six mois avec Turborepo, Nx et un peu de regret. Ce qui marche, ce qui casse.',
  3, 1, 'valide', 12, 8940
),
(
  'RAG en 2026 moins de magie plus de plomberie',
  'rag-2026',
  'Le retrieval augmente a quitte la scene et rejoint la pile. Ce qu on a appris en industrialisant trois pipelines sur un an.

Les embeddings ne sont pas magiques. La chunking strategy est critique.',
  'Le retrieval augmente a quitte la scene et rejoint la pile.',
  4, 4, 'valide', 14, 21340
),
(
  'CSS Grid trois ans apres ce que j utilise vraiment',
  'css-grid-3-ans',
  'Subgrid, container queries, gap. Une revue honnete de ce qui merite l effort et de ce qui peut attendre.

Trois ans de production avec CSS Grid. Voici ce qui a survecu dans ma boite a outils.',
  'Subgrid, container queries, gap. Une revue honnete.',
  2, 2, 'valide', 7, 6710
),
(
  'Le produit dans une equipe de cinq personnes',
  'produit-cinq-personnes',
  'Pas de PM, pas de roadmap publique, pas de jira. Trois ans de pratique, et ce qu on garderait si on devait recommencer.

La contrainte est une feature. Quand vous etes cinq, chaque decision est visible.',
  'Pas de PM, pas de roadmap publique, pas de jira. Trois ans de pratique.',
  3, 3, 'valide', 10, 4520
),
(
  'Les extensions Postgres que je ne quitte plus',
  'extensions-postgres',
  'pgvector, pg_stat_statements, et trois autres outils qui ont silencieusement remplace une moitie de notre stack.

Chaque extension presentee avec son cas d usage reel, ses limites.',
  'pgvector, pg_stat_statements, et trois autres outils qui ont remplace notre stack.',
  3, 1, 'valide', 8, 9180
),
(
  'L edge est une mode utile',
  'edge-mode-utile',
  'Avant de tout deplacer en bordure, regardez ce qui est lent. Souvent ce n est pas la distance, c est la base.

L edge computing est reel et utile dans des cas precis. Le hype, lui, est universel.',
  'Avant de tout deplacer en bordure, regardez ce qui est lent.',
  4, 5, 'en_attente', 6, 3210
),
(
  'Ecrire comme on deploie',
  'ecrire-comme-deployer',
  'Brouillon d un article en cours sur la parallele entre ecriture et deploiement continu.',
  'Brouillon en cours de redaction.',
  2, 6, 'brouillon', 5, 0
),
(
  'Rust pour ecrire des outils internes sept mois plus tard',
  'rust-outils-internes',
  'Retour sur 7 mois d utilisation de Rust pour des outils CLI internes. Ce qui marche, ce qui casse.',
  'Retour sur 7 mois d utilisation de Rust pour des outils CLI internes.',
  3, 1, 'rejete', 11, 0
);

UPDATE articles
SET note_rejet = 'L article manque de donnees concretes. Ajoutez des benchmarks reels et des exemples de code.'
WHERE slug = 'rust-outils-internes';

-- ---- IMAGES DES ARTICLES -----------------------------------
-- picsum.photos/seed/[mot]/800/450 = toujours la même photo pour le même mot
UPDATE articles SET image_url = 'https://picsum.photos/seed/latence-design/800/450'     WHERE slug = 'latence-design';
UPDATE articles SET image_url = 'https://picsum.photos/seed/monorepo-code/800/450'      WHERE slug = 'monorepo-croissance';
UPDATE articles SET image_url = 'https://picsum.photos/seed/intelligence-ia/800/450'    WHERE slug = 'rag-2026';
UPDATE articles SET image_url = 'https://picsum.photos/seed/css-grid-web/800/450'       WHERE slug = 'css-grid-3-ans';
UPDATE articles SET image_url = 'https://picsum.photos/seed/produit-equipe/800/450'     WHERE slug = 'produit-cinq-personnes';
UPDATE articles SET image_url = 'https://picsum.photos/seed/postgres-data/800/450'      WHERE slug = 'extensions-postgres';
UPDATE articles SET image_url = 'https://picsum.photos/seed/edge-serveur/800/450'       WHERE slug = 'edge-mode-utile';
UPDATE articles SET image_url = 'https://picsum.photos/seed/ecriture-deploy/800/450'    WHERE slug = 'ecrire-comme-deployer';
UPDATE articles SET image_url = 'https://picsum.photos/seed/rust-outils-cli/800/450'    WHERE slug = 'rust-outils-internes';

-- ---- COMMENTAIRES -------------------------------------------
INSERT INTO commentaires (article_id, auteur_id, contenu, statut) VALUES
(1, 3, 'Le point sur le mensonge elegant meriterait un article entier.', 'visible'),
(1, 4, '80ms d echo percu, d ou vient ce seuil ?', 'visible'),
(1, 3, 'Mix des deux. On retrouve le seuil dans Nielsen 1993.', 'visible'),
(2, 5, 'Article trop long, on s y perd.', 'visible'),
(2, 6, 'Excellent retour. On a fait pareil avec pnpm workspace.', 'visible'),
(3, 6, 'Je n ai rien compris a votre pipeline. Vous ecrivez pour qui ?', 'visible'),
(3, 5, 'Bonne reflexion sur la latence.', 'visible'),
(4, 6, 'Super article sur CSS Grid !', 'visible'),
(5, 5, 'Tres utile pour notre petite equipe.', 'visible'),
(6, 4, 'pgvector change vraiment la donne.', 'visible');

-- ---- SIGNALEMENTS -------------------------------------------
INSERT INTO signalements (type, cible_id, motif, signale_par, statut) VALUES
('article',      7, 'Information trompeuse', 5, 'ouvert'),
('commentaire',  4, 'Hors-sujet',            5, 'ouvert'),
('article',      5, 'Doublon',               6, 'resolu');

-- ---- LIKES --------------------------------------------------
INSERT INTO likes (article_id, utilisateur_id) VALUES
(1, 5), (1, 6), (1, 4),
(2, 5), (2, 6),
(3, 5), (3, 6), (3, 4), (3, 2),
(4, 6), (4, 5),
(5, 6),
(6, 5), (6, 4);
