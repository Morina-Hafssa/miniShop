<?php
// Connexion centralisée à la base de données via PDO

$dsn = 'mysql:host=localhost;dbname=minishop;charset=utf8mb4';

try {
    // Création de l'objet PDO
    $pdo = new PDO($dsn, 'root', '', [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // exceptions en cas d'erreur
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // résultats en tableau associatif
        PDO::ATTR_EMULATE_PREPARES   => false,                  // vraies requêtes préparées
    ]);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}