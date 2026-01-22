<?php

require_once "./Models/product.php";
require_once "./Models/category.php";
require_once "./Models/promotion.php";

class HomeController{
    private $productModel;
    private $categoryModel;
    private $promotionModel;
    
    public function __construct(){
        $this->productModel = new Products();
        $this->categoryModel = new Category();
        $this->promotionModel = new Promotion();
    }
    
    public function index(){
        // Get real statistics from database
        $stats = [
            'totalProducts' => $this->getTotalProducts(),
            'totalCategories' => $this->getTotalCategories(),
            'totalPromotions' => $this->getTotalPromotions(),
            'activePromotions' => $this->getActivePromotions(),
            'totalProductValue' => $this->getTotalProductValue(),
            'recentProducts' => $this->getRecentProducts(),
            'recentPromotions' => $this->getRecentPromotions(),
            'topCategories' => $this->getTopCategories(),
            'promotionStats' => $this->getPromotionStats()
        ];
        
        require_once "./Views/home.php";
    }
    
    private function getTotalProducts(){
        $products = $this->productModel->index();
        return count($products);
    }
    
    private function getTotalCategories(){
        $categories = $this->categoryModel->index();
        return count($categories);
    }
    
    private function getTotalPromotions(){
        $promotions = $this->promotionModel->index();
        return count($promotions);
    }
    
    private function getActivePromotions(){
        $promotions = $this->promotionModel->index();
        $today = date('Y-m-d');
        $activeCount = 0;
        
        foreach($promotions as $promotion){
            if($promotion['startDate'] <= $today && $promotion['endDate'] >= $today){
                $activeCount++;
            }
        }
        
        return $activeCount;
    }
    
    private function getTotalProductValue(){
        $products = $this->productModel->index();
        $totalValue = 0;
        
        foreach($products as $product){
            $totalValue += $product['productPrice'] * $product['productQuantity'];
        }
        
        return $totalValue;
    }
    
    private function getRecentProducts(){
        // This would require a modified query to get recent products
        // For now, return last 5 products
        $products = $this->productModel->index();
        return array_slice($products, -5);
    }
    
    private function getRecentPromotions(){
        $promotions = $this->promotionModel->index();
        return array_slice($promotions, 0, 5);
    }
    
    private function getTopCategories(){
        // This would require a more complex query to count products per category
        // For now, return all categories
        return $this->categoryModel->index();
    }
    
    private function getPromotionStats(){
        $promotions = $this->promotionModel->index();
        $totalProductsInPromotions = 0;
        
        foreach($promotions as $promotion){
            $totalProductsInPromotions += $promotion['product_count'] ?? 0;
        }
        
        return [
            'totalProductsInPromotions' => $totalProductsInPromotions,
            'averageProductsPerPromotion' => count($promotions) > 0 ? round($totalProductsInPromotions / count($promotions), 1) : 0
        ];
    }
}