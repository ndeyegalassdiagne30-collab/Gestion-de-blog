<?php

require_once ROOT."model/adminModel.php";
auth(); // protège tout le contrôleur

// Dashboard
$dashboard = function() {
    if (!hasRole("admin")) { redirectTo("lecteur","home"); }
    $stats = getStatsDashboardAdmin();
    loadView("dashboard/dashboardAdmin", compact("stats"), "side");
};

// Modération articles
$moderation = function() {
    if (!hasRole("admin")) { redirectTo("lecteur","home"); }
    $vue = $_REQUEST["vue"] ?? "a-traiter";
    $articles = getArticlesEnAttente();
    $articleId = (int)($_REQUEST["id"] ?? 0);
    $articleActif = $articleId > 0 ? getArticleAdminById($articleId) : ($articles[0] ?? null);
    loadView("admins/moderation", compact("articles","articleActif","vue"), "side");
};

// Valider un article
$valider = function() {
    if (!hasRole("admin")) { redirectTo("lecteur","home"); }
    $id = (int)($_REQUEST["id"] ?? 0);
    validerArticle($id);
    $_SESSION["flash"] = ["message"=>"Article validé et publié !","type"=>"success"];
    redirectTo("admin","moderation");
};

// Rejeter un article
$rejeter = function() {
    if (!hasRole("admin")) { redirectTo("lecteur","home"); }
    $id   = (int)($_REQUEST["id"] ?? 0);
    $note = trim($_POST["note_rejet"] ?? "");
    rejeterArticle($id, $note);
    $_SESSION["flash"] = ["message"=>"Article rejeté.","type"=>"success"];
    redirectTo("admin","moderation");
};

// Signalements
$signalements = function() {
    if (!hasRole("admin")) { redirectTo("lecteur","home"); }
    $signalements = getAllSignalements();
    loadView("admins/listeSignalement", compact("signalements"), "side");
};

// Résoudre un signalement
$resoudreSignal = function() {
    if (!hasRole("admin")) { redirectTo("lecteur","home"); }
    $id = (int)($_REQUEST["id"] ?? 0);
    resoudreSignalement($id);
    $_SESSION["flash"] = ["message"=>"Signalement résolu.","type"=>"success"];
    redirectTo("admin","signalements");
};

// Utilisateurs
$utilisateurs = function() {
    if (!hasRole("admin")) { redirectTo("lecteur","home"); }
    $role = $_REQUEST["role"] ?? null;
    $utilisateurs = getAllUtilisateurs($role);
    loadView("admins/listeUtilisateur", compact("utilisateurs","role"), "side");
};

// Suspendre utilisateur
$suspendre = function() {
    if (!hasRole("admin")) { redirectTo("lecteur","home"); }
    $id = (int)($_REQUEST["id"] ?? 0);
    suspendreUtilisateur($id);
    $_SESSION["flash"] = ["message"=>"Utilisateur suspendu.","type"=>"success"];
    redirectTo("admin","utilisateurs");
};

// Activer utilisateur
$activer = function() {
    if (!hasRole("admin")) { redirectTo("lecteur","home"); }
    $id = (int)($_REQUEST["id"] ?? 0);
    activerUtilisateur($id);
    $_SESSION["flash"] = ["message"=>"Utilisateur réactivé.","type"=>"success"];
    redirectTo("admin","utilisateurs");
};

// Catégories
$categories = function() {
    if (!hasRole("admin")) { redirectTo("lecteur","home"); }

    $errors     = [];
    if (isset($_POST["creer"])) {
        $nom  = trim($_POST["nom"] ?? "");
        $slug = trim($_POST["slug"] ?? "");
        isEmpty("nom", $nom, $errors, "Nom obligatoire");
        if (validate($errors)) {
            if (empty($slug)) $slug = genererSlug($nom);
            creerCategorie($nom, $slug);
            $_SESSION["flash"] = ["message"=>"Catégorie créée !","type"=>"success"];
            redirectTo("admin","categories");
        }
    }

    $categories = getAllCategoriesAdmin();
    loadView("admins/listeCategories", compact("categories","errors"), "side");
};

