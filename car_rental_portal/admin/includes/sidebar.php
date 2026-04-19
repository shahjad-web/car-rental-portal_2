<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<div class="sidebar">

    <div class="sidebar-header">
        <h4>Admin Panel</h4>
    </div>

    <ul class="sidebar-menu">

        <li class="<?php if($currentPage=='dashboard.php') echo 'active'; ?>">
            <a href="dashboard.php">
                <span>📊</span> Dashboard
            </a>
        </li>

        <li class="<?php if($currentPage=='manage-brands.php') echo 'active'; ?>">
            <a href="manage-brands.php">
                <span>🏷</span> Brands
            </a>
        </li>

        <li class="<?php if($currentPage=='manage-vehicles.php') echo 'active'; ?>">
            <a href="manage-vehicles.php">
                <span>🚗</span> Vehicles
            </a>
        </li>

        <li class="<?php if($currentPage=='manage-bookings.php') echo 'active'; ?>">
            <a href="manage-bookings.php">
                <span>📅</span> Bookings
            </a>
        </li>

        <li class="<?php if($currentPage=='manage-users.php') echo 'active'; ?>">
            <a href="manage-users.php">
                <span>👥</span> Users
            </a>
        </li>

        <li class="<?php if($currentPage=='manage-testimonials.php') echo 'active'; ?>">
            <a href="manage-testimonials.php">
                <span>⭐</span> Testimonials
            </a>
        </li>

        <li class="<?php if($currentPage=='manage-queries.php') echo 'active'; ?>">
            <a href="manage-queries.php">
                <span>📩</span> Queries
            </a>
        </li>

        <li class="<?php if($currentPage=='manage-subscribers.php') echo 'active'; ?>">
            <a href="manage-subscribers.php">
                <span>📧</span> Subscribers
            </a>
        </li>

        <li>
            <a href="logout.php" class="logout">
                <span>🚪</span> Logout
            </a>
        </li>

    </ul>
</div>