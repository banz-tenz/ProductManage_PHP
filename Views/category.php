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
                    <h1>Categories</h1>
                    <p>Manage your Category inventory</p>
                </div>
                <a href="../index.php?page=categories&action=create" class="create-btn">
                    <i class="fas fa-plus"></i>
                    Add New Category
                </a>
            </div>

            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Category Name</th>
                        <th>Category Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!empty($categories)) : ?>
                    <?php foreach ($categories as $index => $category) : ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= $category['categoryName'] ?></td>
                            <td><?= $category['description'] ?></td>
                            <td>
                                <a href="../index.php?page=categories&action=edit&id=<?= $category['categoryId'] ?>" class="btn btn-success">Edit</a>
                                <a href="../index.php?page=categories&action=delete&id=<?= $category['categoryId'] ?>" class="btn btn-danger" onclick=" return confirm('Are you sure want to delete this')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="6">No Categories found</td>
                    </tr>
                <?php endif; ?>
                </tbody>

            </table>


            
        </div>
    </div>
    
    <script src="../assets/js/delete-modal.js"></script>
</body>
</html>