<?php
include 'config/database.php';

$database = new Database();
$db = $database->getConnection();

echo "🔄 Mise à jour des prix en FCFA pour SERECH SHOP...<br>";

// Mettre tous les produits à 5000 FCFA
$stmt = $db->prepare("UPDATE products SET price = 5000, compare_price = 6500");
$stmt->execute();

$rowCount = $stmt->rowCount();
echo "✅ $rowCount produits mis à 5000 FCFA<br>";

// Mettre à jour les promotions pour FCFA
$stmt = $db->prepare("UPDATE promotions SET 
    discount_value = CASE 
        WHEN discount_type = 'fixed' THEN 1000 
        ELSE discount_value 
    END,
    min_amount = 30000");
$stmt->execute();

echo "✅ Promotions adaptées pour FCFA<br>";

echo "🎉 Prix mis à jour! Tous les produits à 5000 FCFA<br>";
echo "<a href='index.php'>Voir le site</a>";
?>
