<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>shop</title>
     <link rel="stylesheet" href="../../style.css">
</head>

<body>
<nav class="navbar-container">
        <div class="logo">
        <a href="/home">🛒 ShopName</a>
    </div>
    <ul class="navbar">
           
            <li><a href="/add">Add</a></li>
            <li><a href="/product_list">Product</a></li>
             <li><a href="/orders">Oders</a></li>
           
        </ul>

      <div class="user-menu">
    <a href="#" class="user-icon">👤 Admin</a>
    <ul class="dashboard-dropdown">
        <li><a href="/dashboard">Dashboard Home</a></li>
        <li>
            <form action="/logout" method="GET" onsubmit="return confirm('Are you sure you want to logout?')">
                <button type="submit" >Logout</button>
            </form>
        </li>
    </ul>
</div>


</nav>