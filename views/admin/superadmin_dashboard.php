<?php 
$user = $_SESSION['user'] ?? [];

RedirectNotLoginUserToLoginPage();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Super Admin Dashboard</title>

<link rel="stylesheet" href="../../style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">

</head>

<body> 

<div class="superadmin-wrapper">


<header class="superadmin-header">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <h1 class="dashboard-title"> Dashboard</h1>

    <div class="superadmin-user">
        <span>Welcome, <?php echo $_SESSION['user']['name']; ?></span>
        <a href="/logout">Logout</a>
        <a href="/admin_login">login</a>

    </div>
</header>
<?php
if (!isset($user['role']) || !in_array($user['role'], ['super_admin', 'admin'])) {
    header('Location: /login');
    exit;
}
?>
<nav class="superadmin-sidebar">
    <?php if ($user['role'] === 'super_admin'): ?>
        <a href="/dashboard">Dashboard</a>
        <a href="/list">Manage Users</a>
        <a href="/add">Add</a>
        <a href="/product_list">Manage Products</a>
        <a href="/superadmin/orders">Orders</a>
    <?php elseif ($user['role'] === 'admin'): ?>
        <a href="/add">Add</a>
        <a href="/product_list">Manage Products</a>
        <a href="/orders">Orders</a>
    
    <?php endif; ?>
</nav>

<main class="superadmin-main">
    