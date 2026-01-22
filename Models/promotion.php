<?php

require_once "./Config/database.php";

class promotion {
    private $conn;
    private $table = "promotions";
    private $productpromotion_table = "productpromotion";
    
    public function __construct(){
        $database = new Database();
        $this->conn=$database->connect();
    }
    
    public function index(){
        $sql = "SELECT p.*, COUNT(pp.productId) as product_count 
                FROM {$this->table} p 
                LEFT JOIN {$this->productpromotion_table} pp ON p.promotionId = pp.promotionId 
                GROUP BY p.promotionId 
                ORDER BY p.startDate DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id){
        $sql = "SELECT * FROM {$this->table} WHERE promotionId = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($promotionName, $startDate, $endDate){
        $sql = "INSERT INTO {$this->table} (promotionName, startDate, endDate) VALUES(?,?,?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$promotionName, $startDate, $endDate]);
        return $this->conn->lastInsertId();
    }

    public function update($id, $promotionName, $startDate, $endDate){
        $sql = "UPDATE {$this->table} SET promotionName = ?, startDate = ?, endDate = ? WHERE promotionId = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$promotionName, $startDate, $endDate, $id]);
    }

    public function delete($id){
        // First remove all product associations
        $this->removeAllProducts($id);
        
        // Then delete the promotion
        $sql = "DELETE FROM {$this->table} WHERE promotionId = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$id]);
    }

    public function addProduct($promotionId, $productId, $percentTag){
        $sql = "INSERT IGNORE INTO {$this->productpromotion_table} (promotionId, productId, percentTag) VALUES(?,?,?)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$promotionId, $productId, $percentTag]);
    }

    public function updateProductDiscount($promotionId, $productId, $percentTag){
        $sql = "UPDATE {$this->productpromotion_table} SET percentTag = ? WHERE promotionId = ? AND productId = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$percentTag, $promotionId, $productId]);
    }

    public function removeProduct($promotionId, $productId){
        $sql = "DELETE FROM {$this->productpromotion_table} WHERE promotionId = ? AND productId = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$promotionId, $productId]);
    }

    public function removeAllProducts($promotionId){
        $sql = "DELETE FROM {$this->productpromotion_table} WHERE promotionId = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$promotionId]);
    }

    public function getPromotionProducts($promotionId){
        $sql = "SELECT p.*, pp.percentTag, c.categoryName 
                FROM products p 
                INNER JOIN {$this->productpromotion_table} pp ON p.productId = pp.productId 
                LEFT JOIN categories c ON p.categoryId = c.categoryId
                WHERE pp.promotionId = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$promotionId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAvailableProducts($promotionId = null){
        $sql = "SELECT p.productId, p.productName, p.productPrice, c.categoryName 
                FROM products p 
                JOIN categories c ON p.categoryId = c.categoryId";
        
        if($promotionId){
            $sql .= " WHERE p.productId NOT IN (
                        SELECT productId FROM {$this->productpromotion_table} 
                        WHERE promotionId = ?
                     )";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$promotionId]);
        } else {
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
        }
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getProductPromotions($productId){
        $sql = "SELECT p.*, pp.percentTag 
                FROM {$this->table} p 
                INNER JOIN {$this->productpromotion_table} pp ON p.promotionId = pp.promotionId 
                WHERE pp.productId = ? 
                ORDER BY p.startDate DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$productId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getProductDiscountInPromotion($productId, $promotionId){
        $sql = "SELECT percentTag FROM {$this->productpromotion_table} 
                WHERE productId = ? AND promotionId = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$productId, $promotionId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['percentTag'] : 0;
    }
}