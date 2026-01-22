<?php
require_once "config/database.php";

class Category{
    private $conn;
    private $table =  "categories";
    public function __construct(){
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function index(){
        $sql = "SELECT * FROM {$this->table}";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $categories;
    }

    public function create($categoryName, $desc){
    $sql = "INSERT INTO {$this->table} (categoryName, description) VALUES (?, ?)";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute([$categoryName, $desc]);
    }

    public function find($id){
        $sql = "SELECT * FROM {$this->table} WHERE categoryId=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $categoryName, $desc){
        $sql = "UPDATE {$this->table}
                SET categoryName = ?, description = ?
                WHERE categoryId = ?";

        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$categoryName, $desc, $id]);
    }

    public function delete($id){
        $sql = "DELETE FROM {$this->table} WHERE categoryId = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$id]);
    }

}