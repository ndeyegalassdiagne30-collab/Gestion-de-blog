<?php
require_once ROOT."model/auteurModel.php";
require_once ROOT."model/lecteurModel.php"; // pour getAllCategories()
auth(); // protège tout le contrôleur 

// Dashboard auteur
$dashboard = function() {
    if (!hasRole("auteur")) { redirectTo("lecteur","home"); }
    $stats = getStatsDashboardAuteur($_SESSION["user"]["id"]);
    loadView("dashboard/dashboardAuteur", compact("stats"), "side");
};

// Mes articles
$articles = function() {
    if (!hasRole("auteur")) { redirectTo("lecteur","home"); }
    $statut = $_REQUEST["statut"] ?? null;
    $articles = getMesArticles($_SESSION["user"]["id"], $statut);
    loadView("auteurs/listeArticle", compact("articles","statut"), "side");
};

// Formulaire nouvel article
$newArticle = function() {
    if (!hasRole("auteur")) { redirectTo("lecteur","home"); }
    $categories = getAllCategories();
    $article = null; // null = c'est un ajout
    loadView("auteurs/ajoutArticle", compact("categories","article"), "side");
};

// Traitement ajout article
$saveArticle = function() {
    if (!hasRole("auteur")) { redirectTo("lecteur","home"); }
    $errors = [];
    isEmpty("titre",  $_POST["titre"]?? "", $errors, "Titre obligatoire");
    isEmpty("contenu", $_POST["contenu"]?? "", $errors, "Contenu obligatoire");
    isEmpty("categorie_id",$_POST["categorie_id"]?? "", $errors, "Catégorie obligatoire");

    if (!validate($errors)) {
        $categories = getAllCategories();
        $article    = null;
        loadView("auteurs/ajoutArticle", compact("categories","article","errors"), "side");
        return;
    }

    $titre = trim($_POST["titre"]);
    $contenu = $_POST["contenu"];
    $resume = trim($_POST["resume"] ?? "");
    $categorieId = (int)$_POST["categorie_id"];
    $statut = ($_POST["statut"] ?? "") === "brouillon" ? "brouillon" : "en_attente";

    // Générer slug unique
    $slug = genererSlug($titre);
    $base = $slug; $i = 1;
    while (slugExiste($slug)) { $slug = $base."-".$i; $i++; }

    creerArticle([
        "titre" => $titre,
        "slug" => $slug,
        "contenu" => $contenu,
        "resume" => $resume,
        "auteur_id" => $_SESSION["user"]["id"],
        "categorie_id" => $categorieId,
        "temps_lecture"=> tempsLecture($contenu),
        "statut" => $statut,
    ]);

    $msg = $statut === "brouillon" ? "Brouillon sauvegardé." : "Article soumis à la modération.";
    $_SESSION["flash"] = ["message"=>$msg,"type"=>"success"];
    redirectTo("auteur","articles");
};

// Formulaire modifier article
$editArticle = function() {
    if (!hasRole("auteur")) { redirectTo("lecteur","home"); }
    $id = (int)($_REQUEST["id"] ?? 0);
    $article = getMonArticle($id, $_SESSION["user"]["id"]);
    if (!$article) { redirectTo("auteur","articles"); }
    $categories = getAllCategories();
    loadView("auteurs/ajoutArticle", compact("categories","article"), "side");
};

// Traitement modification article
$updateArticle = function() {
    if (!hasRole("auteur")) { redirectTo("lecteur","home"); }
    $id = (int)($_REQUEST["id"] ?? 0);
    $errors = [];
    isEmpty("titre", $_POST["titre"]?? "", $errors, "Titre obligatoire");
    isEmpty("contenu", $_POST["contenu"]?? "", $errors, "Contenu obligatoire");
    isEmpty("categorie_id",$_POST["categorie_id"]?? "", $errors, "Catégorie obligatoire");

    if (validate($errors)) {
        modifierArticle($id, $_SESSION["user"]["id"], [
            "titre" => trim($_POST["titre"]),
            "contenu" => $_POST["contenu"],
            "resume" => trim($_POST["resume"] ?? ""),
            "categorie_id" => (int)$_POST["categorie_id"],
            "statut" => ($_POST["statut"]??"") === "brouillon" ? "brouillon" : "en_attente",
        ]);
        $_SESSION["flash"] = ["message"=>"Article mis à jour.","type"=>"success"];
        redirectTo("auteur","articles");
    }

    $article = getMonArticle($id, $_SESSION["user"]["id"]);
    $categories = getAllCategories();
    loadView("auteurs/ajoutArticle", compact("categories","article","errors"), "side");
};

// Suppression article
$deleteArticle = function() {
    if (!hasRole("auteur")) { redirectTo("lecteur","home"); }
    $id = (int)($_REQUEST["id"] ?? 0);
    supprimerArticle($id, $_SESSION["user"]["id"]);
    $_SESSION["flash"] = ["message"=>"Article supprimé.","type"=>"success"];
    redirectTo("auteur","articles");
};

// Commentaires reçus
$commentaires = function() {
    if (!hasRole("auteur")) { redirectTo("lecteur","home"); }
    $filtre = $_REQUEST["filtre"] ?? "tous";
    $commentaires = getCommentairesPourAuteur($_SESSION["user"]["id"]);
    if ($filtre === "signales") {
        $commentaires = array_filter($commentaires, fn($c) => $c["nb_signalements"] > 0);
    }
    loadView("auteurs/listeCommentaires", compact("commentaires","filtre"), "side");
};

// --- Tableau des actions ---
$actions = [
    "dashboard" => $dashboard,
    "articles" => $articles,
    "newArticle" => $newArticle,
    "saveArticle" => $saveArticle,
    "editArticle" => $editArticle,
    "updateArticle"=> $updateArticle,
    "deleteArticle"=> $deleteArticle,
    "commentaires" => $commentaires,
];

$action = $_REQUEST["action"] ?? "dashboard";

if (array_key_exists($action, $actions)) {
    $actions[$action]();
} else {
    echo "Action introuvable — auteur";
    exit();
}
