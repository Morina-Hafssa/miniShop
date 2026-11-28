<?php
// Fonctions réutilisables (accès BDD, sécurité, formatage)

require_once __DIR__ . '/../config/db.php';


// Sécurise une chaîne pour l'affichage HTML

function e(string $valeur): string
{
    return htmlspecialchars($valeur, ENT_QUOTES, 'UTF-8');
}


// Formate un prix au format "1 250,00 MAD"

function formaterPrix(float $prix): string
{
    return number_format($prix, 2, ',', ' ') . ' MAD';
}

//Génère un slug à partir d'un nom (ex: "Clé USB 64 Go" => "cle-usb-64-go")

function genererSlug(string $texte): string
{
    
    $slug = mb_strtolower($texte, 'UTF-8');
    // Remplacer les accents
    $accents = ['à','á','â','ã','ä','ç','è','é','ê','ë','ì','í','î','ï',
                'ñ','ò','ó','ô','õ','ö','ù','ú','û','ü','ý','ÿ'];
    $sansAccents = ['a','a','a','a','a','c','e','e','e','e','i','i','i','i',
                    'n','o','o','o','o','o','u','u','u','u','y','y'];
    $slug = str_replace($accents, $sansAccents, $slug);
    //Remplacer tout caractère non alphanumérique par un tiret
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    //Supprimer les tirets en trop
    return trim($slug, '-');
}

//Raccourcit une description à 100 caractères + "..."

function raccourcir(string $texte, int $limite = 100): string
{
    if (mb_strlen($texte, 'UTF-8') <= $limite) {
        return $texte;
    }
    return mb_substr($texte, 0, $limite, 'UTF-8') . '...';
}

// Retourne tous les produits

function listerProduits(PDO $pdo): array
{
    $stmt = $pdo->query("SELECT * FROM produits ORDER BY id DESC");
    return $stmt->fetchAll();
}

// Recherche des produits par mot-clé (insensible à la casse)

function rechercherProduits(PDO $pdo, string $motCle): array
{
    $stmt = $pdo->prepare(
        "SELECT * FROM produits 
         WHERE LOWER(nom) LIKE LOWER(:mot1) 
            OR LOWER(description) LIKE LOWER(:mot2)"
    );
    $terme = '%' . $motCle . '%';
    $stmt->execute([
        ':mot1' => $terme,
        ':mot2' => $terme,
    ]);
    return $stmt->fetchAll();
}
// Retourne un produit par son id

function trouverProduit(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare("SELECT * FROM produits WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $p = $stmt->fetch();
    return $p ?: null;
}

//Vérifie si l'utilisateur est connecté

function estConnecte(): bool
{
    return isset($_SESSION['utilisateur']);
}

// Vérifie si l'utilisateur connecté est admin

function estAdmin(): bool
{
    return estConnecte() && $_SESSION['utilisateur']['role'] === 'admin';
}

// Redirige vers une page

function rediriger(string $url): void
{
    header("Location: $url");
    exit;
}