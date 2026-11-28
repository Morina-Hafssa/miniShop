<?php
//  Redirige vers index.php avec le mot-clé
$q = $_GET['q'] ?? '';
header('Location: index.php?q=' . urlencode($q));
exit;