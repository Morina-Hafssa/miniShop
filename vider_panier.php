<?php

session_start();
require_once __DIR__ . '/includes/fonctions.php';

if (!estConnecte()) {
    rediriger('connexion.php');
}

unset($_SESSION['panier']); // supprime tout le panier
rediriger('panier.php');