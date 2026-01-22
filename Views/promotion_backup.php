<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Promotions - Admin Panel</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="../assets/css/modern-ui.css">
</head>
<body>
    <div class="admin-layout">
        <?php
        include "./includes/navegation.php";
        ?>
        
        <div class="main-container">
            <?php
            include "./includes/header.php";
            ?>
            
            <div class="main-content">
                <?php
                /**
                 * Promotions List Page - Modern Style
                 */
                $pageTitle = 'Promotions';

                $page_header = [
                    'title' => 'Manage Promotions',
                    'description' => 'Create and manage your promotional campaigns',
                    'action_button' => [
                        'link' => '../index.php?page=promotions&action=create',
                        'icon' => 'fas fa-plus',
                        'text' => 'Add New Promotion'
                    ]
                ];

                ob_start();
                ?>
                <div class="promotion-list">
                    <div class="promotion-list-header">
                        <i class="fa-solid fa-list"></i>
                        <h3>Promotions List</h3>
                    </div>
                    <div class="promotion-list-item <?= empty($promotions) ? 'promotion-empty' : '' ?>">
                        <?php if(!empty($promotions)): ?>
                            <div class="row">
                                <?php foreach($promotions as $promotion): ?>
                                    <div class="col-lg-4 col-md-6 mb-4">
                                        <div class="promotion-item">
                                            <div class="promotion-item-title">
                                                <h4><?= htmlspecialchars($promotion['promotionName']) ?></h4>
                                                <a href="#" type="button" class="btn btn-primary btn-sm">
                                                    <i class="fas fa-plus"></i>
                                                    Add Products
                                                </a>
                                            </div>
                                            <div class="date">
                                                <i class="fa-solid fa-calendar"></i>
                                                <span><?= htmlspecialchars($promotion['startDate']) ?></span> 
                                                <span> to </span>
                                                <span><?= htmlspecialchars($promotion['endDate']) ?></span>
                                            </div>
                                            <div class="promotion-info">
                                                <span class="badge bg-success">
                                                    <i class="fas fa-box"></i>
                                                    0 products
                                                </span>
                                                <div class="btn-group" role="group">
                                                    <a href="#" class="btn btn-warning btn-sm">
                                                        <i class="fas fa-edit"></i>
                                                        Edit
                                                    </a>
                                                    <a href="#" class="btn btn-primary btn-sm">
                                                        <i class="fas fa-eye"></i>
                                                        View
                                                    </a>
                                                    <a href="#" class="btn btn-danger btn-sm">
                                                        <i class="fas fa-trash"></i>
                                                        Delete
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <?php
                            include "./includes/components.php";
                            renderEmptyState('fa-regular fa-folder-open', 'No promotions found', 'Create your first promotional campaign');
                            ?>
                        <?php endif; ?>
                    </div>
                </div>
                <?php
                $content = ob_get_clean();

                include "./includes/template_header.php";
                include "./includes/template_layout.php";
                ?>
            </div>
        </div>
    </div>
</body>
</html>