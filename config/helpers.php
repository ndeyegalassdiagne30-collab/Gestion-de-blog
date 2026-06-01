<?php

// HELPERS — Fonctions utilitaires

// Affiche une variable de façon lisible (pour déboguer)
function dd($test) {
    echo "<pre>";
    var_dump($test);
    echo "</pre>";
    die("E221 metti na");
}


// Charge une vue dans un layout

function loadView(string $view, array $datas = [], string $layout = "base") {
    ob_start();
    extract($datas); // transforme ['articles'=>...] en $articles
    require_once(ROOT."views/".$view.".php");
    $content = ob_get_clean();
    require_once ROOT."views/layout/".$layout.".layout.php";
}

// Génère une URL vers un contrôleur/action

function path(string $controller, string $action, array $params = []):string {
    $url = WEBROOT."index.php?controller=$controller&action=$action";
    foreach ($params as $cle => $valeur) {
        $url .= "&$cle=".urlencode($valeur);
    }
    return $url;
}

// Redirige vers un contrôleur/action

function redirectTo(string $controller, string $action, array $params = []):void {
    header('Location:'.path($controller, $action, $params));
    exit();
}



// Vérifie si l'utilisateur est connecté
function isConnected():bool {
    return isset($_SESSION["user"]);
}

// Vérifie si l'utilisateur a un rôle précis
function hasRole(string $role):bool {
    return isset($_SESSION["user"]["role"]) && $_SESSION["user"]["role"] == $role;
}

// Protège une page (redirige vers login si pas connecté)

function auth():void {
    if (!isConnected()) {
        redirectTo("auth","login");
    }
}

// Protège une page ET vérifie le rôle
function authRole(string $role):void {
    auth();
    if (!hasRole($role)) {
        redirectTo("lecteur","home");
    }
}

// Compte le nombre de lignes dans une table
function countTable(string $table):int {
    $sql = "SELECT COUNT(*) as total FROM $table";
    return (int)executeSelect($sql, [], true)["total"];
}

// Protège contre les attaques XSS (toujours utiliser avant d'afficher)
function e(string $valeur):string {
    return htmlspecialchars($valeur, ENT_QUOTES, 'UTF-8');
}

// Génère un slug depuis un texte
function genererSlug(string $texte):string {
    $texte = mb_strtolower($texte, 'UTF-8');
    $accents = ['à'=>'a','â'=>'a','é'=>'e','è'=>'e','ê'=>'e','ë'=>'e','î'=>'i','ï'=>'i','ô'=>'o','ù'=>'u','û'=>'u','ç'=>'c'];
    $texte = strtr($texte, $accents);
    $texte = preg_replace('/[^a-z0-9]+/', '-', $texte);
    return trim($texte, '-');
}

// Formate une date en français lisible
// Ex: "2026-05-12 10:30:00" → "12 mai 2026"
function formatDate(string $date):string {
    $mois = ['','jan','fév','mars','avr','mai','juin','juil','août','sep','oct','nov','déc'];
    $ts = strtotime($date);
    return date('d', $ts).' '.$mois[(int)date('m',$ts)].' '.date('Y',$ts);
}

// Raccourcit un texte
function extraire(string $texte, int $longueur = 150):string {
    $texte = strip_tags($texte);
    if (mb_strlen($texte) <= $longueur) return $texte;
    return mb_substr($texte, 0, $longueur).'…';
}

// Calcule le temps de lecture estimé
function tempsLecture(string $texte):int {
    return max(1, (int)ceil(str_word_count(strip_tags($texte)) / 200));
}
