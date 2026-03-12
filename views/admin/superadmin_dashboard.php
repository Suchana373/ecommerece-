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
    <h1 class="dashboard-title"> Dashboard</h1>

    <div class="superadmin-user">
        <span>Welcome, <?php echo $_SESSION['user']['name']; ?></span>
        <a href="/logout">Logout</a>
    </div>
</header>

<nav class="superadmin-sidebar">
    <a href="/dashboard">Dashboard</a>
    <a href="/list">Manage Users</a>
    <a href="/add">Add</a>
    <a href="/product_list">Manage Products</a>
    <a href="/superadmin/orders">Orders</a>
</nav>

<main class="superadmin-main">
    