<?php
// admin_produits.php — Liste et gestion des produits (admin)
session_start();
require_once __DIR__ . '/includes/fonctions.php';

if (!estAdmin()) {
    die("Accès réservé aux administrateurs.");
}

$produits = listerProduits($pdo);

include __DIR__ . '/includes/header.php';
?>

<h2>Gestion des produits</h2>
<a class="btn" href="admin_ajouter.php">+ Ajouter un produit</a>

<table>
    <thead>
        <tr><th>ID</th><th>Nom</th><th>Prix</th><th>Stock</th><th>Actions</th></tr>
    </thead>
    <tbody>
    <?php foreach ($produits as $p): ?>
        <tr>
            <td><?= (int)$p['id'] ?></td>
            <td><?= e($p['nom']) ?></td>
            <td><?= formaterPrix((float)$p['prix']) ?></td>
            <td><?= (int)$p['stock'] ?></td>
            <td>
                <a href="admin_modifier.php?id=<?= (int)$p['id'] ?>">Modifier</a>
                <a href="admin_supprimer.php?id=<?= (int)$p['id'] ?>"
                   onclick="return confirm('Supprimer ce produit ?')">Supprimer</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?php include __DIR__ . '/includes/footer.php'; ?>