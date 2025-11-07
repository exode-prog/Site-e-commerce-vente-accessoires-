<?php
// Insertion des catégories
$categories = [
    // Catégories principales
    ['Chaussures', 'chaussures', NULL, 'chaussures.jpg', 1],
    ['Vêtements', 'vetements', NULL, 'vetements.jpg', 2],
    ['Accessoires', 'accessoires', NULL, 'accessoires.jpg', 3],
    
    // Sous-catégories Chaussures
    ['Baskets', 'baskets', 1, 'baskets.jpg', 1],
    ['Sandales', 'sandales', 1, 'sandales.jpg', 2],
    ['Chaussures de ville', 'chaussures-ville', 1, 'ville.jpg', 3],
    ['Sport', 'chaussures-sport', 1, 'sport.jpg', 4],
    
    // Sous-catégories Vêtements
    ['T-shirts', 't-shirts', 2, 'tshirts.jpg', 1],
    ['Chemises', 'chemises', 2, 'chemises.jpg', 2],
    ['Pantalons', 'pantalons', 2, 'pantalons.jpg', 3],
    ['Shorts', 'shorts', 2, 'shorts.jpg', 4],
    
    // Sous-catégories Accessoires
    ['Sacs', 'sacs', 3, 'sacs.jpg', 1],
    ['Chapeaux', 'chapeaux', 3, 'chapeaux.jpg', 2],
    ['Ceintures', 'ceintures', 3, 'ceintures.jpg', 3],
    ['Chaussettes', 'chaussettes', 3, 'chaussettes.jpg', 4]
];

$stmt = $db->prepare("INSERT IGNORE INTO categories (name, slug, parent_id, image, display_order) VALUES (?, ?, ?, ?, ?)");

foreach ($categories as $category) {
    $stmt->execute($category);
}

// Insertion des marques
$brands = [
    ['Nike', 'nike', 'nike-logo.png'],
    ['Adidas', 'adidas', 'adidas-logo.png'],
    ['Puma', 'puma', 'puma-logo.png'],
    ['New Balance', 'new-balance', 'newbalance-logo.png'],
    ['Converse', 'converse', 'converse-logo.png'],
    ['Vans', 'vans', 'vans-logo.png'],
    ['Timberland', 'timberland', 'timberland-logo.png'],
    ['Lacoste', 'lacoste', 'lacoste-logo.png']
];

$stmt = $db->prepare("INSERT IGNORE INTO brands (name, slug, logo) VALUES (?, ?, ?)");

foreach ($brands as $brand) {
    $stmt->execute($brand);
}

// Insertion des produits CHAUSSURES
$products = [
    // Baskets
    [
        'Nike Air Max 270', 'nike-air-max-270', 'Baskets Nike Air Max 270 avec amorti exceptionnel',
        'Baskets confortables pour quotidien', 129.99, 149.99, 'NIKE-AM270-001', 4, 1, 
        'active', 1, 1, 0, 0.5
    ],
    [
        'Adidas Ultraboost 21', 'adidas-ultraboost-21', 'Baskets de running Adidas Ultraboost 21',
        'Technologie Boost pour plus de confort', 179.99, 199.99, 'ADID-UB21-001', 4, 2,
        'active', 1, 1, 0, 0.6
    ],
    [
        'Puma RS-X Toys', 'puma-rs-x-toys', 'Baskets lifestyle Puma RS-X Toys colorées',
        'Style rétro et coloré', 89.99, NULL, 'PUMA-RSX-001', 4, 3,
        'active', 0, 1, 0, 0.5
    ],
    [
        'New Balance 574', 'new-balance-574', 'Baskets iconiques New Balance 574',
        'Classique intemporel', 84.99, NULL, 'NB-574-001', 4, 4,
        'active', 0, 0, 1, 0.5
    ],
    
    // Sandales
    [
        'Sandales Birkenstock Arizona', 'birkenstock-arizona', 'Sandales confort Birkenstock',
        'Semelle anatomique en liège', 79.99, NULL, 'BIRK-ARIZ-001', 5, NULL,
        'active', 0, 1, 0, 0.4
    ],
    
    // Chaussures de ville
    [
        'Chaussures cuir Timberland', 'timberland-cuir-noir', 'Chaussures en cuir véritable',
        'Élégantes et durables', 149.99, 179.99, 'TIMB-CUIR-001', 6, 7,
        'active', 1, 0, 0, 0.7
    ]
];

