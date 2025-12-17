<?php
// header.php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amazon - Faites vos achats chez nous!</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="text-center my-3">
<img src="logo.jpg" style="height: 80px; width: auto; max-width: 100%;">
</div>
        <div class="container">
            <a href="index.php" class="logo">Amazon</a>
            <nav>
                <ul>
                    <li><a href="index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">Accueil</a></li>
                    <li><a href="catalogue.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'catalogue.php' ? 'active' : ''; ?>">Catalogue</a></li>
                    <li><a href="panier.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'panier.php' ? 'active' : ''; ?>">Panier</a></li>
                    <li><a href="commandes.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'commandes.php' ? 'active' : ''; ?>">Commandes</a></li>
                    <li>
                        <?php if (estConnecte()): ?>
                            <a href="deconnexion.php">Déconnexion</a>
                        <?php else: ?>
                            <a href="connexion.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'connexion.php' ? 'active' : ''; ?>">Connexion</a>
                        <?php endif; ?>
                    </li>
                </ul>
            </nav>
        </div>
    </header>
    
    <div class="banner">
        <div class="container">
            <p>Faites-vous plaisir, votre panier vous attend 🛒!
</p>
        </div>
    </div>
    
    <main class="container">
        
        