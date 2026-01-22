<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Management Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/home.css">
    <link rel="stylesheet" href="../assets/css/dashboad.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            display: grid;
            grid-template-columns: 300px auto;
        }
        
        .main-content {
            padding: 20px;
            background-color: #f9fbff;
            height: 100%;
            min-height: 80vh;
        }
        
        .dashboard-container {
            padding: 20px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
            animation: pulse 3s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(0.8); opacity: 0.5; }
            50% { transform: scale(1.2); opacity: 0.8; }
        }

        .stat-card.products { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .stat-card.categories { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
        .stat-card.promotions { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
        .stat-card.active { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); }
        .stat-card.value { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); }

        .stat-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
            opacity: 0.9;
        }

        .stat-value {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 5px;
            position: relative;
            z-index: 1;
        }

        .stat-label {
            font-size: 1rem;
            opacity: 0.9;
            position: relative;
            z-index: 1;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }

        .chart-container {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        .recent-activities {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        .activity-item {
            padding: 15px 0;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        .activity-icon.product { background: #e3f2fd; color: #1976d2; }
        .activity-icon.promotion { background: #f3e5f5; color: #7b1fa2; }
        .activity-icon.category { background: #e8f5e8; color: #388e3c; }

        .activity-details {
            flex: 1;
        }

        .activity-title {
            font-weight: 600;
            color: #333;
            margin-bottom: 3px;
        }

        .activity-time {
            font-size: 0.85rem;
            color: #666;
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 20px;
            color: #333;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 30px;
        }

        .quick-action-btn {
            padding: 20px;
            background: white;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            text-decoration: none;
            color: #333;
            text-align: center;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }

        .quick-action-btn:hover {
            border-color: #667eea;
            background: #f8f9ff;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.2);
        }

        .quick-action-btn i {
            font-size: 2rem;
            color: #667eea;
        }

        @media (max-width: 768px) {
            body {
                grid-template-columns: 1fr;
            }
            
            nav {
                display: none;
            }
            
            .content-grid {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <?php include "./includes/navegation.php"; ?>
    <!-- <div class="main-content"> -->
    <div class="container">
        <?php include "./includes/header.php"; ?>

        <div class="dashboard-container">
            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card products">
                    <div class="stat-icon">
                        <i class="fas fa-box"></i>
                    </div>
                    <div class="stat-value"><?= number_format($stats['totalProducts']) ?></div>
                    <div class="stat-label">Total Products</div>
                </div>

                <div class="stat-card categories">
                    <div class="stat-icon">
                        <i class="fas fa-tags"></i>
                    </div>
                    <div class="stat-value"><?= number_format($stats['totalCategories']) ?></div>
                    <div class="stat-label">Categories</div>
                </div>

                <div class="stat-card promotions">
                    <div class="stat-icon">
                        <i class="fas fa-percentage"></i>
                    </div>
                    <div class="stat-value"><?= number_format($stats['totalPromotions']) ?></div>
                    <div class="stat-label">Total Promotions</div>
                </div>

                <div class="stat-card active">
                    <div class="stat-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-value"><?= number_format($stats['activePromotions']) ?></div>
                    <div class="stat-label">Active Promotions</div>
                </div>

                <div class="stat-card value">
                    <div class="stat-icon">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <div class="stat-value">$<?= number_format($stats['totalProductValue'], 2) ?></div>
                    <div class="stat-label">Total Inventory Value</div>
                </div>
            </div>

            <!-- Charts and Activities -->
            <div class="content-grid">
                <div class="chart-container">
                    <div class="section-title">
                        <i class="fas fa-chart-pie"></i>
                        Overview Statistics
                    </div>
                </div>

                <div class="recent-activities">
                    <div class="section-title">
                        <i class="fas fa-clock"></i>
                        Recent Activities
                    </div>

                    <?php if (!empty($stats['recentPromotions'])): ?>
                        <?php foreach (array_slice($stats['recentPromotions'], 0, 5) as $promotion): ?>
                            <div class="activity-item">
                                <div class="activity-icon promotion">
                                    <i class="fas fa-percentage"></i>
                                </div>
                                <div class="activity-details">
                                    <div class="activity-title"><?= htmlspecialchars($promotion['promotionName']) ?></div>
                                    <div class="activity-time">
                                        <?= $promotion['product_count'] ?> products •
                                        <?= date('M d, Y', strtotime($promotion['startDate'])) ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-inbox fa-3x mb-3"></i>
                            <p>No recent activities</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="quick-actions">
                <a href="index.php?page=products&action=create" class="quick-action-btn">
                    <i class="fas fa-plus-circle"></i>
                    <span>Add New Product</span>
                </a>
                <a href="index.php?page=categories&action=create" class="quick-action-btn">
                    <i class="fas fa-plus-square"></i>
                    <span>Add Category</span>
                </a>
                <a href="index.php?page=promotions&action=create" class="quick-action-btn">
                    <i class="fas fa-tag"></i>
                    <span>Create Promotion</span>
                </a>
                <a href="index.php?page=products" class="quick-action-btn">
                    <i class="fas fa-list"></i>
                    <span>View All Products</span>
                </a>
            </div>
        </div>

    </div>
</body>

</html>