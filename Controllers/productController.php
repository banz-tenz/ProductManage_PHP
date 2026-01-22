<?php
// require_once "Controllers/categoryController";

require_once "Models/product.php";
require_once "./Models/category.php";

class productController{
    private $productModel;
    private $categoryModel;
    public function __construct(){
        $this->productModel = new Products();
        $this->categoryModel = new Category();
    }

    public function index(){
        $products = $this->productModel->index();
        require_once "./Views/product.php";
    }

    public function create(){
        $categories = $this->categoryModel->index();
        require_once "./Views/createProduct.php";
    }

    public function store(){
        if($_SERVER['REQUEST_METHOD']==="POST"){
            $name = $_POST['productName'];
            $price = $_POST['productPrice'];
            $quantity = $_POST['productQuantity'];
            $category = $_POST['categoryId'];
            
            $this->productModel->create($name, $price, $quantity, $category);

            header("location: index.php?page=products");
            exit();
        }
    }

    public function edit(){
        $id = $_GET['id']??null;
        $product = $this->productModel->find($id);
        $categories = $this->categoryModel->index();
        require_once "./Views/editProduct.php";
    }

    public function update(){
        
        if($_SERVER['REQUEST_METHOD']==="POST"){
            $name = $_POST['productName'];
            $price = $_POST['productPrice'];
            $quantity = $_POST['productQuantity'];
            $category = $_POST['categoryId'];
            $id = $_GET['id']??null;
            
            $this->productModel->update($id, $name, $price, $category, $quantity);


            header("location: index.php?page=products");
            exit();
        }
    }
}