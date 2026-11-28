<?php

session_start();
require_once __DIR__ . '/includes/fonctions.php';

if (!estAdmin()) die("Accès refusé.");

$id = (int)($_GET['id'] ?? 0);
$produit = trouverProduit($pdo, $id);
if (!$produit) die("Produit introuvable.");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom   = trim($_POST['nom'] ?? '');
    $desc  = trim($_POST['description'] ?? '');
    $prix  = (float)($_POST['prix'] ?? 0);
    $stock = (int)($_POST['stock'] ?? 0);

    if ($nom !== '' && $prix > 0) {
        $slug = genererSlug($nom);
        $stmt = $pdo->prepare(
            "UPDATE produits SET nom=:nom, slug=:slug, description=:desc,
             prix=:prix, stock=:stock WHERE id=:id"
        );
        $stmt->execute([
            ':nom'   => $nom,
            ':slug'  => $slug,
            ':desc'  => $desc,
            ':prix'  => $prix,
            ':stock' => $stock,
            ':id'    => $id,
        ]);
        rediriger('admin_produits.php');
    }
}

include __DIR__ . '/includes/header.php';
?>

<h2>Modifier le produit</h2>

<form method="post">
    <label>Nom : <input type="text" name="nom" value="<?= e($produit['nom']) ?>" required></label>
    <label>Description : <textarea name="description"><?= e($produit['description']) ?></textarea></label>
    <label>Prix : <input type="number" step="0.01" name="prix" value="<?= e($produit['prix']) ?>" required></label>
    <label>Stock : <input type="number" name="stock" value="<?= (int)$produit['stock'] ?>"></label>
    <button type="submit">Mettre à jour</button>
</form>

<?php include __DIR__ . '/includes/footer.php'; ?>