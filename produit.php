<?php
//  Fiche produit 
session_start();
require_once __DIR__ . '/includes/fonctions.php';

$id = (int)($_GET['id'] ?? 0);
$produit = trouverProduit($pdo, $id);

if (!$produit) {
    die("Produit introuvable.");
}

//  Gestion du cookie "3 derniers consultés"
$derniers = [];
if (!empty($_COOKIE['derniers_consultes'])) {
    // transforme la chaîne JSON en tableau
    $derniers = json_decode($_COOKIE['derniers_consultes'], true) ?? [];
}
// Retirer l'id s'il est déjà présent
$derniers = array_values(array_diff($derniers, [$id]));
// Ajouter l'id en tête
array_unshift($derniers, $id);
// Garder seulement 3
$derniers = array_slice($derniers, 0, 3);
// Enregistrer en json
setcookie('derniers_consultes', json_encode($derniers), [
    'expires'  => time() + 30 * 24 * 3600,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax',
]);

include __DIR__ . '/includes/header.php';
?>

<h2><?= e($produit['nom']) ?></h2>
<p class="slug"><?= e($produit['slug']) ?></p>
<p><?= e($produit['description']) ?></p>
<p class="prix"><?= formaterPrix((float)$produit['prix']) ?></p>
<p>Stock : <?= (int)$produit['stock'] ?></p>

<?php if (estConnecte()): ?>
    <a class="btn" href="ajouter_panier.php?id=<?= (int)$produit['id'] ?>">Ajouter au panier</a>
<?php endif; ?>

<h3>Les 3 derniers produits consultés</h3>
<ul>
    <?php foreach ($derniers as $pid): ?>
        <?php $p = trouverProduit($pdo, (int)$pid); ?>
        <?php if ($p): ?>
            <li><a href="produit.php?id=<?= (int)$p['id'] ?>"><?= e($p['nom']) ?></a></li>
        <?php endif; ?>
    <?php endforeach; ?>
</ul>

<?php include __DIR__ . '/includes/footer.php'; ?>