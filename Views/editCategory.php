
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - Admin Panel</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="../assets/css/home.css">
    <link rel="stylesheet" href="../assets/css/createForm.css">
</head>
<body>
    <div class="createForm">
        <form action="../index.php?page=categories&action=update&id=<?= $category['categoryId'] ?>" method="post">

            <div class="form-header">
                <h2>Edit Category</h2>
            </div>

            <div class="form-group">
                <label>Category Name</label>
                <input type="text"
                    name="categoryName"
                    required
                    value="<?= htmlspecialchars($category['categoryName']) ?>">
            </div>

            <div class="form-group">
                <label>Category Description</label>
                <textarea name="categoryDsc"><?= htmlspecialchars($category['description']) ?></textarea>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-outline-success">Update</button>
                <a href="../index.php?page=categories" class="btn btn-outline-danger">Cancel</a>
            </div>
        </form>


    </div>

</body>
</html>