<?php
session_start();
require_once __DIR__ . '/includes/fonctions.php';

$erreur = '';
$emailSouvenu = $_COOKIE['email_souvenu'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $mdp   = $_POST['mot_de_passe'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = :email");
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch();

    // password_verify compare le mot de passe saisi au hash stocké
    if ($user && password_verify($mdp, $user['mot_de_passe'])) {
        
        session_regenerate_id(true);

        
        $_SESSION['utilisateur'] = [
            'id'   => (int)$user['id'],
            'nom'  => $user['nom'],
            'email'=> $user['email'],
            'role' => $user['role'],
        ];

        // Option "se souvenir de l'email"
        if (!empty($_POST['souvenir'])) {
            setcookie('email_souvenu', $email, [
                'expires'  => time() + 30 * 24 * 3600,
                'path'     => '/',
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        } else {
            // Supprimer le cookie
            setcookie('email_souvenu', '', time() - 3600, '/');
        }

        rediriger('index.php');
    } else {
        $erreur = "Identifiants incorrects.";
    }
}

include __DIR__ . '/includes/header.php';
?>

<h2>Connexion</h2>

<?php if ($erreur): ?>
    <p class="erreur"><?= e($erreur) ?></p>
<?php endif; ?>

<form method="post">
    <label>E-mail : <input type="email" name="email" value="<?= e($emailSouvenu) ?>" required></label>
    <label>Mot de passe : <input type="password" name="mot_de_passe" required></label>
    <label>
        <input type="checkbox" name="souvenir" value="1"
            <?= $emailSouvenu ? 'checked' : '' ?>>
        Se souvenir de mon e-mail
    </label>
    <button type="submit">Se connecter</button>
</form>

<?php include __DIR__ . '/includes/footer.php'; ?>