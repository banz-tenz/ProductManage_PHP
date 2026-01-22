<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - Admin Panel</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="../assets/css/home.css">
</head>
<body>
    <?php
    include "./includes/navegation.php";
    ?>
    
    <div class="container">
        <?php
        include "./includes/header.php";
        ?>
        
        <div class="main-content">
            <div class="page-header">
                <div>
                    <h1>Products</h1>
                    <p>Manage your product inventory</p>
                </div>
                <a href="index.php?page=products&action=create" class="create-btn">
                    <i class="fas fa-plus"></i>
                    Add New Product
                </a>
            </div>

            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Product Name</th>
                        <th>Product Category</th>
                        <th>Unit Price($)</th>
                        <th>Quantity</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!empty($products)) : ?>
                    <?php foreach ($products as $index => $product) : ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= $product['productName'] ?></td>
                            <td><?= $product['categoryName'] ?></td>
                            <td>$ <?= $product['productPrice'] ?></td>
                            <td><?= $product['productQuantity'] ?></td>
                            <th>
                                <a href="../index.php?page=products&action=edit&id=<?= $product['productId'] ?>" class="btn btn-success">Edit</a>
                                <a href="../index.php?page=products&action=delete&id=<?= $product['productId'] ?>" class="btn btn-danger" onclick=" return confirm('Are you sure want to delete this')">Delete</a>
                            </th>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="6">No products found</td>
                    </tr>
                <?php endif; ?>
                </tbody>

            </table>


            <?php //var_dump($products)  ?>
        </div>
    </div>
    
    <script src="../assets/js/delete-modal.js"></script>
</body>
</html>