// Supprimer catégorie
$deleteCategorie = function() {
    if (!hasRole("admin")) { redirectTo("lecteur","home"); }
    $id  = (int)($_REQUEST["id"] ?? 0);
    $ok  = supprimerCategorie($id);
    $msg = $ok ? "Catégorie supprimée." : "Impossible : des articles utilisent cette catégorie.";
    $_SESSION["flash"] = ["message"=>$msg, "type"=>$ok?"success":"error"];
    redirectTo("admin","categories");
};

// Commentaires admin
$commentaires = function() {
    if (!hasRole("admin")) { redirectTo("lecteur","home"); }
    $filtre = $_REQUEST["filtre"] ?? null;
    $commentaires = getAllCommentairesAdmin($filtre);
    loadView("admins/listeCommentaires", compact("commentaires","filtre"), "side");
};

// Supprimer commentaire
$deleteComment = function() {
    if (!hasRole("admin")) { redirectTo("lecteur","home"); }
    $id = (int)($_REQUEST["id"] ?? 0);
    supprimerCommentaireAdmin($id);
    $_SESSION["flash"] = ["message"=>"Commentaire supprimé.","type"=>"success"];
    redirectTo("admin","commentaires");
};

// Masquer commentaire
$hideComment = function() {
    if (!hasRole("admin")) { redirectTo("lecteur","home"); }
    $id = (int)($_REQUEST["id"] ?? 0);
    masquerCommentaire($id);
    $_SESSION["flash"] = ["message"=>"Commentaire masqué.","type"=>"success"];
    redirectTo("admin","commentaires");
};

// Garder commentaire
$keepComment = function() {
    if (!hasRole("admin")) { redirectTo("lecteur","home"); }
    $id = (int)($_REQUEST["id"] ?? 0);
    garderCommentaire($id);
    $_SESSION["flash"] = ["message"=>"Commentaire remis visible.","type"=>"success"];
    redirectTo("admin","commentaires");
};

// Formulaire créer un compte
$newCompte = function() {
    if (!hasRole("admin")) { redirectTo("lecteur","home"); }
    loadView("admins/creerCompte", ["errors" => []], "side");
};

// Traitement créer un compte
$saveCompte = function() {
    if (!hasRole("admin")) { redirectTo("lecteur","home"); }
    $errors = [];
    isEmpty("nom", $_POST["nom"] ?? "",          $errors, "Nom obligatoire");
    isEmpty("prenom", $_POST["prenom"] ?? "",        $errors, "Prénom obligatoire");
    isEmpty("email",$_POST["email"] ?? "",         $errors, "Email obligatoire");
    isEmpty("mot_de_passe", $_POST["mot_de_passe"] ?? "",  $errors, "Mot de passe obligatoire");

    if (validate($errors)) {
        if (!isMail($_POST["email"])) {
            $errors["email"] = "Email invalide";
        } elseif (strlen($_POST["mot_de_passe"]) < 6) {
            $errors["mot_de_passe"] = "Minimum 6 caractères";
        } elseif (emailExisteAdmin($_POST["email"])) {
            $errors["email"] = "Cet email est déjà utilisé";
        } else {
            $roleId = (int)($_POST["role_id"] ?? 3);
            if (!in_array($roleId, [2, 3])) { $roleId = 3; }
            creerCompteAdmin(
                trim($_POST["nom"]),
                trim($_POST["prenom"]),
                trim($_POST["email"]),
                $_POST["mot_de_passe"],
                $roleId
            );
            $_SESSION["flash"] = ["message" => "Compte créé avec succès.", "type" => "success"];
            redirectTo("admin", "utilisateurs");
        }
    }

    loadView("admins/creerCompte", compact("errors"), "side");
};

// Tableau des actions
$actions = [
    "dashboard" => $dashboard,
    "moderation" => $moderation,
    "valider" => $valider,
    "rejeter" => $rejeter,
    "signalements" => $signalements,
    "resoudreSignal" => $resoudreSignal,
    "utilisateurs" => $utilisateurs,
    "suspendre" => $suspendre,
    "activer" => $activer,
    "categories" => $categories,
    "deleteCategorie"=> $deleteCategorie,
    "commentaires" => $commentaires,
    "deleteComment" => $deleteComment,
    "hideComment" => $hideComment,
    "keepComment"=> $keepComment,
    "newCompte"  => $newCompte,
    "saveCompte" => $saveCompte,
];

$action = $_REQUEST["action"] ?? "dashboard";

if (array_key_exists($action, $actions)) {
    $actions[$action]();
} else {
    echo "Action introuvable — admin";
    exit();
}
