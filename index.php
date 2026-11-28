<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
require_once __DIR__ . '/includes/fonctions.php';

// Recherche 
$motCle = $_GET['q'] ?? '';

if ($motCle !== '') {
    $produits = rechercherProduits($pdo, $motCle);
    // Mémoriser la dernière recherche dans un cookie 30 jours
    setcookie('derniere_recherche', $motCle, [
        'expires'  => time() + 30 * 24 * 3600,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
} else {
    $produits = listerProduits($pdo);
}

// Dernière recherche mémorisée
$derniereRecherche = $_COOKIE['derniere_recherche'] ?? '';

include __DIR__ . '/includes/header.php';
?>
<link rel="stylesheet" href="css/style.css">
<h2>Catalogue</h2>

<form method="get" action="index.php" class="rechercher">
    <input type="text" name="q" value="<?= e($motCle) ?>" placeholder="Rechercher un produit...">
    <button type="submit">Rechercher</button>
</form>

<?php if ($derniereRecherche !== ''): ?>
    <p><em>Votre dernière recherche : <?= e($derniereRecherche) ?></em></p>
<?php endif; ?>

<div class="produits">
    <?php if (count($produits) === 0): ?>
        <p>Aucun produit trouvé.</p>
    <?php else: ?>
        <?php foreach ($produits as $p): ?>
            <div class="carte">
                <h3>
                    <a href="produit.php?id=<?= (int)$p['id'] ?>">
                        <?= e($p['nom']) ?>
                    </a>
                </h3>
                <p class="slug"><?= e($p['slug']) ?></p>
                <p><?= e(raccourcir($p['description'])) ?></p>
                <p class="prix"><?= formaterPrix((float)$p['prix']) ?></p>
                <?php if (estConnecte()): ?>
                    <a class="btn" href="ajouter_panier.php?id=<?= (int)$p['id'] ?>">
                        Ajouter au panier
                    </a>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>