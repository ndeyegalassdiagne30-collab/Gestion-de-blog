<?php
require_once ROOT."model/authModel.php";

//Afficher et traiter le formulaire de connexion
$login = function() {
    if (isConnected()) {
        if (hasRole("admin")) redirectTo("admin","dashboard");
        elseif (hasRole("auteur")) redirectTo("auteur","dashboard");
        else redirectTo("lecteur","home");
    }

    $errors = [];

    if (isset($_POST["connect"])) {
        isEmpty("email",$_POST["email"],$errors, "Email obligatoire");
        isEmpty("mot_de_passe",$_POST["mot_de_passe"],$errors, "Mot de passe obligatoire");

        if (validate($errors)) {
            $user = trouverParEmail($_POST["email"]);

            if ($user && password_verify($_POST["mot_de_passe"], $user["mot_de_passe"])) {
                if ($user["statut"] === "suspendu") {
                    $errors["connect"] = "Votre compte est suspendu.";
                } else {
                    $_SESSION["user"] = $user;
                    $_SESSION["flash"] = ["message" => "Bienvenue ".$user["prenom"]." !", "type" => "success"];

                    if (hasRole("admin"))redirectTo("admin","dashboard");
                    elseif (hasRole("auteur")) redirectTo("auteur","dashboard");
                    else redirectTo("lecteur","home");
                }
            } else {
                $errors["connect"] = "Email ou mot de passe incorrect";
            }
        }
    }

    loadView("auth/login", ["errors" => $errors], "auth");
};

// --- Action : Afficher et traiter le formulaire d'inscription ---
$register = function() {
    if (isConnected()) { redirectTo("lecteur","home"); }

    $errors = [];

    if (isset($_POST["inscrire"])) {
        isEmpty("nom", $_POST["nom"], $errors, "Nom obligatoire");
        isEmpty("prenom", $_POST["prenom"], $errors, "Prénom obligatoire");
        isEmpty("email", $_POST["email"], $errors, "Email obligatoire");
        isEmpty("mot_de_passe",$_POST["mot_de_passe"], $errors, "Mot de passe obligatoire");
        isEmpty("confirmer_mdp",$_POST["confirmer_mdp"],$errors,"Confirmation obligatoire");

        if (validate($errors)) {
            if (!isMail($_POST["email"])) {
                $errors["email"] = "Email invalide";
            } elseif ($_POST["mot_de_passe"] !== $_POST["confirmer_mdp"]) {
                $errors["confirmer_mdp"] = "Les mots de passe ne correspondent pas";
            } elseif (strlen($_POST["mot_de_passe"]) < 6) {
                $errors["mot_de_passe"] = "Minimum 6 caractères";
            } elseif (emailExiste($_POST["email"])) {
                $errors["email"] = "Cet email est déjà utilisé";
            } else {
                // On accepte seulement 2 (auteur) ou 3 (lecteur), sinon lecteur par défaut
                $roleId = (($_POST["role"] ?? "3") === "2") ? 2 : 3;
                creerCompte(
                    trim($_POST["nom"]),
                    trim($_POST["prenom"]),
                    trim($_POST["email"]),
                    $_POST["mot_de_passe"],
                    $roleId
                );
                $_SESSION["flash"] = ["message" => "Compte créé ! Connectez-vous.", "type" => "success"];
                redirectTo("auth","login");
            }
        }
    }

    loadView("auth/register", ["errors" => $errors], "auth");
};

//Déconnexion 
$logout = function() {
    session_unset();
    session_destroy();
    session_start();
    $_SESSION["flash"] = ["message" => "Vous êtes déconnecté.", "type" => "success"];
    redirectTo("auth","login");
};

$actions = [
    "login" => $login,
    "register" => $register,
    "logout" => $logout,
];

$action = $_REQUEST["action"] ?? "login";

if (array_key_exists($action, $actions)) {
    $actions[$action]();
} else {
    echo "Action introuvable  auth";
    exit();
}
