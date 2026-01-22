<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Promotions - Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="../assets/css/home.css">
    <link rel="stylesheet" href="../assets/css/promotion-list.css">
</head>
<body>
    <?php include "./includes/navegation.php"; ?>
    
    <div class="container">
        <?php include "./includes/header.php"; ?>
        
        <div class="main-content">
            <div class="page-header">
                <div>
                    <h1><i class="fas fa-percentage"></i> Manage Promotions</h1>
                    <p>Create and manage promotional campaigns for your products</p>
                </div>
                <a href="../index.php?page=promotions&action=create" class="create-btn">
                    <i class="fas fa-plus-circle"></i>
                    Add New Promotion
                </a>
            </div>

            <div class="promotion-list-container">
                <div class="promotion-list-header">
                    <i class="fas fa-list"></i>
                    <h3>All Promotions</h3>
                </div>
                
                <?php if(!empty($promotions)): ?>
                    <div class="promotion-grid">
                        <?php foreach($promotions as $promotion): ?>
                            <?php
                            // Determine promotion status
                            $today = date('Y-m-d');
                            $status = 'expired';
                            if ($promotion['startDate'] > $today) {
                                $status = 'scheduled';
                            } elseif ($promotion['endDate'] >= $today) {
                                $status = 'active';
                            }
                            ?>
                            
                            <div class="promotion-card">
                                <div class="promotion-card-header">
                                    <h4 class="promotion-title"><?= htmlspecialchars($promotion['promotionName']) ?></h4>
                                    <span class="promotion-status <?= $status ?>"><?= $status ?></span>
                                </div>
                                
                                <div class="promotion-dates">
                                    <i class="fas fa-calendar-alt"></i>
                                    <span><?= date('M d, Y', strtotime($promotion['startDate'])) ?></span>
                                    <span>→</span>
                                    <span><?= date('M d, Y', strtotime($promotion['endDate'])) ?></span>
                                </div>
                                
                                <div class="promotion-stats">
                                    <div class="promotion-products-count">
                                        <i class="fas fa-box"></i>
                                        <span><?= $promotion['product_count'] ?? 0 ?> product<?= ($promotion['product_count'] ?? 0) != 1 ? 's' : '' ?></span>
                                    </div>
                                    <div class="promotion-discount-info">
                                        Individual discounts per product
                                    </div>
                                </div>
                                
                                <div class="promotion-actions">
                                    <a href="../index.php?page=promotions&action=assignProducts&id=<?= $promotion['promotionId'] ?>" 
                                       class="promotion-action-btn primary">
                                        <i class="fas fa-plus"></i> Add Products
                                    </a>
                                    <a href="../index.php?page=promotions&action=view&id=<?= $promotion['promotionId'] ?>" 
                                       class="promotion-action-btn info">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                    <a href="../index.php?page=promotions&action=edit&id=<?= $promotion['promotionId'] ?>" 
                                       class="promotion-action-btn secondary">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a href="../index.php?page=promotions&action=delete&id=<?= $promotion['promotionId'] ?>" 
                                       class="promotion-action-btn danger"
                                       onclick="return confirm('Are you sure you want to delete this promotion?')">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-percentage"></i>
                        <h3>No Promotions Yet</h3>
                        <p>Start by creating your first promotional campaign to boost sales!</p>
                        <a href="../index.php?page=promotions&action=create" class="create-btn">
                            <i class="fas fa-plus-circle"></i>
                            Create Your First Promotion
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script src="../assets/js/delete-modal.js"></script>
    <script>
        // Add some interactivity
        document.addEventListener('DOMContentLoaded', function() {
            // Animate cards on scroll
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            });
            
            document.querySelectorAll('.promotion-card').forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'all 0.5s ease';
                observer.observe(card);
            });
            
            // Add hover effect to status badges
            document.querySelectorAll('.promotion-status').forEach(badge => {
                badge.addEventListener('mouseenter', function() {
                    this.style.transform = 'scale(1.05)';
                });
                
                badge.addEventListener('mouseleave', function() {
                    this.style.transform = 'scale(1)';
                });
            });
        });
    </script>
</body>
</html>