<?php
class ProductManager {
    private $conn;
    private $table_name = "products";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Récupérer les produits featured
    public function getFeaturedProducts($limit = 8) {
        $query = "SELECT p.*, c.name as category_name, b.name as brand_name,
                         pi.image_url as image,
                         (SELECT COUNT(*) FROM reviews r WHERE r.product_id = p.id AND r.is_approved = 1) as review_count,
                         (SELECT AVG(rating) FROM reviews r WHERE r.product_id = p.id AND r.is_approved = 1) as avg_rating
                  FROM " . $this->table_name . " p
                  LEFT JOIN categories c ON p.category_id = c.id
                  LEFT JOIN brands b ON p.brand_id = b.id
                  LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
                  WHERE p.status = 'active' AND p.featured = 1
                  ORDER BY p.created_at DESC
                  LIMIT :limit";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Récupérer les nouveaux arrivages
    public function getNewArrivals($limit = 6) {
        $query = "SELECT p.*, c.name as category_name, b.name as brand_name,
                         pi.image_url as image,
                         (SELECT COUNT(*) FROM reviews r WHERE r.product_id = p.id AND r.is_approved = 1) as review_count,
                         (SELECT AVG(rating) FROM reviews r WHERE r.product_id = p.id AND r.is_approved = 1) as avg_rating
                  FROM " . $this->table_name . " p
                  LEFT JOIN categories c ON p.category_id = c.id
                  LEFT JOIN brands b ON p.brand_id = b.id
                  LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
                  WHERE p.status = 'active' AND p.new_arrival = 1
                  ORDER BY p.created_at DESC
                  LIMIT :limit";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Récupérer les best-sellers
    public function getBestSellers($limit = 6) {
        $query = "SELECT p.*, c.name as category_name, b.name as brand_name,
                         pi.image_url as image,
                         (SELECT COUNT(*) FROM reviews r WHERE r.product_id = p.id AND r.is_approved = 1) as review_count,
                         (SELECT AVG(rating) FROM reviews r WHERE r.product_id = p.id AND r.is_approved = 1) as avg_rating
                  FROM " . $this->table_name . " p
                  LEFT JOIN categories c ON p.category_id = c.id
                  LEFT JOIN brands b ON p.brand_id = b.id
                  LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
                  WHERE p.status = 'active' AND p.best_seller = 1
                  ORDER BY p.views DESC
                  LIMIT :limit";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Récupérer un produit par son ID
    public function getProductById($id) {
        $query = "SELECT p.*, c.name as category_name, b.name as brand_name,
                         (SELECT COUNT(*) FROM reviews r WHERE r.product_id = p.id AND r.is_approved = 1) as review_count,
                         (SELECT AVG(rating) FROM reviews r WHERE r.product_id = p.id AND r.is_approved = 1) as avg_rating
                  FROM " . $this->table_name . " p
                  LEFT JOIN categories c ON p.category_id = c.id
                  LEFT JOIN brands b ON p.brand_id = b.id
                  WHERE p.id = :id AND p.status = 'active'";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Récupérer les images d'un produit
    public function getProductImages($product_id) {
        $query = "SELECT * FROM product_images 
                  WHERE product_id = :product_id 
                  ORDER BY is_primary DESC, display_order ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':product_id', $product_id, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Récupérer les variantes d'un produit
    public function getProductVariants($product_id) {
        $query = "SELECT * FROM product_variants 
                  WHERE product_id = :product_id AND is_active = 1 
                  ORDER BY size, color";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':product_id', $product_id, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

 
// Récupérer les produits par catégorie
public function getProductsByCategory($category_id, $limit = null) {
    $query = "SELECT p.*, c.name as category_name, b.name as brand_name,
                     pi.image_url as image,
                     (SELECT COUNT(*) FROM reviews r WHERE r.product_id = p.id AND r.is_approved = 1) as review_count,
                     (SELECT AVG(rating) FROM reviews r WHERE r.product_id = p.id AND r.is_approved = 1) as avg_rating
              FROM products p
              LEFT JOIN categories c ON p.category_id = c.id
              LEFT JOIN brands b ON p.brand_id = b.id
              LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
              WHERE p.category_id = :category_id AND p.status = 'active'";
    
    if ($limit) {
        $query .= " LIMIT :limit";
    }
    
    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(':category_id', $category_id, PDO::PARAM_INT);
    
    if ($limit) {
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
    }
    
    $stmt->execute();
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


// Récupérer les avis d'un produit
    public function getProductReviews($product_id) {
        $query = "SELECT * FROM reviews 
                  WHERE product_id = :product_id AND is_approved = 1 
                  ORDER BY created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':product_id', $product_id, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Recherche de produits
    public function searchProducts($search_term, $category_id = null, $brand_id = null, $min_price = null, $max_price = null, $sort_by = 'newest') {
        $query = "SELECT p.*, c.name as category_name, b.name as brand_name,
                         pi.image_url as image,
                         (SELECT COUNT(*) FROM reviews r WHERE r.product_id = p.id AND r.is_approved = 1) as review_count,
                         (SELECT AVG(rating) FROM reviews r WHERE r.product_id = p.id AND r.is_approved = 1) as avg_rating
                  FROM " . $this->table_name . " p
                  LEFT JOIN categories c ON p.category_id = c.id
                  LEFT JOIN brands b ON p.brand_id = b.id
                  LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_primary = 1
                  WHERE p.status = 'active' 
                  AND (p.name LIKE :search_term OR p.description LIKE :search_term OR p.short_description LIKE :search_term)";
        
        $params = [':search_term' => '%' . $search_term . '%'];
        
        if ($category_id) {
            $query .= " AND p.category_id = :category_id";
            $params[':category_id'] = $category_id;
        }
        
        if ($brand_id) {
            $query .= " AND p.brand_id = :brand_id";
            $params[':brand_id'] = $brand_id;
        }
        
        if ($min_price) {
            $query .= " AND p.price >= :min_price";
            $params[':min_price'] = $min_price;
        }
        
        if ($max_price) {
            $query .= " AND p.price <= :max_price";
            $params[':max_price'] = $max_price;
        }
        
        // Tri
        switch($sort_by) {
            case 'price_low':
                $query .= " ORDER BY p.price ASC";
                break;
            case 'price_high':
                $query .= " ORDER BY p.price DESC";
                break;
            case 'name':
                $query .= " ORDER BY p.name ASC";
                break;
            case 'popular':
                $query .= " ORDER BY p.views DESC";
                break;
            default:
                $query .= " ORDER BY p.created_at DESC";
        }
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute($params);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
