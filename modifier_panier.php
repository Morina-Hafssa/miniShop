<?php

session_start();
require_once __DIR__ . '/includes/fonctions.php';

if (!estConnecte()) {
    rediriger('connexion.php');
}

// Retrait d'un produit
if (isset($_GET['supprimer'])) {
    $id = (int)($_GET['id'] ?? 0);
    unset($_SESSION['panier'][$id]); // supprime l'entrée
    rediriger('panier.php');
}

// Modification de quantité
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id  = (int)($_POST['id'] ?? 0);
    $qte = (int)($_POST['qte'] ?? 1);
    if ($qte < 1) $qte = 1; // garde-fou

    if (isset($_SESSION['panier'][$id])) {
        $_SESSION['panier'][$id] = $qte;
    }
}

rediriger('panier.php');