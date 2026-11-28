<?php
//  Suppression d'un produit avec gestion FK
session_start();
require_once __DIR__ . '/includes/fonctions.php';

if (!estAdmin()) die("Accès refusé.");

$id = (int)($_GET['id'] ?? 0);

if ($id > 0) {
    try {
        $stmt = $pdo->prepare("DELETE FROM produits WHERE id = :id");
        $stmt->execute([':id' => $id]);
        
        rediriger('admin_produits.php');
    } catch (PDOException $e) {
        // Si le produit est référencé dans des commandes
        if ($e->getCode() === '23000') {
            include __DIR__ . '/includes/header.php';
            echo '<h2>Impossible de supprimer ce produit</h2>';
            echo '<p class="erreur">Ce produit est associé à une ou plusieurs commandes. '
               . 'Pour préserver l\'historique des commandes, il ne peut pas être supprimé.</p>';
            echo '<p><a href="admin_produits.php">← Retour à la liste</a></p>';
            include __DIR__ . '/includes/footer.php';
            exit;
        }
        // Cas 2 : autre erreur (ne devrait pas arriver)
        die("Erreur : " . $e->getMessage());
    }
}

rediriger('admin_produits.php');