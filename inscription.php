<?php
session_start();
require_once __DIR__ . '/includes/fonctions.php';

$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom   = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mdp   = $_POST['mot_de_passe'] ?? '';

    // Validation
    if ($nom === '')   $erreurs[] = "Le nom est obligatoire.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erreurs[] = "E-mail invalide.";
    if (strlen($mdp) < 6) $erreurs[] = "Mot de passe trop court (min. 6 caractères).";

    // Vérifier que l'e-mail n'existe pas
    if (empty($erreurs)) {
        $stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = :email");
        $stmt->execute([':email' => $email]);
        if ($stmt->fetch()) {
            $erreurs[] = "Cet e-mail est déjà utilisé.";
        }
    }

    // Insertion
    if (empty($erreurs)) {
        $hash = password_hash($mdp, PASSWORD_DEFAULT); // hachage sécurisé
        $stmt = $pdo->prepare(
            "INSERT INTO utilisateurs (nom, email, mot_de_passe) VALUES (:nom, :email, :hash)"
        );
        $stmt->execute([':nom' => $nom, ':email' => $email, ':hash' => $hash]);
        rediriger('connexion.php');
    }
}

include __DIR__ . '/includes/header.php';
?>

<h2>Inscription</h2>

<?php foreach ($erreurs as $e): ?>
    <p class="erreur"><?= e($e) ?></p>
<?php endforeach; ?>

<form method="post">
    <label>Nom : <input type="text" name="nom" required></label>
    <label>E-mail : <input type="email" name="email" required></label>
    <label>Mot de passe : <input type="password" name="mot_de_passe" required></label>
    <button type="submit">S'inscrire</button>
</form>

<?php include __DIR__ . '/includes/footer.php'; ?>