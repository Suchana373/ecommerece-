<?php include './views/admin/superadmin_dashboard.php';

$conn = db(); // make sure this returns mysqli connection
// Total users
$totalUsersQuery = "SELECT COUNT(*) AS total FROM users";
$totalUserResult = $conn->query($totalUsersQuery);
$totalUsers = $totalUserResult->fetch_assoc()['total'];


$totalProductsQuery = "SELECT COUNT(*) AS total FROM products";
$totalResult = $conn->query($totalProductsQuery);
$totalProducts = $totalResult->fetch_assoc()['total'];


$availableQuery = "SELECT COUNT(*) AS available FROM products WHERE quantity > 0";
$availableResult = $conn->query($availableQuery);
$availableProducts = $availableResult->fetch_assoc()['available'];


$soldQuery = "SELECT COUNT(*) AS sold FROM products WHERE quantity = 0";
$soldResult = $conn->query($soldQuery);
$soldProducts = $soldResult->fetch_assoc()['sold'];
?>


<?php
RedirectNotLoginUserToLoginPage();


$user = $_SESSION['user'] ?? [];
?>

<div class="main">
    <div class="topbar">

        <h2>Hello, <?= $user['name'] ?? 'visitor' ?>!</h2>

    </div>

    <div class="cards">

        <a href="/orders">
            <div class="card">
                <h4>Total Products</h4>

                <p><?= $totalProducts ?></p>
        </a>
    </div>

    <div class="card">

        <a href="/list">
            <h4>Total Users</h4>
            <p><?= $totalUsers ?></p>
        </a>
    </div>

    <div class="card">
        <a href="/product_list">
        <h4>Available</h4>
        <p><?= $availableProducts ?></p>
</a>

    </div>

    <div class="card">
        <a href="/orders">
        <h4>Sold</h4>
        <p><?= $soldProducts ?></p>
    </div>
</div>
</div>

</div>