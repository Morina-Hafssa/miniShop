<?php

// Détection du thème (cookie) — valeur par défaut : clair
$theme = $_COOKIE['theme'] ?? 'clair';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>MiniShop</title>
    <link rel="stylesheet" href="/miniShop/css/style.css">
</head>
<body class="theme-<?= e($theme) ?>">

<header>
    <h1><a href="/miniShop/index.php">🛒 MiniShop</a></h1>
    <nav>
        <a href="/miniShop/index.php">Catalogue</a>

        <?php if (estConnecte()): ?>
            <a href="/miniShop/panier.php">Panier</a>
            <span>Bonjour <?= e($_SESSION['utilisateur']['nom']) ?></span>
            <?php if (estAdmin()): ?>
                <a href="/miniShop/admin_produits.php">Admin</a>
            <?php endif; ?>
            <a href="/miniShop/deconnexion.php">Déconnexion</a>
        <?php else: ?>
            <a href="/miniShop/connexion.php">Connexion</a>
            <a href="/miniShop/inscription.php">Inscription</a>
        <?php endif; ?>

        <!-- Sélecteur de thème -->
        <a href="/miniShop/theme.php?t=<?= $theme === 'clair' ? 'sombre' : 'clair' ?>">
            Thème <?= $theme === 'clair' ? '🌙' : '☀️' ?>
        </a>
    </nav>
</header>

<main>