<?php
// Vérifie si un champ est vide et ajoute l'erreur dans $errors

function isEmpty(string $key, $value, array &$errors, string $msg = "Ce champ est obligatoire"):void {
    if (empty(trim($value))) {
        $errors[$key] = $msg;
    }
}

// Retourne true s'il n'y a aucune erreur

function validate(array $errors):bool {
    return count($errors) == 0;
}

// Vérifie si un email est valide
function isMail($value):bool {
    return filter_var($value, FILTER_VALIDATE_EMAIL) !== false;
}

// Vérifie si une valeur est numérique
function isNumeric($value):bool {
    return is_numeric($value);
}
