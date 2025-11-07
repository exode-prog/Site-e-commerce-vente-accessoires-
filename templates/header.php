<?php
session_start();
include '../config/constants.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Boutique de Mode</title>
    <!--link rel="stylesheet" href="assets/css/main.css"-->
    <link rel="stylesheet" href="assets/css/main.css">
<link rel="stylesheet" href="assets/css/product.css">
<link rel="stylesheet" href="assets/css/cart.css">
<link rel="stylesheet" href="assets/css/animations.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Header Top Bar -->
    <div class="header-top">
        <div class="container">
            <div class="header-top-content">
                <span>Livraison gratuite dès 30000FCFA d'achat</span>
                <div class="header-top-links">
                    <a href="#">Guide des tailles</a>
                    <a href="#">Contact</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Header -->
    <header class="main-header">
        <div class="container">
            <div class="header-content">
                <!-- Logo -->
                <div class="logo">
                    <a href="index.php">
                          <h2>SERECH <span>SHOP</span></h2>
                    </a>
                </div>

                <!-- Navigation Desktop -->
                <nav class="main-nav">
                    <ul class="nav-list">
                        <li class="nav-item mega-menu">
                            <a href="#" class="nav-link">Nouveautés <i class="fas fa-chevron-down"></i></a>
                            <div class="mega-menu-content">
                                <div class="mega-menu-section">
                                    <h4>Chaussures</h4>
                                    <a href="#">Nouveaux modèles</a>
                                    <a href="#">Collections saison</a>
                                    <a href="#">Éditions limitées</a>
                                </div>
                                <div class="mega-menu-section">
                                    <h4>Vêtements</h4>
                                    <a href="#">Nouveaux arrivages</a>
                                    <a href="#">Tendances</a>
                                    <a href="#">Collaborations</a>
                                </div>
                            </div>
                        </li>
                        <li class="nav-item">
                            <a href="categorie.php?type=chaussures" class="nav-link">Chaussures</a>
                        </li>
                        <li class="nav-item">
                            <a href="categorie.php?type=vetements" class="nav-link">Vêtements</a>
                        </li>
                        <li class="nav-item">
                            <a href="categorie.php?type=accessoires" class="nav-link">Accessoires</a>
                        </li>
                        <li class="nav-item">
                            <a href="promotions.php" class="nav-link promo-link">Promotions</a>
                        </li>
                    </ul>
                </nav>

                <!-- Header Actions -->
                <div class="header-actions">
                    <!-- Search -->
                    <div class="search-box">
                        <button class="search-btn"><i class="fas fa-search"></i></button>
                        <div class="search-input-container">
                            <input type="text" class="search-input" placeholder="Rechercher un produit...">
                            <div class="search-results"></div>
                        </div>
                    </div>

                    <!-- User Account -->
                    <div class="account-dropdown">
                        <button class="account-btn"><i class="far fa-user"></i></button>
                        <div class="dropdown-content">
                            <?php if(isset($_SESSION['user_id'])): ?>
                                <a href="compte.php">Mon compte</a>
                                <a href="commandes.php">Mes commandes</a>
                                <a href="logout.php">Déconnexion</a>
                            <?php else: ?>
                                <a href="login.php">Connexion</a>
                                <a href="register.php">Créer un compte</a>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Cart -->
                    <div class="cart-dropdown">
                        <button class="cart-btn">
                            <i class="fas fa-shopping-bag"></i>
                            <span class="cart-count"><?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']['items']) : 0; ?></span>
                        </button>
                        <div class="cart-sidebar">
                            <div class="cart-header">
                                <h3>Mon Panier</h3>
                                <button class="close-cart">&times;</button>
                            </div>
                            <div class="cart-items">
                                <!-- Items du panier dynamiques -->
                            </div>
                            <div class="cart-footer">
                                <div class="cart-total">
                                    <span>Total: </span>
                                    <span class="total-price">0.00€</span>
                                </div>
                                <a href="panier.php" class="btn btn-primary">Voir le panier</a>
                            </div>
                        </div>
                    </div>

                    <!-- Mobile Menu Toggle -->
                    <button class="mobile-menu-toggle">
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Mobile Navigation -->
    <nav class="mobile-nav">
        <ul class="mobile-nav-list">
            <li><a href="index.php">Accueil</a></li>
            <li><a href="categorie.php?type=chaussures">Chaussures</a></li>
            <li><a href="categorie.php?type=vetements">Vêtements</a></li>
            <li><a href="categorie.php?type=accessoires">Accessoires</a></li>
            <li><a href="promotions.php">Promotions</a></li>
        </ul>
    </nav>
