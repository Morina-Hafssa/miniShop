<?php
session_start();
require_once __DIR__ . '/includes/fonctions.php';

if (!estConnecte()) {
    rediriger('connexion.php');
}

// Récupérer les données du panier
$panier = $_SESSION['panier'] ?? [];
$lignes = [];
$total  = 0;

foreach ($panier as $id => $qte) {
    $p = trouverProduit($pdo, (int)$id);
    if ($p) {
        $sousTotal = $p['prix'] * $qte;
        $total += $sousTotal;
        $lignes[] = [
            'id'         => $p['id'],
            'nom'        => $p['nom'],
            'prix'       => (float)$p['prix'],
            'quantite'   => (int)$qte,
            'sous_total' => $sousTotal,
        ];
    }
}

include __DIR__ . '/includes/header.php';
?>

<h2>Mon panier</h2>

<?php if (count($lignes) === 0): ?>
    <p>Votre panier est vide.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Produit</th>
                <th>Prix unitaire</th>
                <th>Quantité</th>
                <th>Sous-total</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($lignes as $l): ?>
            <tr>
                <td><?= e($l['nom']) ?></td>
                <td><?= formaterPrix($l['prix']) ?></td>
                <td>
                    <form method="post" action="modifier_panier.php" style="display:inline">
                        <input type="hidden" name="id" value="<?= (int)$l['id'] ?>">
                        <input type="number" name="qte" value="<?= (int)$l['quantite'] ?>" min="1" style="width:60px">
                        <button type="submit">Modifier</button>
                    </form>
                </td>
                <td><?= formaterPrix($l['sous_total']) ?></td>
                <td>
                    <a href="modifier_panier.php?id=<?= (int)$l['id'] ?>&supprimer=1">Retirer</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <p class="total"><strong>Total général : <?= formaterPrix($total) ?></strong></p>

    <a class="btn" href="commander.php">Valider la commande</a>
    <a class="btn danger" href="vider_panier.php">Vider le panier</a>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>