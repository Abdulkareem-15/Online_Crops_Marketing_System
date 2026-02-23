<?php
$user = $_SESSION['user'];
$role = $user['role'];
$initials = strtoupper(substr($user['name'], 0, 1));
?>

<button class="toggle-btn" onclick="document.querySelector('.sidebar').classList.toggle('open')">☰</button>

<div class="sidebar">
    <div class="avatar"><?php echo $initials; ?><span><?php echo $user['name']; ?></span></div>

    <a href="./farmer.php"><i class="fas fa-home"></i><span>Dashboard</span></a>

    <?php if ($role == 'admin'): ?>
        <div class="dropdown">
            <a href="manage.php"><i class="fas fa-tasks"></i><span>Manage</span></a>
            <div class="dropdown-content">
                <a href="users.php"><i class="fas fa-users-cog"></i><span>Users</span></a>
                <a href="listings.php"><i class="fas fa-check-circle"></i><span>Listings</span></a>
            </div>
        </div>
    <?php elseif ($role == 'farmer'): ?>
        <a href="./list_crop.php"><i class="fas fa-plus-circle"></i><span>List Crops</span></a>
        <a href="./my_orders.php"><i class="fas fa-box"></i><span>Orders</span></a>
        <a href="./listings.php"><i class="fas fa-eye"></i><span>view listed crops</span></a>
    <?php elseif ($role == 'buyer'): ?>
        <a href="./browse_crops.php"><i class="fas fa-search"></i><span>Browse Crops</span></a>
        <a href="./view_order.php"><i class="fas fa-shopping-cart"></i><span>My Orders</span></a>
         <a href="./buyer_reports.php"><i class="fas fas fa-chart-bar"></i><span>Purchase Reports</span></a>
    <?php endif; ?>

    <a href="./logout.php"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a>
</div>
