<?php
$page   = $_GET['page']   ?? 'home';
$action = $_GET['action'] ?? 'index';

switch ($page) {
    case 'categories':
        require_once "./Controllers/categoryController.php";
        $controller = new categoryController();

        if ($action === 'create') {
            $controller->create();
        } elseif($action==='edit'){
            $controller->edit();
        } elseif($action==='update'){
            $controller->update();
        } elseif($action==="delete"){
            $controller->delete();
        } else {
            $controller->index();
        }
        break;
    
    case 'products':
        require_once "./Controllers/productController.php";
        $controller = new productController();
        if($action==="create"){
            $controller->create();
        }elseif($action==='store'){
            $controller->store();
        }elseif($action==='edit'){
            $controller->edit();
        }elseif($action==="update"){
            $controller->update();
        }
        else {
            $controller->index();
        }
        break;
    case 'promotions':
        require_once "./Controllers/promotionController.php";
        $controller = new promotionController();
        if($action === "create"){
            $controller->create();
        }elseif($action === "store"){
            $controller->store();
        }elseif($action === "edit"){
            $controller->edit();
        }elseif($action === "update"){
            $controller->update();
        }elseif($action === "delete"){
            $controller->delete();
        }elseif($action === "assignProducts"){
            $controller->assignProducts();
        }elseif($action === "addProduct"){
            $controller->addProduct();
        }elseif($action === "updateProductDiscount"){
            $controller->updateProductDiscount();
        }elseif($action === "removeProduct"){
            $controller->removeProduct();
        }elseif($action === "view"){
            $controller->view();
        }
        else{
            $controller->index();
        }
        break;
    default:
        require_once "./Controllers/HomeController.php";
        $controller = new HomeController();
        $controller->index();
        break;
}
