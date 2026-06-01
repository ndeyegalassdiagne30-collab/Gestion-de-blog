<?php

// CONNEXION BASE DE DONNÉES — PostgreSQL

function openConnexion() {
    $con = null;
    try {
        // PostgreSQL : on change juste "mysql:" par "pgsql:"
        $con = new PDO('pgsql:host=postgresql-ngd.alwaysdata.net;port=5432;dbname=ngd_gestion_blog', 'ngd', 'mHA@mQ7DmrBa.ek');
        $con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $con->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $con;
    } catch (PDOException $e) {
        die('Erreur : ' . $e->getMessage());
    }
}

function closeConnexion($con) {
    $con = null;
}

// Fonction pour les SELECT (lire des données)
// $one = true  → retourne une seule ligne
// $one = false → retourne toutes les lignes
function executeSelect(string $sql, array $data = [], $one = false) {
    $result = null;
    $conn = openConnexion();
    $statement = $conn->prepare($sql);
    count($data) == 0 ? $statement->execute() : $statement->execute($data);
    $result = $one == true ? $statement->fetch() : $statement->fetchAll();
    closeConnexion($conn);
    return $result;
}

// Fonction pour INSERT, UPDATE, DELETE (modifier des données)
function executeUpdate(string $sql, array $data) {
    $conn = openConnexion();
    $statement = $conn->prepare($sql);
    $statement->execute($data);
    closeConnexion($conn);
}
