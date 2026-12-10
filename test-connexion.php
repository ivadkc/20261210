<?php

require_once __DIR__ . "/lib/database.php";

try {
    $pdo = obtenirConnexion();
    echo "Connexion réussie";
} catch (PDOException $exception) {
    echo "Connexion impossible";
}