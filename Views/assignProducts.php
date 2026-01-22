<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assign Products - <?= htmlspecialchars($promotion['promotionName']) ?></title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="../assets/css/home.css">
    <style>
        .assignment-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-top: 2rem;
        }
        
        .product-section {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 8px;
            border: 1px solid #dee2e6;
        }
        
        .product-section h3 {
            margin-bottom: 1rem;
            color: #495057;
        }
        
        .product-item {
            background: white;
            padding: 1rem;
            margin-bottom: 0.5rem;
            border-radius: 6px;
            border: 1px solid #e9ecef;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s ease;
        }
        
        .product-item:hover {
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .product-info h5 {
            margin: 0;
            color: #212529;
        }
        
        .product-info small {
            color: #6c757d;
        }
        
        .product-price {
            font-weight: bold;
            color: #28a745;
        }
        
        .add-form {
            margin-bottom: 1rem;
        }
        
        .empty-state {
            text-align: center;
            padding: 2rem;
            color: #6c757d;
        }
        
        .promotion-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem;
            border-radius: 8px;
            margin-bottom: 2rem;
        }
        
        .promotion-details {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .discount-badge {
            background: rgba(255,255,255,0.2);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: bold;
        }
        
        .discount-percent-badge {
            background: #28a745;
            color: white;
            padding: 0.25rem 0.5rem;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: bold;
            margin-top: 0.25rem;
            display: inline-block;
        }
    </style>
</head>
<body>
    <?php include "./includes/navegation.php"; ?>
    
    <div class="container">
        <?php include "./includes/header.php"; ?>
        
        <div class="promotion-header">
            <div class="promotion-details">
                <div>
                    <h1><?= htmlspecialchars($promotion['promotionName']) ?></h1>
                    <p>
                        <i class="fa-solid fa-calendar"></i>
                        <?= htmlspecialchars($promotion['startDate']) ?> to <?= htmlspecialchars($promotion['endDate']) ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="assignment-container">
            <!-- Available Products Section -->
            <div class="product-section">
                <h3><i class="fa-solid fa-plus-circle"></i> Available Products</h3>
                
                <?php if(!empty($availableProducts)): ?>
                    <form method="POST" action="../index.php?page=promotions&action=addProduct" class="add-form">
                        <input type="hidden" name="promotionId" value="<?= $promotion['promotionId'] ?>">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <select name="productId" class="form-select" required>
                                    <option value="">Select a product...</option>
                                    <?php foreach($availableProducts as $product): ?>
                                        <option value="<?= $product['productId'] ?>">
                                            <?= htmlspecialchars($product['productName']) ?> - $<?= number_format($product['productPrice'], 2) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <div class="input-group">
                                    <input type="number" name="percentTag" class="form-control" min="0" max="100" step="0.01" placeholder="Discount %" required>
                                    <span class="input-group-text">%</span>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fa-solid fa-plus"></i> Add
                                </button>
                            </div>
                        </div>
                    </form>
                    
                    <div class="product-list">
                        <?php foreach($availableProducts as $product): ?>
                            <div class="product-item">
                                <div class="product-info">
                                    <h5><?= htmlspecialchars($product['productName']) ?></h5>
                                    <small><?= htmlspecialchars($product['categoryName']) ?></small>
                                </div>
                                <div class="product-price">$<?= number_format($product['productPrice'], 2) ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fa-solid fa-check-circle fa-3x mb-3"></i>
                        <p>All products are already assigned to this promotion!</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Assigned Products Section -->
            <div class="product-section">
                <h3><i class="fa-solid fa-check-circle"></i> Assigned Products (<?= count($promotionProducts) ?>)</h3>
                
                <?php if(!empty($promotionProducts)): ?>
                    <div class="product-list">
                        <?php foreach($promotionProducts as $product): 
                            $discountAmount = $product['productPrice'] * ($product['percentTag'] / 100);
                            $finalPrice = $product['productPrice'] - $discountAmount;
                        ?>
                            <div class="product-item">
                                <div class="product-info">
                                    <h5><?= htmlspecialchars($product['productName']) ?></h5>
                                    <small><?= htmlspecialchars($product['categoryName']) ?></small>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="product-price">
                                        <span style="text-decoration: line-through; color: #6c757d;">
                                            $<?= number_format($product['productPrice'], 2) ?>
                                        </span>
                                        <span class="ms-2">
                                            $<?= number_format($finalPrice, 2) ?>
                                        </span>
                                        <div class="discount-percent-badge">
                                            <?= htmlspecialchars($product['percentTag']) ?>% OFF
                                        </div>
                                    </div>
                                    <form method="POST" action="../index.php?page=promotions&action=updateProductDiscount" class="d-flex align-items-center gap-1">
                                        <input type="hidden" name="promotionId" value="<?= $promotion['promotionId'] ?>">
                                        <input type="hidden" name="productId" value="<?= $product['productId'] ?>">
                                        <input type="number" name="percentTag" class="form-control form-control-sm" 
                                               min="0" max="100" step="0.01" value="<?= htmlspecialchars($product['percentTag']) ?>" 
                                               style="width: 80px;">
                                        <button type="submit" class="btn btn-sm btn-outline-primary">
                                            <i class="fa-solid fa-edit"></i>
                                        </button>
                                    </form>
                                    <a href="../index.php?page=promotions&action=removeProduct&promotionId=<?= $promotion['promotionId'] ?>&productId=<?= $product['productId'] ?>" 
                                       class="btn btn-sm btn-danger" 
                                       onclick="return confirm('Are you sure you want to remove this product from the promotion?')">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fa-solid fa-box-open fa-3x mb-3"></i>
                        <p>No products assigned yet. Add products from the left panel.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="mt-4">
            <a href="../index.php?page=promotions" class="btn btn-secondary">
                <i class="fa-solid fa-arrow-left"></i> Back to Promotions
            </a>
        </div>
    </div>
    
    <script src="../assets/js/delete-modal.js"></script>
</body>
</html>
