<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Create Promotion - Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="../assets/css/modern-forms.css">
</head>
<body>
    <div class="form-container promotion">
        <div class="form-header">
            <h2><i class="fas fa-percentage"></i> Create New Promotion</h2>
            <p>Set up promotional campaigns for your products</p>
        </div>
        
        <form action="../index.php?page=promotions&action=store" method="POST">
            <div class="form-body">
                <div class="form-row single">
                    <div class="form-group required">
                        <label for="promotionName">
                            <i class="fas fa-tag"></i> Promotion Name
                        </label>
                        <input type="text" id="promotionName" name="promotionName" 
                               placeholder="e.g. Summer Sale 2024" required>
                        <span class="form-helper">Choose a memorable name for your promotion</span>
                    </div>
                </div>

                <div class="date-row">
                    <div class="form-group required">
                        <label for="startDate">
                            <i class="fas fa-calendar-alt"></i> Start Date
                        </label>
                        <input type="date" id="startDate" name="startDate" required>
                        <span class="form-helper">When the promotion begins</span>
                    </div>

                    <div class="form-group required">
                        <label for="endDate">
                            <i class="fas fa-calendar-check"></i> End Date
                        </label>
                        <input type="date" id="endDate" name="endDate" required>
                        <span class="form-helper">When the promotion ends</span>
                    </div>
                </div>

                <div class="form-row single">
                    <div class="form-group">
                        <label for="description">
                            <i class="fas fa-align-left"></i> Promotion Description
                        </label>
                        <textarea id="description" name="description" 
                                  placeholder="Describe the promotion details, terms, and conditions"></textarea>
                        <span class="form-helper">Add details about what this promotion offers</span>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-plus-circle"></i> Create Promotion
                </button>
                <a href="../index.php?page=promotions" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            const submitBtn = form.querySelector('button[type="submit"]');
            const startDate = document.getElementById('startDate');
            const endDate = document.getElementById('endDate');
            
            // Set minimum date to today
            const today = new Date().toISOString().split('T')[0];
            startDate.min = today;
            endDate.min = today;
            
            // Add loading state on submit
            form.addEventListener('submit', function(e) {
                // Validate dates
                if (!validateDates()) {
                    e.preventDefault();
                    return;
                }
                
                submitBtn.classList.add('loading');
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creating Promotion...';
                submitBtn.disabled = true;
            });
            
            // Date validation
            startDate.addEventListener('change', function() {
                endDate.min = this.value;
                validateDates();
            });
            
            endDate.addEventListener('change', function() {
                validateDates();
            });
            
            function validateDates() {
                const start = new Date(startDate.value);
                const end = new Date(endDate.value);
                
                if (start && end) {
                    if (end < start) {
                        endDate.parentElement.classList.add('error');
                        endDate.parentElement.querySelector('.form-helper').textContent = 'End date must be after start date';
                        endDate.parentElement.querySelector('.form-helper').style.color = '#ff6b6b';
                        return false;
                    } else {
                        endDate.parentElement.classList.remove('error');
                        endDate.parentElement.querySelector('.form-helper').textContent = 'When the promotion ends';
                        endDate.parentElement.querySelector('.form-helper').style.color = '';
                        return true;
                    }
                }
                return true;
            }
            
            // Real-time validation for required fields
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
