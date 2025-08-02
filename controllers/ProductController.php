<?php
/**
 * Product Controller
 * Handles all product-related operations
 */

require_once '../config/database.php';
require_once '../includes/auth/auth_functions.php';
require_once '../includes/helpers/validation.php';

class ProductController {
    private $pdo;
    
    public function __construct() {
        $this->pdo = getDBConnection();
    }
    
    /**
     * Get all products with optional filtering
     */
    public function getAllProducts($filters = []) {
        $sql = "SELECT * FROM products WHERE 1=1";
        $params = [];
        
        // Apply filters
        if (!empty($filters['category']) && $filters['category'] !== 'all') {
            $sql .= " AND category = ?";
            $params[] = $filters['category'];
        }
        
        if (!empty($filters['search'])) {
            $sql .= " AND (name LIKE ? OR description LIKE ?)";
            $searchTerm = '%' . $filters['search'] . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        // Apply sorting
        $sql .= " ORDER BY ";
        switch ($filters['sort'] ?? 'name') {
            case 'price-low':
                $sql .= "price ASC";
                break;
            case 'price-high':
                $sql .= "price DESC";
                break;
            case 'name':
            default:
                $sql .= "name ASC";
                break;
        }
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get product by ID
     */
    public function getProductById($productId) {
        $stmt = $this->pdo->prepare("SELECT * FROM products WHERE product_id = ?");
        $stmt->execute([$productId]);
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get related products
     */
    public function getRelatedProducts($productId, $category, $limit = 4) {
        $stmt = $this->pdo->prepare("SELECT * FROM products 
                                    WHERE category = ? AND product_id != ? 
                                    ORDER BY RAND() LIMIT ?");
        $stmt->execute([$category, $productId, $limit]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Add new product (Admin only)
     */
    public function addProduct($data) {
        if (!hasRole('ADMIN')) {
            return ['success' => false, 'message' => 'Unauthorized access'];
        }
        
        // Validate input
        $validationRules = [
            'name' => ['required', 'min_length' => 3, 'max_length' => 100],
            'description' => ['required', 'min_length' => 10, 'max_length' => 500],
            'price' => ['required', 'price'],
            'stock_quantity' => ['required', 'quantity'],
            'category' => ['required']
        ];
        
        $validation = sanitizeAndValidate($data, $validationRules);
        
        if (!empty($validation['errors'])) {
            return ['success' => false, 'message' => 'Validation failed', 'errors' => $validation['errors']];
        }
        
        $sanitized = $validation['sanitized'];
        
        try {
            $stmt = $this->pdo->prepare("INSERT INTO products (name, description, price, stock_quantity, 
                                        category, requires_prescription, image_url) 
                                        VALUES (?, ?, ?, ?, ?, ?, ?)");
            
            $stmt->execute([
                $sanitized['name'],
                $sanitized['description'],
                $sanitized['price'],
                $sanitized['stock_quantity'],
                $sanitized['category'],
                isset($data['requires_prescription']) ? 1 : 0,
                $data['image_url'] ?? null
            ]);
            
            return ['success' => true, 'message' => 'Product added successfully', 'id' => $this->pdo->lastInsertId()];
            
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Database error'];
        }
    }
    
    /**
     * Update product (Admin only)
     */
    public function updateProduct($productId, $data) {
        if (!hasRole('ADMIN')) {
            return ['success' => false, 'message' => 'Unauthorized access'];
        }
        
        // Validate input
        $validationRules = [
            'name' => ['required', 'min_length' => 3, 'max_length' => 100],
            'description' => ['required', 'min_length' => 10, 'max_length' => 500],
            'price' => ['required', 'price'],
            'stock_quantity' => ['required', 'quantity'],
            'category' => ['required']
        ];
        
        $validation = sanitizeAndValidate($data, $validationRules);
        
        if (!empty($validation['errors'])) {
            return ['success' => false, 'message' => 'Validation failed', 'errors' => $validation['errors']];
        }
        
        $sanitized = $validation['sanitized'];
        
        try {
            $stmt = $this->pdo->prepare("UPDATE products SET name = ?, description = ?, price = ?, 
                                        stock_quantity = ?, category = ?, requires_prescription = ?, 
                                        image_url = ? WHERE product_id = ?");
            
            $stmt->execute([
                $sanitized['name'],
                $sanitized['description'],
                $sanitized['price'],
                $sanitized['stock_quantity'],
                $sanitized['category'],
                isset($data['requires_prescription']) ? 1 : 0,
                $data['image_url'] ?? null,
                $productId
            ]);
            
            return ['success' => true, 'message' => 'Product updated successfully'];
            
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Database error'];
        }
    }
    
    /**
     * Delete product (Admin only)
     */
    public function deleteProduct($productId) {
        if (!hasRole('ADMIN')) {
            return ['success' => false, 'message' => 'Unauthorized access'];
        }
        
        try {
            // Check if product exists
            $product = $this->getProductById($productId);
            if (!$product) {
                return ['success' => false, 'message' => 'Product not found'];
            }
            
            // Check if product is in any orders
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM order_items WHERE product_id = ?");
            $stmt->execute([$productId]);
            $orderCount = $stmt->fetchColumn();
            
            if ($orderCount > 0) {
                return ['success' => false, 'message' => 'Cannot delete product that has been ordered'];
            }
            
            // Delete from shopping cart first
            $stmt = $this->pdo->prepare("DELETE FROM shopping_cart WHERE product_id = ?");
            $stmt->execute([$productId]);
            
            // Delete product
            $stmt = $this->pdo->prepare("DELETE FROM products WHERE product_id = ?");
            $stmt->execute([$productId]);
            
            return ['success' => true, 'message' => 'Product deleted successfully'];
            
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Database error'];
        }
    }
    
    /**
     * Update stock quantity
     */
    public function updateStock($productId, $quantity) {
        try {
            $stmt = $this->pdo->prepare("UPDATE products SET stock_quantity = stock_quantity - ? WHERE product_id = ?");
            $stmt->execute([$quantity, $productId]);
            
            return ['success' => true, 'message' => 'Stock updated successfully'];
            
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Database error'];
        }
    }
    
    /**
     * Get low stock products
     */
    public function getLowStockProducts($threshold = 10) {
        $stmt = $this->pdo->prepare("SELECT * FROM products WHERE stock_quantity <= ? ORDER BY stock_quantity ASC");
        $stmt->execute([$threshold]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get product categories
     */
    public function getCategories() {
        $stmt = $this->pdo->prepare("SELECT DISTINCT category FROM products ORDER BY category");
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
    
    /**
     * Search products
     */
    public function searchProducts($searchTerm, $limit = 20) {
        $stmt = $this->pdo->prepare("SELECT * FROM products 
                                    WHERE name LIKE ? OR description LIKE ? 
                                    ORDER BY name ASC LIMIT ?");
        $searchPattern = '%' . $searchTerm . '%';
        $stmt->execute([$searchPattern, $searchPattern, $limit]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?> 