<?php
include 'config/constants.php';
include 'config/database.php';
include 'modules/products/product-manager.php';

// Initialiser la base de données
$database = new Database();
$db = $database->getConnection();
$productManager = new ProductManager($db);

// Récupérer les produits
$featured_products = $productManager->getFeaturedProducts(8);
$new_arrivals = $productManager->getNewArrivals(10);
?>

<?php include 'templates/header.php'; ?>

<main>
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-slider">
            <div class="hero-slide active">
                <div class="container">
                    <div class="hero-content">
                        <h1 class="hero-title">Bienvenue chez SERECH SHOP</h1>
                        <p class="hero-subtitle">Découvrez notre collection exclusive de chaussures et vêtements tendance</p>
                        <a href="categorie.php?type=nouveautes" class="btn btn-hero">Découvrir</a>
                    </div>
                    <div class="hero-image">
                        <img src="assets/images/hero/hero-1.jpg" alt="Collection Printemps" />
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Grid -->
    <section class="categories-section">
        <div class="container">
            <h2 class="section-title">Nos Catégories</h2>
            <div class="categories-grid">
                <a href="categorie.php?type=chaussures" class="category-card">
                    <div class="category-image">
                        <img src="assets/images/categories/chaussures.jpg" alt="Chaussures" />
                    </div>
                    <h3>Chaussures</h3>
                </a>
                <a href="categorie.php?type=vetements" class="category-card">
                    <div class="category-image">
                        <img src="assets/images/categories/vetements.jpg" alt="Vêtements" />
                    </div>
                    <h3>Vêtements</h3>
                </a>
                <a href="categorie.php?type=accessoires" class="category-card">
                    <div class="category-image">
                        <img src="assets/images/categories/accessoires.jpg" alt="Accessoires" />
                    </div>
                    <h3>Accessoires</h3>
                </a>
            </div>
        </div>
    </section>

        <!-- Tendance du Moment -->
    <section class="trending-section">
        <div class="container">
            <h2 class="trending-title">Tendances du Moment</h2>
            
            <!-- Grille des modales -->
            <div class="modals-grid">
                <?php
                // Récupérer les sous-catégories (catégories avec parent_id non null)
                $query = "SELECT * FROM categories WHERE parent_id IS NOT NULL AND is_active = 1 ORDER BY display_order ASC";
                $stmt = $db->prepare($query);
                $stmt->execute();
                $subcategories = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                foreach($subcategories as $subcategory):
                ?>
                    <a href="categorie.php?slug=<?php echo $subcategory['slug']; ?>" class="modal-card">
                        <div class="modal-image">
                            <img src="assets/images/categories/<?php echo $subcategory['image']; ?>" alt="<?php echo $subcategory['name']; ?>" />
                        </div>
                        <div class="modal-label">
                            <span><?php echo $subcategory['name']; ?></span>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>


    <!-- Nouveaux Arrivages avec Slider Amélioré -->
    <section class="new-arrivals-section">
        <div class="container">
            <h2 class="section-title">Nouveaux Arrivages</h2>
            
            <div class="slider-container">
                <div class="slider-wrapper">
                    <button class="slider-nav-btn prev-btn">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    
                    <div class="slider">
                        <div class="slider-track">
                            <?php foreach($new_arrivals as $product): ?>
                                <div class="slider-item">
                                    <div class="product-card">
                                        <div class="product-image">
                                            <img src="assets/images/products/<?php echo $product['image'] ?? 'placeholder.jpg'; ?>" 
                                                 alt="<?php echo $product['name']; ?>">
                                            <?php if($product['new_arrival']): ?>
                                                <span class="badge badge-new">Nouveau</span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="product-info">
                                            <h3><?php echo $product['name']; ?></h3>
                                            <p class="product-brand"><?php echo $product['brand_name'] ?? ''; ?></p>
                                            <div class="product-price">
                                                <span class="price"><?php echo number_format($product['price'], 0, ',', ' '); ?> FCFA</span>
                                            </div>
                                            <a href="product.php?id=<?php echo $product['id']; ?>" class="btn-view-product">
                                                Voir le produit
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                            
                            <!-- Dupliquer les éléments pour boucle infinie -->
                            <?php foreach($new_arrivals as $product): ?>
                                <div class="slider-item">
                                    <div class="product-card">
                                        <div class="product-image">
                                            <img src="assets/images/products/<?php echo $product['image'] ?? 'placeholder.jpg'; ?>" 
                                                 alt="<?php echo $product['name']; ?>">
                                            <?php if($product['new_arrival']): ?>
                                                <span class="badge badge-new">Nouveau</span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="product-info">
                                            <h3><?php echo $product['name']; ?></h3>
                                            <p class="product-brand"><?php echo $product['brand_name'] ?? ''; ?></p>
                                            <div class="product-price">
                                                <span class="price"><?php echo number_format($product['price'], 0, ',', ' '); ?> FCFA</span>
                                            </div>
                                            <a href="product.php?id=<?php echo $product['id']; ?>" class="btn-view-product">
                                                Voir le produit
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <button class="slider-nav-btn next-btn">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Produits Populaires -->
    <section class="featured-section">
        <div class="container">
            <h2 class="section-title">Produits Populaires</h2>
            <div class="products-grid">
                <?php foreach($featured_products as $product): ?>
                    <?php include 'templates/product-card.php'; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Bannière Promo -->
    <section class="promo-banner">
        <div class="container">
            <div class="promo-content">
                <h2>Soldes</h2>
                <p>Jusqu'à -50% sur toute la collection</p>
                <a href="promotions.php" class="btn btn-promo">Profiter des soldes</a>
            </div>
        </div>
    </section>
</main>

<?php include 'templates/footer.php'; ?>
