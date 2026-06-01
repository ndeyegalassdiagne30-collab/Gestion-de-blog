<?php

// Cherche un utilisateur par email (avec son rôle)
function trouverParEmail(string $email) {
    $sql = "SELECT u.*, r.nom AS role
            FROM utilisateurs u
            JOIN roles r ON u.role_id = r.id
            WHERE u.email = :email
            LIMIT 1";
    return executeSelect($sql, [":email" => $email], true);
}

// Vérifie si un email existe déjà
function emailExiste(string $email):bool {
    $sql = "SELECT id FROM utilisateurs WHERE email = :email LIMIT 1";
    return executeSelect($sql, [":email" => $email], true) !== false;
}

// Crée un nouveau compte avec le rôle choisi (2=auteur, 3=lecteur)
function creerCompte(string $nom, string $prenom, string $email, string $mdp, int $roleId = 3):void {
    $sql = "INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role_id)
            VALUES (:nom, :prenom, :email, :mdp, :role_id)";
    executeUpdate($sql, [
        ":nom" => $nom,
        ":prenom" => $prenom,
        ":email" => $email,
        ":mdp" => password_hash($mdp, PASSWORD_DEFAULT),
        ":role_id" => $roleId,
    ]);
}
