<?php

$controllers = [
    "auth" => "auth",
    "lecteur" => "lecteur",
    "auteur" => "auteur",
    "admin" => "admin",
];

// On lit le contrôleur demandé (par défaut : lecteur pour la page d'accueil)
$controller = $_REQUEST["controller"] ?? "lecteur";

if (array_key_exists($controller, $controllers)) {
    $path = ROOT."controller/".$controllers[$controller]."Controller.php";
} else {
    echo "Contrôleur introuvable";
    exit();
}

require_once($path);
