<?php
require_once ROOT."model/lecteurModel.php";

// Page d'accueil
$home = function() {
    $articles = getAllArticlesPublies(6, 0);
    $populaires = getArticlesPopulaires(4);
    $categories = getAllCategories();
    $auteurs = getAllAuteurs();
    $stats = getStatsGlobales();
    loadView("lecteurs/home", compact("articles","populaires","categories","auteurs","stats"));
};

// Page toutes les catégories
$categories = function() {
    $categories = getAllCategories();
    $articles   = getAllArticlesPublies(6, 0);
    loadView("lecteurs/categories", compact("categories","articles"));
};

// Page articles d'une catégorie
$category = function() {
    $id = (int)($_REQUEST["id"] ?? 0);
    $categorie = getCategorieById($id);
    if (!$categorie) { redirectTo("lecteur","categories"); }
    $categories = getAllCategories();
    $articles = getArticlesByCategorie($id);
    loadView("lecteurs/categories", compact("categories","articles","categorie"));
};

// Page détail article
$article = function() {
    $id = (int)($_REQUEST["id"] ?? 0);
    $article = getArticlePublicById($id);
    if (!$article) { redirectTo("lecteur","home"); }
    $commentaires = getCommentairesArticle($id);
    loadView("lecteurs/article", compact("article","commentaires"));
};

// Page auteurs
$authors = function() {
    $auteurs = getAllAuteurs();
    loadView("lecteurs/auteurs", compact("auteurs"));
};

// Page à propos
$about = function() {
    $stats = getStatsGlobales();
    $auteurs = getAllAuteurs();
    loadView("lecteurs/about", compact("stats","auteurs"));
};

// Ajouter un commentaire (POST)
$addComment = function() {
    if (!isConnected()) {
        $_SESSION["flash"] = ["message"=>"Connectez-vous pour commenter.","type"=>"error"];
        redirectTo("auth","login");
    }
    $articleId = (int)($_POST["article_id"] ?? 0);
    $contenu   = trim($_POST["contenu"] ?? "");
    if (!empty($contenu) && $articleId > 0) {
        ajouterCommentaire($articleId, $_SESSION["user"]["id"], $contenu);
        $_SESSION["flash"] = ["message"=>"Commentaire publié !","type"=>"success"];
    }
    redirectTo("lecteur","article",["id"=>$articleId]);
};

// Signaler un article ou commentaire (POST)
$signaler = function() {
    if (!isConnected()) {
        $_SESSION["flash"] = ["message"=>"Connectez-vous pour signaler.","type"=>"error"];
        redirectTo("auth","login");
    }
    $type = trim($_POST["type"]      ?? "");
    $cibleId = (int)($_POST["cible_id"] ?? 0);
    $motif = trim($_POST["motif"]     ?? "");
    $articleId = (int)($_POST["article_id"] ?? 0);
    if (in_array($type,["article","commentaire"]) && $cibleId > 0 && !empty($motif)) {
        ajouterSignalement($type, $cibleId, $motif, $_SESSION["user"]["id"]);
        $_SESSION["flash"] = ["message"=>"Signalement envoyé.","type"=>"success"];
    }
    redirectTo("lecteur","article",["id"=>$articleId]);
};

// --- Tableau des actions ---
$actions = [
    "home" => $home,
    "categories" => $categories,
    "category" => $category,
    "article" => $article,
    "authors" => $authors,
    "about" => $about,
    "addComment" => $addComment,
    "signaler" => $signaler,
    // dashboard lecteur → redirige vers home
    "dashboard"  => $home,
];

$action = $_REQUEST["action"] ?? "home";

if (array_key_exists($action, $actions)) {
    $actions[$action]();
} else {
    echo "Action introuvable — lecteur";
    exit();
}
