<?php include './views/admin/superadmin_dashboard.php';



// Only super admins reach this part
echo "Welcome Super Admin!";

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
      
        <h4>Sold</h4>
        <p><?= $soldProducts ?></p>
    </div>
</div>
</div>

</div>
<div class="charts-wrapper">
    
    <!-- Pie Chart -->
    <div class="chart-box">
        <canvas id="productsPieChart"></canvas>
    </div>

    <!-- Line Chart -->
    <div class="chart-box">
        <canvas id="productsLineChart"></canvas>
    </div>

</div>
<script>
// Pass PHP variables to JS
const available = <?= $availableProducts ?>;
const sold = <?= $soldProducts ?>;

// Get canvas context
const ctx = document.getElementById('productsPieChart').getContext('2d');

// Create pie chart with dark colors
new Chart(ctx, {
    type: 'pie',
    data: {
        labels: ['Available', 'Sold'],
        datasets: [{
            data: [available, sold],
            backgroundColor: [
                '#1 f77b4', // dark blue for Available
                '#d62728'  // dark red for Sold
            ],
            borderColor: [
                '#0b3d91', // darker border for Available
                '#8b0000'  // darker border for Sold
            ],
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    color: '#050505' // white labels for dark background
                }
            },
            tooltip: {
                enabled: true,
                backgroundColor: '#333333', // dark tooltip background
                titleColor: '#ffffff',
                bodyColor: '#ffffff'
            }
        }
    }
});
const lineCtx = document.getElementById('productsLineChart').getContext('2d');

new Chart(lineCtx, {
    type: 'line',
    data: {
        labels: ['Products', 'Users', 'Available', 'Sold'],
        datasets: [{
            label: 'Dashboard Data',
            data: [
                <?= $totalProducts ?>,
                <?= $totalUsers ?>,
                <?= $availableProducts ?>,
                <?= $soldProducts ?>
            ],
            borderColor: '#1f77b4',
            backgroundColor: 'rgba(31,119,180,0.2)',
            fill: true,
            tension: 0.4
        }]
    },
    options:{
        responsive:true,
        plugins:{
            legend:{ display:true }
        }
    }
});
</script>

