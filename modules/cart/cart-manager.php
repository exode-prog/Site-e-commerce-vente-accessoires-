<?php
class CartManager {
    private $db;
    
    public function __construct($database) {
        $this->db = $database;
        $this->initCart();
    }
    
    private function initCart() {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [
                'items' => [],
                'summary' => [
                    'subtotal' => 0,
                    'shipping' => 0,
                    'discount' => 0,
                    'total' => 0
                ]
            ];
        }
    }
    
    public function addToCart($product_id, $variant_id, $quantity = 1) {
        // Vérifier stock et prix
        $product = $this->getProductDetails($product_id, $variant_id);
        
        if (!$product || $product['stock'] < $quantity) {
            return ['success' => false, 'error' => 'Stock insuffisant'];
        }
        
        $cart_item = [
            'product_id' => $product_id,
            'variant_id' => $variant_id,
            'quantity' => $quantity,
            'price' => $product['price'],
            'name' => $product['name'],
            'image' => $product['image'],
            'size' => $product['size'],
            'color' => $product['color']
        ];
        
        // Ajouter ou mettre à jour le panier
        $item_key = $this->getItemKey($product_id, $variant_id);
        $_SESSION['cart']['items'][$item_key] = $cart_item;
        
        $this->updateCartSummary();
        
        return ['success' => true, 'cart_count' => $this->getCartCount()];
    }
    
    public function getCartCount() {
        return array_sum(array_column($_SESSION['cart']['items'], 'quantity'));
    }
    
    public function updateCartSummary() {
        $subtotal = 0;
        
        foreach ($_SESSION['cart']['items'] as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        
        $_SESSION['cart']['summary'] = [
            'subtotal' => $subtotal,
            'shipping' => $this->calculateShipping($subtotal),
            'discount' => $this->calculateDiscount($subtotal),
            'total' => $subtotal + $_SESSION['cart']['summary']['shipping'] - $_SESSION['cart']['summary']['discount']
        ];
    }
}
?>
