  <?php  include './views/admin/superadmin_dashboard.php';
  ?>
  <main>
    <h2>Dashboard Overview</h2>

    <div class="cards">
        <div class="card">
            <h2>Total Users</h2>
            <p>Display total registered users here</p>
        </div>
        <div class="card">
            <h2>Total Products</h2>
            <p>Display total products here</p>
        </div>
        <div class="card">
            <h2>Total Orders</h2>
            <p>Display total orders here</p>
        </div>
        <div class="card">
            <h2>Pending Orders</h2>
            <p>Display pending orders count</p>
        </div>
    </div>
</main>

<footer>
    &copy; <?php echo date('Y'); ?> Super Admin Dashboard
</footer>

</body>
</html>