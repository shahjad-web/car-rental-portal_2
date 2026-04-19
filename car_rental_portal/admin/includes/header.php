<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
   

    <style>
       body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
}

.sidebar {
    width: 240px;
    height: 100vh;
    position: fixed;
    background: #1f2937;
    padding-top: 20px;
}

.sidebar-header {
    text-align: center;
    color: white;
    margin-bottom: 20px;
}

.sidebar-menu {
    list-style: none;
    padding: 0;
}

.sidebar-menu li {
    margin: 5px 0;
}

.sidebar-menu li a {
    display: block;
    padding: 12px 20px;
    color: #cbd5e1;
    text-decoration: none;
    transition: 0.3s;
}

.sidebar-menu li a:hover {
    background: #374151;
    color: #ffffff;
}

.sidebar-menu li.active a {
    background: #2563eb;
    color: #ffffff;
    font-weight: bold;
}

.sidebar-menu .logout {
    color: #f87171;
}

.main-content {
    margin-left: 240px;
    padding: 20px;
}
    </style>
</head>

<body>

<?php include('sidebar.php'); ?>

<div class="topbar">
    Welcome, <?php echo $_SESSION['admin_username']; ?>
</div>

<div class="main-content">