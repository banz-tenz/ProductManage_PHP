
<?php
$page = isset($_GET['page']) ? $_GET['page']:"";
?>

<nav>
    <div class="logo">
        <i class="fa-solid fa-user-tie"></i>
        <h2>Admin Panel</h2>
    </div>

    <ul>
        <li class="nav-link">
            <a href="../index.php?page=home" class="<?= ($page==="home"||$page==="") ? 'active':'' ?>">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <li class="nav-link">
            <a href="../index.php?page=products" class="<?= ($page==="products") ? 'active':'' ?>">
                <i class="fas fa-box"></i>
                <span>Products</span>
            </a>
        </li>

        <li class="nav-link">
            <a href="../index.php?page=categories" class="<?= ($page==="categories") ? 'active':'' ?>">
                <i class="fas fa-tags"></i>
                <span>Categories</span>
            </a>
        </li>

        <li class="nav-link">
            <a href="#">
                <i class="fas fa-users"></i>
                <span>Users</span>
            </a>
        </li>

        <li class="nav-link">
            <a href="../index.php?page=promotions" class="<?= $page==="promotions"?'active' : ""; ?>">
                <i class="fa-solid fa-percent"></i>
                <span>Promotions</span>
            </a>
        </li>

        <li class="nav-link">
            <a href="#">
                <i class="fas fa-cog"></i>
                <span>Settings</span>
            </a>
        </li>
    </ul>
</nav>
