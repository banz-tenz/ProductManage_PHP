<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($promotion['promotionName']) ?> - Promotion Details</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="../assets/css/home.css">
    <style>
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
            flex-wrap: wrap;
            gap: 1rem;
        }
        
        .discount-badge {
            background: rgba(255,255,255,0.2);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: bold;
            font-size: 1.2rem;
        }
        
        .date-range {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            opacity: 0.9;
        }
        
        .products-section {
            background: #f8f9fa;
            padding: 2rem;
            border-radius: 8px;
            border: 1px solid #dee2e6;
        }
        
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-top: 1.5rem;
        }
        
        .product-card {
            background: white;
            border-radius: 8px;
            padding: 1.5rem;
            border: 1px solid #e9ecef;
            transition: all 0.3s ease;
            position: relative;
        }
        
        .product-card:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transform: translateY(-2px);
        }
        
        .product-name {
            font-size: 1.1rem;
            font-weight: 600;
            color: #212529;
            margin-bottom: 0.5rem;
        }
        
        .product-category {
            color: #6c757d;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }
        
        .price-display {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-top: 1rem;
        }
        
        .original-price {
            text-decoration: line-through;
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        .discounted-price {
            font-weight: bold;
            color: #28a745;
            font-size: 1.2rem;
        }
        
        .savings-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: #dc3545;
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #6c757d;
        }
        
        .stats-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            border: 1px solid #e9ecef;
            text-align: center;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: #667eea;
        }
        
        .stat-label {
            color: #6c757d;
            font-size: 0.9rem;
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
                    <div class="date-range">
                        <i class="fa-solid fa-calendar"></i>
                        <span><?= htmlspecialchars($promotion['startDate']) ?></span>
                        <span>to</span>
                        <span><?= htmlspecialchars($promotion['endDate']) ?></span>
                    </div>
                </div>
            </div>
        </div>

        <?php if(!empty($promotionProducts)): ?>
            <?php 
                $totalValue = 0;
                $totalSavings = 0;
                $totalFinalPrice = 0;
                
                foreach($promotionProducts as $product) {
                    $totalValue += $product['productPrice'];
                    $discountAmount = $product['productPrice'] * ($product['percentTag'] / 100);
                    $totalSavings += $discountAmount;
                    $totalFinalPrice += ($product['productPrice'] - $discountAmount);
                }
            ?>
            <div class="stats-row">
                <div class="stat-card">
                    <div class="stat-number"><?= count($promotionProducts) ?></div>
                    <div class="stat-label">Total Products</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">$<?= number_format($totalValue, 2) ?></div>
                    <div class="stat-label">Total Value</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">$<?= number_format($totalSavings, 2) ?></div>
                    <div class="stat-label">Total Savings</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">$<?= number_format($totalFinalPrice, 2) ?></div>
                    <div class="stat-label">Final Price</div>
                </div>
            </div>
        <?php endif; ?>

        <div class="products-section">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3><i class="fa-solid fa-box"></i> Promotion Products</h3>
                <?php if(!empty($promotionProducts)): ?>
                    <a href="../index.php?page=promotions&action=assignProducts&id=<?= $promotion['promotionId'] ?>" class="btn btn-primary">
                        <i class="fa-solid fa-plus"></i> Add More Products
                    </a>
                <?php endif; ?>
            </div>
            
            <?php if(!empty($promotionProducts)): ?>
                <div class="product-grid">
                    <?php foreach($promotionProducts as $product): 
                        $originalPrice = $product['productPrice'];
                        $discountAmount = $originalPrice * ($product['percentTag'] / 100);
                        $finalPrice = $originalPrice - $discountAmount;
                    ?>
                        <div class="product-card">
                            <?php if($product['percentTag'] > 0): ?>
                                <div class="savings-badge">
                                    <?= htmlspecialchars($product['percentTag']) ?>% OFF
                                </div>
                            <?php endif; ?>
                            
                            <div class="product-name"><?= htmlspecialchars($product['productName']) ?></div>
                            <div class="product-category">
                                <i class="fa-solid fa-tag"></i> <?= htmlspecialchars($product['categoryName']) ?>
                            </div>
                            
                            <div class="price-display">
                                <?php if($product['percentTag'] > 0): ?>
                                    <span class="original-price">$<?= number_format($originalPrice, 2) ?></span>
                                <?php endif; ?>
                                <span class="discounted-price">$<?= number_format($finalPrice, 2) ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fa-solid fa-box-open fa-4x mb-3"></i>
                    <h4>No Products Assigned</h4>
                    <p>This promotion doesn't have any products yet.</p>
                    <a href="../index.php?page=promotions&action=assignProducts&id=<?= $promotion['promotionId'] ?>" class="btn btn-primary">
                        <i class="fa-solid fa-plus"></i> Add Products
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <div class="mt-4">
            <a href="../index.php?page=promotions" class="btn btn-secondary">
                <i class="fa-solid fa-arrow-left"></i> Back to Promotions
            </a>
        </div>
    </div>
</body>
</html>