$stmt = $db->prepare("INSERT IGNORE INTO products (name, slug, description, short_description, price, compare_price, sku, category_id, brand_id, status, featured, new_arrival, best_seller, weight) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

foreach ($products as $product) {
    $stmt->execute($product);
}

// Insertion des variantes
$variants = [
    // Nike Air Max 270 - Tailles
    [1, '39', 'Noir', '#000000', 15, 0, 'NIKE-AM270-001-39-BLK', '1234567890123'],
    [1, '40', 'Noir', '#000000', 12, 0, 'NIKE-AM270-001-40-BLK', '1234567890124'],
    [1, '41', 'Noir', '#000000', 8, 0, 'NIKE-AM270-001-41-BLK', '1234567890125'],
    [1, '42', 'Noir', '#000000', 10, 0, 'NIKE-AM270-001-42-BLK', '1234567890126'],
    [1, '43', 'Noir', '#000000', 5, 0, 'NIKE-AM270-001-43-BLK', '1234567890127'],
    
    // Nike Air Max 270 - Blanc
    [1, '39', 'Blanc', '#FFFFFF', 20, 0, 'NIKE-AM270-001-39-WHT', '1234567890128'],
    [1, '40', 'Blanc', '#FFFFFF', 18, 0, 'NIKE-AM270-001-40-WHT', '1234567890129'],
    
    // Adidas Ultraboost
    [2, '40', 'Noir', '#000000', 10, 0, 'ADID-UB21-001-40-BLK', '2234567890123'],
    [2, '41', 'Noir', '#000000', 8, 0, 'ADID-UB21-001-41-BLK', '2234567890124'],
    [2, '42', 'Noir', '#000000', 6, 0, 'ADID-UB21-001-42-BLK', '2234567890125'],
    
    // Puma RS-X - Multiples couleurs
    [3, '39', 'Multicolor', '#FF6B6B', 15, 0, 'PUMA-RSX-001-39-MULTI', '3234567890123'],
    [3, '40', 'Multicolor', '#FF6B6B', 12, 0, 'PUMA-RSX-001-40-MULTI', '3234567890124'],
    [3, '41', 'Bleu', '#4A90E2', 10, 0, 'PUMA-RSX-001-41-BLUE', '3234567890125']
];

$stmt = $db->prepare("INSERT IGNORE INTO product_variants (product_id, size, color, color_hex, stock_quantity, price_adjustment, sku, barcode) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

foreach ($variants as $variant) {
    $stmt->execute($variant);
}

// Insertion des images produits
$images = [
    [1, NULL, 'nike-air-max-270-noir-1.jpg', 1, 1, 'Nike Air Max 270 Noir'],
    [1, NULL, 'nike-air-max-270-noir-2.jpg', 0, 2, 'Nike Air Max 270 Noir côté'],
    [1, NULL, 'nike-air-max-270-noir-3.jpg', 0, 3, 'Nike Air Max 270 Noir semelle'],
    [1, 1, 'nike-air-max-270-blanc-1.jpg', 1, 1, 'Nike Air Max 270 Blanc'],
    
    [2, NULL, 'adidas-ultraboost-21-1.jpg', 1, 1, 'Adidas Ultraboost 21'],
    [2, NULL, 'adidas-ultraboost-21-2.jpg', 0, 2, 'Adidas Ultraboost 21 côté'],
    
    [3, NULL, 'puma-rs-x-toys-1.jpg', 1, 1, 'Puma RS-X Toys multicolor'],
    [3, NULL, 'puma-rs-x-toys-2.jpg', 0, 2, 'Puma RS-X Toys détail']
];

$stmt = $db->prepare("INSERT IGNORE INTO product_images (product_id, variant_id, image_url, is_primary, display_order, alt_text) VALUES (?, ?, ?, ?, ?, ?)");

foreach ($images as $image) {
    $stmt->execute($image);
}

// Insertion des promotions
$promotions = [
    ['Soldes Été', 'percentage', 30, 0, '2024-06-01 00:00:00', '2024-06-30 23:59:59', 1, 'ETE2024', 1000, 0],
    ['Livraison Offerte', 'fixed', 5.90, 50, NULL, NULL, 1, 'LIVRAISON50', NULL, 0],
    ['Première Commande', 'percentage', 15, 0, NULL, NULL, 1, 'BIENVENUE15', 500, 0]
];

$stmt = $db->prepare("INSERT IGNORE INTO promotions (name, discount_type, discount_value, min_amount, start_date, end_date, is_active, code, usage_limit, used_count) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

foreach ($promotions as $promo) {
    $stmt->execute($promo);
}

// Insertion des avis clients
$reviews = [
    [1, 'Marie D.', 'marie@email.com', 5, 'Très confortable!', 'Je les porte tous les jours, excellent amorti.', 1],
    [1, 'Pierre L.', 'pierre@email.com', 4, 'Belles baskets', 'Très jolies mais un peu serrées, prendre une taille au-dessus.', 1],
    [2, 'Sophie M.', 'sophie@email.com', 5, 'Parfait pour le running', 'Incroyablement légères et confortables.', 1]
];

$stmt = $db->prepare("INSERT IGNORE INTO reviews (product_id, user_name, user_email, rating, title, comment, is_approved) VALUES (?, ?, ?, ?, ?, ?, ?)");

foreach ($reviews as $review) {
    $stmt->execute($review);
}

echo "✅ Données d'exemple insérées avec succès!<br>";
echo "🎯 Base de données prête à l'utilisation!";
?>
