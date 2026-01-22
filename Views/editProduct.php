
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product - Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="../assets/css/modern-forms.css">
</head>
<body>
    <div class="form-container product">
        <div class="form-header">
            <h2><i class="fas fa-edit"></i> Edit Product</h2>
            <p>Update product information and inventory</p>
        </div>
        
        <form action="../index.php?page=products&action=update&id=<?= $product['productId'] ?>" method="post">
            <div class="form-body">
                <div class="form-row">
                    <div class="form-group required">
                        <label for="productName">
                            <i class="fas fa-tag"></i> Product Name
                        </label>
                        <input type="text" id="productName" name="productName" 
                               placeholder="Enter product name" required 
                               value="<?= htmlspecialchars($product['productName']) ?>">
                        <span class="form-helper">Update the product name</span>
                    </div>

                    <div class="form-group required">
                        <label for="productPrice">
                            <i class="fas fa-dollar-sign"></i> Product Price
                        </label>
                        <input type="number" step="0.01" id="productPrice" name="productPrice" 
                               placeholder="0.00" required min="0" 
                               value="<?= htmlspecialchars($product['productPrice']) ?>">
                        <span class="form-helper">Update the selling price in USD</span>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group required">
                        <label for="productQuantity">
                            <i class="fas fa-cubes"></i> Product Quantity
                        </label>
                        <input type="number" id="productQuantity" name="productQuantity" 
                               placeholder="0" required min="0" 
                               value="<?= htmlspecialchars($product['productQuantity']) ?>">
                        <span class="form-helper">Update available stock quantity</span>
                    </div>

                    <div class="form-group required">
                        <label for="categoryId">
                            <i class="fas fa-list"></i> Product Category
                        </label>
                        <select name="categoryId" id="categoryId" required>
                            <?php foreach($categories as $category): ?>
                                <option value="<?= $category['categoryId'] ?>" 
                                        <?= $category['categoryId'] == $product['categoryId'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($category['categoryName']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <span class="form-helper">Update the product category</span>
                    </div>
                </div>

                <div class="form-row single">
                    <div class="form-group">
                        <label for="productDescription">
                            <i class="fas fa-align-left"></i> Product Description
                        </label>
                        <textarea id="productDescription" name="productDescription" 
                                  placeholder="Enter product description (optional)"><?= 
                                    htmlspecialchars($product['description'] ?? '') ?></textarea>
                        <span class="form-helper">Update detailed information about the product</span>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Product
                </button>
                <a href="../index.php?page=products" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            const submitBtn = form.querySelector('button[type="submit"]');
            
            // Add loading state on submit
            form.addEventListener('submit', function(e) {
                submitBtn.classList.add('loading');
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Updating Product...';
                submitBtn.disabled = true;
            });
            
            // Real-time validation
            const requiredFields = form.querySelectorAll('[required]');
            requiredFields.forEach(field => {
                field.addEventListener('blur', function() {
                    validateField(this);
                });
                
                field.addEventListener('input', function() {
                    if (this.parentElement.classList.contains('error')) {
                        validateField(this);
                    }
                });
            });
            
            function validateField(field) {
                const formGroup = field.parentElement;
                const value = field.value.trim();
                
                if (field.hasAttribute('required') && !value) {
                    formGroup.classList.add('error');
                    return false;
                } else {
                    formGroup.classList.remove('error');
                    return true;
                }
            }
        });
    </script>
</body>
</html>