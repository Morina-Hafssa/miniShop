# MiniShop — Application e-commerce en PHP 8

**Auteur** : LOUKILI MOURINO Hafsa  
**Module** : miniProjet — Langage PHP 8  
**Filière** : Licence en Ingénierie de Développement d'Applications Informatiques (IDAI)  
**Établissement** : Faculté des Sciences et Techniques de Tanger  
**Année universitaire** : 2026 – 2027  

---

## 1. Présentation du projet

MiniShop est une application web de type **e-commerce** développée dans le cadre du module de développement des applications WEB. Elle permet à un utilisateur de consulter un catalogue de produits, de gérer un panier et de passer commande. Un espace d'administration est réservé à la gestion des produits.

Le projet illustre la mise en œuvre des concepts fondamentaux du langage PHP 8 : programmation procédurale et orientée objet, manipulation des tableaux, traitement des chaînes de caractères, gestion des sessions et des cookies, accès aux bases de données relationnelles via PDO, ainsi que les bonnes pratiques de sécurité applicative.

---

## 2. Objectifs pédagogiques

Ce projet a pour objectif de mettre en pratique les compétences suivantes :

- Concevoir une application web dynamique structurée en plusieurs pages ;
- Accéder à une base de données MySQL avec **PDO** et utiliser des **requêtes préparées** ;
- Manipuler les **tableaux** (simples, associatifs, multidimensionnels) ;
- Traiter les **chaînes de caractères** (formatage, slugification, troncature) ;
- Gérer des **sessions** et des **cookies** de manière sécurisée ;
- Appliquer les règles élémentaires de **sécurité** (hachage des mots de passe, prévention XSS et injections SQL).

---

## 3. Architecture du projet
minishop/
├── config/
│ └── db.php # Connexion centralisée PDO
├── includes/
│ ├── fonctions.php # Fonctions utilitaires (accès BDD, sécurité)
│ ├── header.php # En-tête commun (navigation, thème)
│ └── footer.php # Pied de page commun
├── css/
│ └── style.css # Feuille de style (thèmes clair / sombre)
├── minishop.sql # Script de création de la base et données de test
├── index.php # Catalogue et recherche
├── produit.php # Fiche produit et historique de consultation
├── inscription.php # Inscription utilisateur
├── connexion.php # Connexion utilisateur
├── deconnexion.php # Destruction de session
├── panier.php # Affichage du panier
├── ajouter_panier.php # Ajout d'un produit au panier
├── modifier_panier.php # Modification ou suppression d'une ligne
├── vider_panier.php # Vidage complet du panier
├── commander.php # Enregistrement de la commande (transaction)
├── admin_produits.php # Liste des produits (espace admin)
├── admin_ajouter.php # Ajout d'un produit (admin)
├── admin_modifier.php # Modification d'un produit (admin)
├── admin_supprimer.php # Suppression d'un produit (admin)
├── theme.php # Basculement du thème (cookie)
└── README.md # Documentation du projet
## 4. Prérequis techniques

| Composant | Version minimale | Rôle |
|-----------|------------------|------|
| PHP | 8.0 | Interpréteur serveur |
| MySQL / MariaDB | 5.7 / 10.4 | Système de gestion de base de données |
| Apache | 2.4 | Serveur HTTP |
| phpMyAdmin | 5.x | Interface de gestion de la base |
| Navigateur | Moderne | Chrome, Firefox, Edge |

**Environnement recommandé** : XAMPP (Windows / Linux / macOS).

---

## 5. Installation

### 5.1 Placement des fichiers

Copier le répertoire `minishop/` dans le dossier racine du serveur :
- XAMPP : `/opt/lampp/htdocs/` (Linux) ou `C:\xampp\htdocs\` (Windows)

### 5.2 Importation de la base de données

1. Démarrer les services **Apache** et **MySQL**.
2. Ouvrir **phpMyAdmin** (`http://localhost/phpmyadmin`).
3. Créer une base nommée `minishop` (encodage `utf8mb4_unicode_ci`).
4. Importer le fichier `minishop.sql` via l'onglet **Importer**.

### 5.3 Configuration de la connexion

Les paramètres de connexion sont centralisés dans `config/db.php` :

```php
$dsn = 'mysql:host=localhost;dbname=minishop;charset=utf8mb4';
$pdo = new PDO($dsn, 'root', '', [...]);
```
### 5.4 Comptes de test

Le fichier `minishop.sql` contient déjà les mots de passe hachés 
pour les deux comptes de test. **Aucune action supplémentaire 
n'est nécessaire pour tester l'application** :

| Rôle | E-mail | Mot de passe |
|------|--------|--------------|
| Administrateur | admin@minishop.ma | admin123 |
| Client | client@minishop.ma | client123 |

> **Note technique** : les mots de passe sont stockés sous forme 
> de hash BCRYPT générés via `password_hash()`. Le sel étant 
> aléatoire, chaque hash est unique — les valeurs présentes dans 
> le SQL ont été générées une fois et sont directement 
> fonctionnelles. Si vous souhaitez modifier un mot de passe, 
> utilisez la commande suivante :
>
> ```bash
> php -r "echo password_hash('nouveau_mot_de_passe', PASSWORD_DEFAULT), PHP_EOL;"
> ```
> 
> puis remplacez la valeur correspondante dans la table 
> `utilisateurs`.