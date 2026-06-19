

INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role_id, statut) VALUES
('Diagne', 'Ndeye', 'ndeye.auteur1@blog.com',   'password123', 2, 'actif'),
('Diagne', 'Ndeye', 'ndeye.auteur2@blog.com',   'password123', 2, 'actif'),
('Diagne', 'Ndeye', 'ndeye.auteur3@blog.com',   'password123', 2, 'actif'),
('Diagne', 'Ndeye', 'ndeye.lecteur1@gmail.com', 'password123', 3, 'actif'),
('Diagne', 'Ndeye', 'ndeye.lecteur2@gmail.com', 'password123', 3, 'suspendu');

-- ---- ARTICLES -----------------------------------------------
INSERT INTO articles (titre, contenu, resume, auteur_id, categorie_id, statut) VALUES
(
  'La latence comme materiau de design',
  'Un editeur de texte n est pas un formulaire. C est une conversation continue entre l intention de l utilisateur et la memoire du document.

On parle souvent de p99, de jitter, de cout en CDN. Tres peu regardent la latence comme une emotion. Pourtant c est ce qu elle est.

Une interface rapide ne se remarque pas. Une interface lente se remarque tellement qu on oublie le travail qu on essayait de faire.',
  'Quand on traite la milliseconde comme une contrainte creative, l interface change de nature.',
  2, 2, 'valide'
),
(
  'Notre monorepo a grossi plus vite que notre equipe',
  'Six mois avec Turborepo, Nx et un peu de regret. Ce qui marche, ce qui casse, ce qu on aurait du faire des le premier jour.

Un monorepo bien configure est invisible. Mal configure, il devient le sujet de toutes les conversations.',
  'Six mois avec Turborepo, Nx et un peu de regret. Ce qui marche, ce qui casse.',
  3, 1, 'valide'
),
(
  'RAG en 2026 moins de magie plus de plomberie',
  'Le retrieval augmente a quitte la scene et rejoint la pile. Ce qu on a appris en industrialisant trois pipelines sur un an.

Les embeddings ne sont pas magiques. La chunking strategy est critique.',
  'Le retrieval augmente a quitte la scene et rejoint la pile.',
  4, 4, 'valide'
),
(
  'CSS Grid trois ans apres ce que j utilise vraiment',
  'Subgrid, container queries, gap. Une revue honnete de ce qui merite l effort et de ce qui peut attendre.

Trois ans de production avec CSS Grid. Voici ce qui a survecu dans ma boite a outils.',
  'Subgrid, container queries, gap. Une revue honnete.',
  2, 2, 'valide'
),
(
  'Le produit dans une equipe de cinq personnes',
  'Pas de PM, pas de roadmap publique, pas de jira. Trois ans de pratique, et ce qu on garderait si on devait recommencer.

La contrainte est une feature. Quand vous etes cinq, chaque decision est visible.',
  'Pas de PM, pas de roadmap publique, pas de jira. Trois ans de pratique.',
  3, 3, 'valide'
),
(
  'Les extensions Postgres que je ne quitte plus',
  'pgvector, pg_stat_statements, et trois autres outils qui ont silencieusement remplace une moitie de notre stack.

Chaque extension presentee avec son cas d usage reel, ses limites.',
  'pgvector, pg_stat_statements, et trois autres outils qui ont remplace notre stack.',
  3, 1, 'valide'
),
(
  'L edge est une mode utile',
  'Avant de tout deplacer en bordure, regardez ce qui est lent. Souvent ce n est pas la distance, c est la base.

L edge computing est reel et utile dans des cas precis. Le hype, lui, est universel.',
  'Avant de tout deplacer en bordure, regardez ce qui est lent.',
  4, 5, 'en_attente'
),
(
  'Ecrire comme on deploie',
  'Brouillon d un article en cours sur la parallele entre ecriture et deploiement continu.',
  'Brouillon en cours de redaction.',
  2, 6, 'brouillon'
),
(
  'Rust pour ecrire des outils internes sept mois plus tard',
  'Retour sur 7 mois d utilisation de Rust pour des outils CLI internes. Ce qui marche, ce qui casse.',
  'Retour sur 7 mois d utilisation de Rust pour des outils CLI internes.',
  3, 1, 'rejete'
);

UPDATE articles
SET note_rejet = 'L article manque de donnees concretes. Ajoutez des benchmarks reels et des exemples de code.'
WHERE titre = 'Rust pour ecrire des outils internes sept mois plus tard';

-- ---- IMAGES DES ARTICLES -----------------------------------
-- picsum.photos/seed/[mot]/800/450 = toujours la même photo pour le même mot
UPDATE articles SET image_url = 'https://picsum.photos/seed/latence-design/800/450'     WHERE titre = 'La latence comme materiau de design';
UPDATE articles SET image_url = 'https://picsum.photos/seed/monorepo-code/800/450'      WHERE titre = 'Notre monorepo a grossi plus vite que notre equipe';
UPDATE articles SET image_url = 'https://picsum.photos/seed/intelligence-ia/800/450'    WHERE titre = 'RAG en 2026 moins de magie plus de plomberie';
UPDATE articles SET image_url = 'https://picsum.photos/seed/css-grid-web/800/450'       WHERE titre = 'CSS Grid trois ans apres ce que j utilise vraiment';
UPDATE articles SET image_url = 'https://picsum.photos/seed/produit-equipe/800/450'     WHERE titre = 'Le produit dans une equipe de cinq personnes';
UPDATE articles SET image_url = 'https://picsum.photos/seed/postgres-data/800/450'      WHERE titre = 'Les extensions Postgres que je ne quitte plus';
UPDATE articles SET image_url = 'https://picsum.photos/seed/edge-serveur/800/450'       WHERE titre = 'L edge est une mode utile';
UPDATE articles SET image_url = 'https://picsum.photos/seed/ecriture-deploy/800/450'    WHERE titre = 'Ecrire comme on deploie';
UPDATE articles SET image_url = 'https://picsum.photos/seed/rust-outils-cli/800/450'    WHERE titre = 'Rust pour ecrire des outils internes sept mois plus tard';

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


