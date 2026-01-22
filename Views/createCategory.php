<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Category - Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="../assets/css/modern-forms.css">
</head>
<body>
    <div class="form-container category">
        <div class="form-header">
            <h2><i class="fas fa-tags"></i> Create New Category</h2>
            <p>Organize your products with categories</p>
        </div>
        
        <form action="../index.php?page=categories&action=create" method="post">
            <div class="form-body">
                <div class="form-row single">
                    <div class="form-group required">
                        <label for="categoryName">
                            <i class="fas fa-tag"></i> Category Name
                        </label>
                        <input type="text" id="categoryName" name="categoryName" 
                               placeholder="Enter category name" required>
                        <span class="form-helper">Choose a unique name for your category</span>
                    </div>
                </div>

                <div class="form-row single">
                    <div class="form-group">
                        <label for="categoryDescription">
                            <i class="fas fa-align-left"></i> Category Description
                        </label>
                        <textarea id="categoryDescription" name="categoryDescription" 
                                  placeholder="Describe the category and its purpose"></textarea>
                        <span class="form-helper">Provide details about what products belong in this category</span>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-plus-circle"></i> Create Category
                </button>
                <a href="../index.php?page=categories" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            const submitBtn = form.querySelector('button[type="submit"]');
            const nameInput = document.getElementById('categoryName');
            
            // Add loading state on submit
            form.addEventListener('submit', function(e) {
                submitBtn.classList.add('loading');
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creating Category...';
                submitBtn.disabled = true;
            });
            
            // Real-time validation
            nameInput.addEventListener('blur', function() {
                validateField(this);
            });
            
            nameInput.addEventListener('input', function() {
                if (this.parentElement.classList.contains('error')) {
                    validateField(this);
                }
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
            
            // Character counter for description
            const description = document.getElementById('categoryDescription');
            const maxLength = 500;
            
            description.addEventListener('input', function() {
                const remaining = maxLength - this.value.length;
                if (remaining < 50) {
                    this.style.borderColor = '#ff6b6b';
                } else {
                    this.style.borderColor = '';
                }
            });
        });
    </script>
</body>
</html>