<?php

session_start();
require_once __DIR__ . '/includes/fonctions.php';

if (!estAdmin()) die("Accès refusé.");

$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom   = trim($_POST['nom'] ?? '');
    $desc  = trim($_POST['description'] ?? '');
    $prix  = (float)($_POST['prix'] ?? 0);
    $stock = (int)($_POST['stock'] ?? 0);

    if ($nom === '')    $erreurs[] = "Nom obligatoire.";
    if ($prix <= 0)     $erreurs[] = "Prix invalide.";

    if (empty($erreurs)) {
        // Génération automatique du slug
        $slug = genererSlug($nom);

        $stmt = $pdo->prepare(
            "INSERT INTO produits (nom, slug, description, prix, stock)
             VALUES (:nom, :slug, :desc, :prix, :stock)"
        );
        $stmt->execute([
            ':nom'   => $nom,
            ':slug'  => $slug,
            ':desc'  => $desc,
            ':prix'  => $prix,
            ':stock' => $stock,
        ]);
        rediriger('admin_produits.php');
    }
}

include __DIR__ . '/includes/header.php';
?>

<h2>Ajouter un produit</h2>
<?php foreach ($erreurs as $err): ?>
    <p class="erreur"><?= e($err) ?></p>
<?php endforeach; ?>

<form method="post">
    <label>Nom : <input type="text" name="nom" required></label>
    <label>Description : <textarea name="description"></textarea></label>
    <label>Prix (MAD) : <input type="number" step="0.01" name="prix" required></label>
    <label>Stock : <input type="number" name="stock" value="0"></label>
    <button type="submit">Enregistrer</button>
</form>

<?php include __DIR__ . '/includes/footer.php'; ?>