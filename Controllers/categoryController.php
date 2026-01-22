<?php
require_once "./Models/category.php";

class categoryController {
    private $categoryModel;

    public function __construct() {
        $this->categoryModel = new Category();
    }

    public function index() {
        $categories = $this->categoryModel->index();
        require_once "./Views/category.php";
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === "POST") {
            $categoryName = $_POST['categoryName'];
            $categoryDesc = $_POST['categoryDsc'];

            $this->categoryModel->create($categoryName, $categoryDesc);

            header("Location: index.php?page=categories");
            exit();
        }
        require_once "./Views/createCategory.php";
    }

    public function edit(){
    $id = $_GET['id'] ?? null;

    if (!$id) {
        header("Location: index.php?page=categories");
        exit();
    }

    $category = $this->categoryModel->find($id);
    require "./Views/editCategory.php";
}

public function update(){
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $id = $_GET['id'] ?? null;   // ✅ GET, not POST
        $categoryName = $_POST['categoryName'] ?? '';
        $categoryDesc = $_POST['categoryDsc'] ?? '';

        if (!$id) {
            die("Category ID is missing");
        }

        $this->categoryModel->update($id, $categoryName, $categoryDesc);

        header("Location: index.php?page=categories");
        exit();
    }
}

public function delete(){
    $id = $_GET['id']??null;
    $this->categoryModel->delete($id);

    header("location: index.php?page=categories");
    exit();
}


}
