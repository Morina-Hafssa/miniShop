<?php
//transaction PDO
session_start();
require_once __DIR__ . '/includes/fonctions.php';

if (!estConnecte()) {
    rediriger('connexion.php');
}

$panier = $_SESSION['panier'] ?? [];

if (count($panier) === 0) {
    rediriger('panier.php');
}

// Calcul du total
$total = 0;
$produitsPanier = [];
foreach ($panier as $id => $qte) {
    $p = trouverProduit($pdo, (int)$id);
    if ($p) {
        $total += $p['prix'] * $qte;
        $produitsPanier[] = [
            'produit'   => $p,
            'quantite'  => $qte,
        ];
    }
}

try {
    
    $pdo->beginTransaction();

    //  Insérer la commande
    $stmt = $pdo->prepare(
        "INSERT INTO commandes (utilisateur_id, total) VALUES (:uid, :total)"
    );
    $stmt->execute([
        ':uid'   => $_SESSION['utilisateur']['id'],
        ':total' => $total,
    ]);

    // Récupérer l'id de la commande créée
    $commandeId = (int)$pdo->lastInsertId();

    //  Insérer les lignes de commande
    $stmtLigne = $pdo->prepare(
        "INSERT INTO lignes_commande (commande_id, produit_id, quantite, prix_unitaire)
         VALUES (:cid, :pid, :qte, :prix)"
    );

    foreach ($produitsPanier as $l) {
        $stmtLigne->execute([
            ':cid'  => $commandeId,
            ':pid'  => $l['produit']['id'],
            ':qte'  => $l['quantite'],
            ':prix' => $l['produit']['prix'],
        ]);
    }

    // Valider
    $pdo->commit();

    // Vider le panier
    unset($_SESSION['panier']);

    include __DIR__ . '/includes/header.php';
    echo "<h2>Commande validée !</h2>";
    echo "<p>Numéro de commande : $commandeId</p>";
    echo "<p>Total : " . formaterPrix($total) . "</p>";
    echo '<p><a href="index.php">Retour au catalogue</a></p>';
    include __DIR__ . '/includes/footer.php';

} catch (Exception $ex) {
    //  annuler toute la transaction
    $pdo->rollBack();
    die("Erreur lors de la commande : " . $ex->getMessage());
}