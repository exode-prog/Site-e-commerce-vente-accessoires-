<?php
include 'config/constants.php';
include 'config/database.php';
include 'modules/products/product-manager.php';

// Récupérer le slug de la catégorie depuis l'URL
$category_slug = isset($_GET['slug']) ? $_GET['slug'] : '';

if (!$category_slug) {
    header('Location: index.php');
    exit;
}

// Initialiser la base de données
$database = new Database();
$db = $database->getConnection();
$productManager = new ProductManager($db);

// Récupérer les informations de la catégorie
$query = "SELECT * FROM categories WHERE slug = :slug AND is_active = 1";
$stmt = $db->prepare($query);
$stmt->bindParam(':slug', $category_slug);
$stmt->execute();
$category = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$category) {
    header('Location: index.php');
    exit;
}

// Récupérer les produits de cette catégorie
$category_products = $productManager->getProductsByCategory($category['id']);
?>

<?php include 'templates/header.php'; ?>

<main class="category-page">
    <div class="container">
        <!-- Breadcrumb -->
        <nav class="breadcrumb">
            <a href="index.php">Accueil</a>
            <span>></span>
            <?php if($category['parent_id']): 
                // Récupérer la catégorie parente
                $parent_query = "SELECT * FROM categories WHERE id = :parent_id";
                $parent_stmt = $db->prepare($parent_query);
                $parent_stmt->bindParam(':parent_id', $category['parent_id']);
                $parent_stmt->execute();
                $parent_category = $parent_stmt->fetch(PDO::FETCH_ASSOC);
            ?>
                <a href="categorie.php?slug=<?php echo $parent_category['slug']; ?>">
                    <?php echo $parent_category['name']; ?>
                </a>
                <span>></span>
            <?php endif; ?>
            <span><?php echo $category['name']; ?></span>
        </nav>

        <!-- En-tête de la catégorie -->
        <div class="category-header">
            <div class="category-hero">
                <img src="assets/images/categories/<?php echo $category['image']; ?>" 
                     alt="<?php echo $category['name']; ?>" 
                     class="category-hero-image">
                <div class="category-hero-content">
                    <h1 class="category-title"><?php echo $category['name']; ?></h1>
                    <p class="category-description">
                        Découvrez notre sélection de <?php echo strtolower($category['name']); ?> 
                        soigneusement choisis pour vous.
                    </p>
                </div>
            </div>
        </div>

        <!-- Produits de la catégorie -->
        <section class="category-products">
            <div class="products-header">
                <h2>Nos <?php echo $category['name']; ?></h2>
                <span class="products-count">(<?php echo count($category_products); ?> produits)</span>
            </div>

            <?php if(empty($category_products)): ?>
                <div class="no-products">
                    <i class="fas fa-box-open"></i>
                    <h3>Aucun produit disponible</h3>
                    <p>Revenez bientôt pour découvrir nos nouvelles arrivées.</p>
                </div>
            <?php else: ?>
                <div class="products-grid">
                    <?php foreach($category_products as $product): ?>
                        <?php include 'templates/product-card.php'; ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </div>
</main>

<?php include 'templates/footer.php'; ?>
