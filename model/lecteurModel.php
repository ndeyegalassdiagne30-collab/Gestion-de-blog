<?php
require_once(ROOT."bd/database.php");

// Retourne les articles publiés avec auteur et catégorie
function getAllArticlesPublies(int $limit = 6, int $offset = 0):array {
    $sql = "SELECT a.*, c.nom AS categorie_nom, c.slug AS categorie_slug,
                   u.nom AS auteur_nom, u.prenom AS auteur_prenom
            FROM articles a
            JOIN categories c ON a.categorie_id = c.id
            JOIN utilisateurs u ON a.auteur_id = u.id
            WHERE a.statut = 'valide'
            ORDER BY a.created_at DESC
            LIMIT :limit OFFSET :offset";
    // executeSelect ne gère pas bindValue donc on passe par une query formatée
    $conn = openConnexion();
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(':limit',  $limit,  PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $result = $stmt->fetchAll();
    closeConnexion($conn);
    return $result;
}

// Retourne un article par son ID (publié uniquement)
function getArticlePublicById(int $id) {
    $sql = "SELECT a.*, c.nom AS categorie_nom, u.nom AS auteur_nom,
                   u.prenom AS auteur_prenom, u.bio AS auteur_bio
            FROM articles a
            JOIN categories c ON a.categorie_id = c.id
            JOIN utilisateurs u ON a.auteur_id = u.id
            WHERE a.id = :id AND a.statut = 'valide'
            LIMIT 1";
    $article = executeSelect($sql, [":id" => $id], true);
    if ($article) {
        executeUpdate("UPDATE articles SET vues = vues + 1 WHERE id = :id", [":id" => $id]);
    }
    return $article;
}

// Retourne les articles d'une catégorie
function getArticlesByCategorie(int $catId):array {
    $sql = "SELECT a.*, c.nom AS categorie_nom, u.nom AS auteur_nom, u.prenom AS auteur_prenom
            FROM articles a
            JOIN categories c ON a.categorie_id = c.id
            JOIN utilisateurs u ON a.auteur_id = u.id
            WHERE a.statut = 'valide' AND a.categorie_id = :cat_id
            ORDER BY a.created_at DESC";
    return executeSelect($sql, [":cat_id" => $catId]);
}

// Retourne les articles les plus vus
function getArticlesPopulaires(int $limit = 4):array {
    $conn = openConnexion();
    $stmt = $conn->prepare(
        "SELECT a.*, c.nom AS categorie_nom, u.nom AS auteur_nom, u.prenom AS auteur_prenom
         FROM articles a
         JOIN categories c ON a.categorie_id = c.id
         JOIN utilisateurs u ON a.auteur_id = u.id
         WHERE a.statut = 'valide'
         ORDER BY a.vues DESC
         LIMIT :limit"
    );
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    $result = $stmt->fetchAll();
    closeConnexion($conn);
    return $result;
}

// Toutes les catégories avec nombre d'articles
function getAllCategories():array {
    $sql = "SELECT c.*, COUNT(a.id) AS nb_articles
            FROM categories c
            LEFT JOIN articles a ON c.id = a.categorie_id AND a.statut = 'valide'
            GROUP BY c.id
            ORDER BY c.nom ASC";
    return executeSelect($sql);
}

// Une catégorie par son ID
function getCategorieById(int $id) {
    return executeSelect("SELECT * FROM categories WHERE id = :id LIMIT 1", [":id" => $id], true);
}

// Tous les auteurs avec nombre d'articles
function getAllAuteurs():array {
    $sql = "SELECT u.*, r.nom AS role, COUNT(a.id) AS nb_articles
            FROM utilisateurs u
            JOIN roles r ON u.role_id = r.id
            LEFT JOIN articles a ON u.id = a.auteur_id AND a.statut = 'valide'
            WHERE r.nom IN ('auteur','admin') AND u.statut = 'actif'
            GROUP BY u.id, r.nom
            ORDER BY nb_articles DESC";
    return executeSelect($sql);
}

// Commentaires visibles d'un article
function getCommentairesArticle(int $articleId):array {
    $sql = "SELECT co.*, u.nom AS auteur_nom, u.prenom AS auteur_prenom
            FROM commentaires co
            JOIN utilisateurs u ON co.auteur_id = u.id
            WHERE co.article_id = :article_id AND co.statut = 'visible'
            ORDER BY co.created_at ASC";
    return executeSelect($sql, [":article_id" => $articleId]);
}

// Ajoute un commentaire
function ajouterCommentaire(int $articleId, int $auteurId, string $contenu):void {
    $sql = "INSERT INTO commentaires (article_id, auteur_id, contenu) VALUES (:article_id, :auteur_id, :contenu)";
    executeUpdate($sql, [":article_id" => $articleId, ":auteur_id" => $auteurId, ":contenu" => $contenu]);
}

// Ajoute un signalement
function ajouterSignalement(string $type, int $cibleId, string $motif, int $signalePar):void {
    $sql = "INSERT INTO signalements (type, cible_id, motif, signale_par) VALUES (:type, :cible_id, :motif, :signale_par)";
    executeUpdate($sql, [":type" => $type, ":cible_id" => $cibleId, ":motif" => $motif, ":signale_par" => $signalePar]);
}

// Stats globales pour la page d'accueil
function getStatsGlobales():array {
    return [
        "nb_articles" => countTable("articles"),
        "nb_auteurs"  => (int)executeSelect("SELECT COUNT(*) as total FROM utilisateurs u JOIN roles r ON u.role_id=r.id WHERE r.nom='auteur'", [], true)["total"],
        "nb_lecteurs" => countTable("utilisateurs"),
    ];
}
