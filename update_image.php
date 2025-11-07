<?php
include 'config/database.php';

$database = new Database();
$db = $database->getConnection();

echo "🔄 Mise à jour des images pour SERECH SHOP...<br>";

// Mettre à jour les images des produits existants AVEC TES FICHIERS
$product_updates = [
    // Nike Air Max 270
    [
        'id' => 1,
        'images' => [
            ['nike-air-max-270-noir-1.jpg', 'Nike Air Max 270 - Vue avant', 1]
        ]
    ],
    // Adidas Ultraboost 21
    [
        'id' => 2,
        'images' => [
            ['adidas-ultraboost-21-1.jpg', 'Adidas Ultraboost 21 - Vue avant', 1]
        ]
    ],
    // Puma RS-X Toys
    [
        'id' => 3,
        'images' => [
            ['puma-rs-x-toys-1.jpg', 'Puma RS-X Toys - Vue avant', 1]
        ]
    ],
    // New Balance 574
    [
        'id' => 4,
        'images' => [
            ['new-balance-574-1.jpg', 'New Balance 574 - Vue avant', 1]
        ]
    ],
    // Sandales Birkenstock
    [
        'id' => 5,
        'images' => [
            ['birkenstock-arizona-1.jpg', 'Birkenstock Arizona - Vue dessus', 1]
        ]
    ],
    // Timberland
    [
        'id' => 6,
        'images' => [
            ['timberland-cuir-1.jpg', 'Timberland Cuir - Vue avant', 1]
        ]
    ]
];

// Supprimer les anciennes images
$stmt = $db->prepare("DELETE FROM product_images");
$stmt->execute();
echo "✅ Anciennes images supprimées<br>";

// Insérer les nouvelles images
$stmt = $db->prepare("INSERT INTO product_images (product_id, image_url, alt_text, is_primary, display_order) VALUES (?, ?, ?, ?, ?)");

$total_images = 0;
foreach ($product_updates as $product) {
    foreach ($product['images'] as $index => $image) {
        $is_primary = 1; // Toutes tes images sont principales
        $stmt->execute([
            $product['id'],
            $image[0],
            $image[1],
            $is_primary,
            $image[2]
        ]);
        $total_images++;
    }
}

echo "✅ $total_images nouvelles images insérées<br>";

// Mettre à jour les images de catégories AVEC TES FICHIERS
$category_images = [
    ['chaussures.jpg', 1],
    ['vetements.jpg', 2],
    ['accessoires.jpg', 3],
    ['baskets.jpg', 4],
    ['sandales.jpg', 5],
    ['chaussures-ville.jpg', 6],
    ['sport.jpg', 7],
    ['tshirts.jpg', 8],
    ['chemises.jpg', 9],
    ['pantalons.jpg', 10],
    ['shorts.jpg', 11],
    ['sacs.jpg', 12],
    ['chapeaux.jpg', 13],
    ['ceintures.jpg', 14],
    ['chaussettes.jpg', 15]
];

$stmt = $db->prepare("UPDATE categories SET image = ? WHERE id = ?");
foreach ($category_images as $category) {
    $stmt->execute([$category[0], $category[1]]);
}

echo "✅ Images des catégories mises à jour<br>";

// Mettre à jour les logos des marques AVEC TES FICHIERS
$brand_logos = [
    ['nike-logo.png', 1],
    ['adidas-logo.jpg', 2],
    ['puma-logo.png', 3],
    ['newbalance-logo.jpg', 4],
    ['converse-logo.png', 5],
    ['lacoste-logo.jpg', 8]  // Note: vans n'existe pas dans tes fichiers
];

$stmt = $db->prepare("UPDATE brands SET logo = ? WHERE id = ?");
foreach ($brand_logos as $brand) {
    $stmt->execute([$brand[0], $brand[1]]);
}

echo "✅ Logos des marques mis à jour<br>";

echo "🎉 Mise à jour des images terminée!<br>";
echo "<a href='index.php'>Voir le site</a>";
?>
