<?php
$user = $_SESSION['user'] ?? []; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>shop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link rel="stylesheet" href="../../style.css">
</head>

<body>
    <header>

        <nav class="navbar-container">
            <div class="logo">
                <a href="/home">🛒 ShopName</a>
            </div>

            <ul class="navbar">
                <li><a href="/home">Home</a></li>

                <?php if (!count($user)) { ?>
                    <li><a href="/login">Login</a></li>
                <?php } ?>
                <li><a href="/product">Product</a></li>
                <li><a href="/MyOrder">MyOrder</a></li>
                
              

            </ul>

            <!-- Search Bar -->
            <form class="search-form" action="/search" method="GET">
                <input type="text" name="query" placeholder="Search products..." />
                <button type="submit"><i class="fa fa-search"></i></button>
            </form>
              <a href="/cart" class="logo-link">
                    <img src="shopping_cart_24dp_1F1F1F_FILL0_wght400_GRAD0_opsz24.svg" alt="Shop Logo" class="logo-img">
                  
                </a>
            <div class="logout-btn">
                <?php if (count($user)) { ?>
                    <a href="/logout">🚪 Logout</a>
                <?php } ?>
            </div>
        </nav>
    </header>