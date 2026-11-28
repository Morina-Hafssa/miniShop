<?php
// Ajout d'un produit au panier (session)
session_start();
require_once __DIR__ . '/includes/fonctions.php';

//  utilisateur doit etre connecté 
if (!estConnecte()) {
    rediriger('connexion.php');
}

$id = (int)($_GET['id'] ?? 0);
$produit = trouverProduit($pdo, $id);

if ($produit) {
    // Initialiser le panier s'il n'existe pas
    if (!isset($_SESSION['panier'])) {
        $_SESSION['panier'] = [];
    }
    
    if (isset($_SESSION['panier'][$id])) {
        $_SESSION['panier'][$id]++;
    } else {
        $_SESSION['panier'][$id] = 1;
    }
}

rediriger('panier.php');