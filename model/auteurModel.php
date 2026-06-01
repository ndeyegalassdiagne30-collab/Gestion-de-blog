<?php
require_once(ROOT."bd/database.php");

// Tous les articles d'un auteur 
function getMesArticles(int $auteurId, ?string $statut = null):array {
    if ($statut) {
        $sql = "SELECT a.*, c.nom AS categorie_nom FROM articles a
                JOIN categories c ON a.categorie_id = c.id
                WHERE a.auteur_id = :auteur_id AND a.statut = :statut
                ORDER BY a.created_at DESC";
        return executeSelect($sql, [":auteur_id" => $auteurId, ":statut" => $statut]);
    }
    $sql = "SELECT a.*, c.nom AS categorie_nom FROM articles a
            JOIN categories c ON a.categorie_id = c.id
            WHERE a.auteur_id = :auteur_id
            ORDER BY a.created_at DESC";
    return executeSelect($sql, [":auteur_id" => $auteurId]);
}

// Un article de l'auteur par son ID 
function getMonArticle(int $id, int $auteurId) {
    $sql = "SELECT a.*, c.nom AS categorie_nom FROM articles a
            JOIN categories c ON a.categorie_id = c.id
            WHERE a.id = :id AND a.auteur_id = :auteur_id LIMIT 1";
    return executeSelect($sql, [":id" => $id, ":auteur_id" => $auteurId], true);
}

// Crée un article
function creerArticle(array $d):void {
    $sql = "INSERT INTO articles (titre, slug, contenu, resume, auteur_id, categorie_id, temps_lecture, statut)
            VALUES (:titre, :slug, :contenu, :resume, :auteur_id, :categorie_id, :temps_lecture, :statut)";
    executeUpdate($sql, [
        ":titre" => $d["titre"],
        ":slug" => $d["slug"],
        ":contenu" => $d["contenu"],
        ":resume" => $d["resume"],
        ":auteur_id" => $d["auteur_id"],
        ":categorie_id"  => $d["categorie_id"],
        ":temps_lecture" => $d["temps_lecture"],
        ":statut" => $d["statut"],
    ]);
}

// Modifie un article
function modifierArticle(int $id, int $auteurId, array $d):void {
    $sql = "UPDATE articles SET titre=:titre, contenu=:contenu, resume=:resume,
            categorie_id=:categorie_id, statut=:statut, updated_at=NOW()
            WHERE id=:id AND auteur_id=:auteur_id";
    executeUpdate($sql, [
        ":titre" => $d["titre"],
        ":contenu" => $d["contenu"],
        ":resume" => $d["resume"],
        ":categorie_id" => $d["categorie_id"],
        ":statut" => $d["statut"],
        ":id" => $id,
        ":auteur_id" => $auteurId,
    ]);
}

// Supprime un article
function supprimerArticle(int $id, int $auteurId):void {
    executeUpdate("DELETE FROM articles WHERE id=:id AND auteur_id=:auteur_id",
                  [":id" => $id, ":auteur_id" => $auteurId]);
}

// Vérifie si un slug existe déjà
function slugExiste(string $slug, ?int $excludeId = null):bool {
    if ($excludeId) {
        return executeSelect("SELECT id FROM articles WHERE slug=:slug AND id!=:id LIMIT 1",
                             [":slug"=>$slug, ":id"=>$excludeId], true) !== false;
    }
    return executeSelect("SELECT id FROM articles WHERE slug=:slug LIMIT 1",
                         [":slug"=>$slug], true) !== false;
}

// Commentaires reçus sur les articles de l'auteur
function getCommentairesPourAuteur(int $auteurId):array {
    $sql = "SELECT co.*, a.titre AS article_titre, a.id AS article_id,
                   u.nom AS c_nom, u.prenom AS c_prenom,
                   (SELECT COUNT(*) FROM signalements s WHERE s.type='commentaire' AND s.cible_id=co.id AND s.statut='ouvert') AS nb_signalements
            FROM commentaires co
            JOIN articles a ON co.article_id = a.id
            JOIN utilisateurs u ON co.auteur_id = u.id
            WHERE a.auteur_id = :auteur_id
            ORDER BY co.created_at DESC";
    return executeSelect($sql, [":auteur_id" => $auteurId]);
}

// Stats du dashboard auteur
function getStatsDashboardAuteur(int $auteurId):array {
    $stats = [];
    $stats["vues_total"] = (int)(executeSelect("SELECT COALESCE(SUM(vues),0) as total FROM articles WHERE auteur_id=:id AND statut='valide'", [":id"=>$auteurId], true)["total"]);
    $stats["nb_articles"] = (int)(executeSelect("SELECT COUNT(*) as total FROM articles WHERE auteur_id=:id AND statut='valide'", [":id"=>$auteurId], true)["total"]);
    $stats["nb_commentaires"] = (int)(executeSelect("SELECT COUNT(*) as total FROM commentaires co JOIN articles a ON co.article_id=a.id WHERE a.auteur_id=:id AND co.statut='visible'", [":id"=>$auteurId], true)["total"]);
    $stats["article_en_cours"]= executeSelect("SELECT * FROM articles WHERE auteur_id=:id AND statut IN ('en_attente','rejete') ORDER BY created_at DESC LIMIT 1", [":id"=>$auteurId], true) ?: null;
    $stats["derniers_commentaires"] = executeSelect("SELECT co.*, a.titre AS article_titre, u.nom AS c_nom, u.prenom AS c_prenom FROM commentaires co JOIN articles a ON co.article_id=a.id JOIN utilisateurs u ON co.auteur_id=u.id WHERE a.auteur_id=:id AND co.statut='visible' ORDER BY co.created_at DESC LIMIT 3", [":id"=>$auteurId]);
    return $stats;
}
