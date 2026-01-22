<?php
require_once "config/database.php";

class Products{
    private $conn;
    private $table =  "products";
    public function __construct(){
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function index(){
        $sql = "SELECT 
                p.productId,
                p.productName,
                p.productPrice,
                p.productQuantity,
                c.categoryName
                FROM products p JOIN categories c
                ON p.categoryId = c.categoryId
                ";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $products;
    }

    public function create($name, $price, $quantity, $categoty){
        $sql = "INSERT INTO {$this->table} (productName, productPrice, ProductQuantity, categoryId) VALUES(?,?,?,?)";
        $stmt = $this->conn->prepare($sql);
        
        $stmt->execute([$name, $price, $quantity, $categoty]);
    }

    public function find($id){
        $sql = "SELECT 
                p.productId,
                p.productName,
                p.productPrice,
                p.productQuantity,
                p.categoryId,
                c.categoryName
                FROM products p JOIN categories c
                ON p.categoryId = c.categoryId
                WHERE p.productId = ?
                ";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $name, $price, $category, $quantity){
        $sql = "UPDATE {$this->table} SET productName = ?, productPrice=?, productQuantity=?, categoryId=? WHERE productId = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$name, $price, $quantity, $category, $id]);
    }
}