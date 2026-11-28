<?php
//  Bascule clair / sombre via un cookie de 30 jours aussi
$theme = $_GET['t'] ?? 'clair';
if (!in_array($theme, ['clair', 'sombre'], true)) {
    $theme = 'clair';
}

setcookie('theme', $theme, [
    'expires'  => time() + 30 * 24 * 3600,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax',
]);

header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? 'index.php'));
exit;