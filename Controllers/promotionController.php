<?php
require_once "./Models/promotion.php";

class promotionController{
    private $PromotionModel;

    public function __construct(){
        $this->PromotionModel = new promotion(); 
    }

    public function index(){
        $promotions = $this->PromotionModel->index();
        require_once "./Views/promotion.php";
    }

    public function create(){
        require_once "./Views/createPromotion.php";
    }

    public function store(){
        if($_SERVER['REQUEST_METHOD']==="POST"){
            $promotionName = $_POST['promotionName'];
            $startDate = $_POST['startDate'];
            $endDate = $_POST['endDate'];
            
            $this->PromotionModel->create($promotionName, $startDate, $endDate);

            header("location:index.php?page=promotions");
            exit();
        }
    }

    public function edit(){
        $id = $_GET['id'] ?? null;
        if(!$id){
            header("location:index.php?page=promotions");
            exit();
        }
        
        $promotion = $this->PromotionModel->find($id);
        if(!$promotion){
            header("location:index.php?page=promotions");
            exit();
        }
        
        require_once "./Views/editPromotion.php";
    }

    public function update(){
        if($_SERVER['REQUEST_METHOD']==="POST"){
            $id = $_POST['promotionId'];
            $promotionName = $_POST['promotionName'];
            $startDate = $_POST['startDate'];
            $endDate = $_POST['endDate'];
            
            $this->PromotionModel->update($id, $promotionName, $startDate, $endDate);

            header("location:index.php?page=promotions");
            exit();
        }
    }

    public function delete(){
        $id = $_GET['id'] ?? null;
        if($id){
            $this->PromotionModel->delete($id);
        }
        
        header("location:index.php?page=promotions");
        exit();
    }

    public function assignProducts(){
        $id = $_GET['id'] ?? null;
        if(!$id){
            header("location:index.php?page=promotions");
            exit();
        }
        
        $promotion = $this->PromotionModel->find($id);
        if(!$promotion){
            header("location:index.php?page=promotions");
            exit();
        }
        
        $promotionProducts = $this->PromotionModel->getPromotionProducts($id);
        $availableProducts = $this->PromotionModel->getAvailableProducts($id);
        
        require_once "./Views/assignProducts.php";
    }

    public function addProduct(){
        if($_SERVER['REQUEST_METHOD']==="POST"){
            $promotionId = $_POST['promotionId'];
            $productId = $_POST['productId'];
            $percentTag = $_POST['percentTag'] ?? 0;
            
            $this->PromotionModel->addProduct($promotionId, $productId, $percentTag);
            
            header("location:index.php?page=promotions&action=assignProducts&id=$promotionId");
            exit();
        }
    }

    public function updateProductDiscount(){
        if($_SERVER['REQUEST_METHOD']==="POST"){
            $promotionId = $_POST['promotionId'];
            $productId = $_POST['productId'];
            $percentTag = $_POST['percentTag'] ?? 0;
            
            $this->PromotionModel->updateProductDiscount($promotionId, $productId, $percentTag);
            
            header("location:index.php?page=promotions&action=assignProducts&id=$promotionId");
            exit();
        }
    }

    public function removeProduct(){
        $promotionId = $_GET['promotionId'] ?? null;
        $productId = $_GET['productId'] ?? null;
        
        if($promotionId && $productId){
            $this->PromotionModel->removeProduct($promotionId, $productId);
        }
        
        header("location:index.php?page=promotions&action=assignProducts&id=$promotionId");
        exit();
    }

    public function view(){
        $id = $_GET['id'] ?? null;
        if(!$id){
            header("location:index.php?page=promotions");
            exit();
        }
        
        $promotion = $this->PromotionModel->find($id);
        if(!$promotion){
            header("location:index.php?page=promotions");
            exit();
        }
        
        $promotionProducts = $this->PromotionModel->getPromotionProducts($id);
        
        require_once "./Views/viewPromotion.php";
    }
}