<?php 
require_once(ROOT."bd/database.php");

// Stats globales pour le dashboard admin
function getStatsDashboardAdmin():array {
    $stats = [];
    $stats["utilisateurs_actifs"]  = (int)executeSelect("SELECT COUNT(*) as t FROM utilisateurs WHERE statut='actif'", [], true)["t"];
    $stats["articles_publies"] = (int)executeSelect("SELECT COUNT(*) as t FROM articles WHERE statut='valide'", [], true)["t"];
    $stats["en_attente_revue"] = (int)executeSelect("SELECT COUNT(*) as t FROM articles WHERE statut='en_attente'", [], true)["t"];
    $stats["signalements_ouverts"] = (int)executeSelect("SELECT COUNT(*) as t FROM signalements WHERE statut='ouvert'", [], true)["t"];
    $stats["file_moderation"] = executeSelect("SELECT a.*, u.nom AS auteur_nom, u.prenom AS auteur_prenom, c.nom AS cat_nom FROM articles a JOIN utilisateurs u ON a.auteur_id=u.id JOIN categories c ON a.categorie_id=c.id WHERE a.statut='en_attente' ORDER BY a.created_at ASC LIMIT 5");
    $stats["signalements_recents"] = executeSelect("SELECT s.*, u.nom AS signaleur_nom, u.prenom AS signaleur_prenom FROM signalements s JOIN utilisateurs u ON s.signale_par=u.id ORDER BY s.created_at DESC LIMIT 5");
    $stats["categories_actives"] = executeSelect("SELECT c.*, COUNT(a.id) AS nb_articles, COALESCE(SUM(a.vues),0) AS vues_total, COUNT(DISTINCT a.auteur_id) AS nb_auteurs FROM categories c LEFT JOIN articles a ON c.id=a.categorie_id AND a.statut='valide' GROUP BY c.id ORDER BY nb_articles DESC LIMIT 5");
    return $stats;
}

// MODÉRATION
function getArticlesEnAttente():array {
    return executeSelect("SELECT a.*, u.nom AS auteur_nom, u.prenom AS auteur_prenom, c.nom AS cat_nom FROM articles a JOIN utilisateurs u ON a.auteur_id=u.id JOIN categories c ON a.categorie_id=c.id WHERE a.statut='en_attente' ORDER BY a.created_at ASC");
}

function getArticleAdminById(int $id) {
    return executeSelect("SELECT a.*, u.nom AS auteur_nom, u.prenom AS auteur_prenom, c.nom AS cat_nom FROM articles a JOIN utilisateurs u ON a.auteur_id=u.id JOIN categories c ON a.categorie_id=c.id WHERE a.id=:id LIMIT 1", [":id"=>$id], true);
}

function validerArticle(int $id):void {
    executeUpdate("UPDATE articles SET statut='valide', note_rejet=NULL, updated_at=NOW() WHERE id=:id", [":id"=>$id]);
}

function rejeterArticle(int $id, string $note = ''):void {
    executeUpdate("UPDATE articles SET statut='rejete', note_rejet=:note, updated_at=NOW() WHERE id=:id", [":id"=>$id, ":note"=>$note]);
}

// SIGNALEMENTS
function getAllSignalements():array {
    return executeSelect("SELECT s.*, u.nom AS signaleur_nom, u.prenom AS signaleur_prenom FROM signalements s JOIN utilisateurs u ON s.signale_par=u.id ORDER BY s.created_at DESC");
}

function resoudreSignalement(int $id):void {
    executeUpdate("UPDATE signalements SET statut='resolu' WHERE id=:id", [":id"=>$id]);
}

// UTILISATEURS
function getAllUtilisateurs(?string $role = null):array {
    if ($role) {
        return executeSelect("SELECT u.*, r.nom AS role_nom FROM utilisateurs u JOIN roles r ON u.role_id=r.id WHERE r.nom=:role ORDER BY u.created_at DESC", [":role"=>$role]);
    }
    return executeSelect("SELECT u.*, r.nom AS role_nom FROM utilisateurs u JOIN roles r ON u.role_id=r.id ORDER BY u.created_at DESC");
}

function suspendreUtilisateur(int $id):void {
    executeUpdate("UPDATE utilisateurs SET statut='suspendu' WHERE id=:id", [":id"=>$id]);
}

function activerUtilisateur(int $id):void {
    executeUpdate("UPDATE utilisateurs SET statut='actif' WHERE id=:id", [":id"=>$id]);
}

// CATÉGORIES
function getAllCategoriesAdmin():array {
    return executeSelect("SELECT c.*, COUNT(DISTINCT a.id) AS nb_articles, COUNT(DISTINCT a.auteur_id) AS nb_auteurs FROM categories c LEFT JOIN articles a ON c.id=a.categorie_id AND a.statut='valide' GROUP BY c.id ORDER BY c.nom ASC");
}

function creerCategorie(string $nom, string $slug):void {
    executeUpdate("INSERT INTO categories (nom, slug) VALUES (:nom, :slug)", [":nom"=>$nom, ":slug"=>$slug]);
}

function supprimerCategorie(int $id):bool {
    $nb = (int)executeSelect("SELECT COUNT(*) as t FROM articles WHERE categorie_id=:id", [":id"=>$id], true)["t"];
    if ($nb > 0) return false;
    executeUpdate("DELETE FROM categories WHERE id=:id", [":id"=>$id]);
    return true;
}

// CRÉER UN COMPTE (par l'admin)
function emailExisteAdmin(string $email):bool {
    return executeSelect("SELECT id FROM utilisateurs WHERE email=:email LIMIT 1", [":email"=>$email], true) !== false;
}

function creerCompteAdmin(string $nom, string $prenom, string $email, string $mdp, int $roleId):void {
    executeUpdate("INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role_id) VALUES (:nom, :prenom, :email, :mdp, :role_id)", [
        ":nom" => $nom,
        ":prenom" => $prenom,
        ":email" => $email,
        ":mdp" => password_hash($mdp, PASSWORD_DEFAULT),
        ":role_id" => $roleId,
    ]);
}

// COMMENTAIRES ADMIN
function getAllCommentairesAdmin(?string $filtre = null):array {
    $sql = "SELECT co.*, a.titre AS article_titre, a.id AS article_id, u.nom AS auteur_nom, u.prenom AS auteur_prenom,
                   (SELECT COUNT(*) FROM signalements s WHERE s.type='commentaire' AND s.cible_id=co.id AND s.statut='ouvert') AS nb_signalements
            FROM commentaires co
            JOIN articles a ON co.article_id=a.id
            JOIN utilisateurs u ON co.auteur_id=u.id";
    if ($filtre === "signales") {
        $sql .= " WHERE (SELECT COUNT(*) FROM signalements s WHERE s.type='commentaire' AND s.cible_id=co.id AND s.statut='ouvert') > 0";
    } elseif ($filtre === "caches") {
        $sql .= " WHERE co.statut='cache'";
    }
    $sql .= " ORDER BY co.created_at DESC";
    return executeSelect($sql);
}

function masquerCommentaire(int $id):void {
    executeUpdate("UPDATE commentaires SET statut='cache' WHERE id=:id", [":id"=>$id]);
}

function garderCommentaire(int $id):void {
    executeUpdate("UPDATE commentaires SET statut='visible' WHERE id=:id", [":id"=>$id]);
}

function supprimerCommentaireAdmin(int $id):void {
    executeUpdate("DELETE FROM commentaires WHERE id=:id", [":id"=>$id]);
}
