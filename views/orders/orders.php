  <?php  include './views/admin/superadmin_dashboard.php';
    // OnlySuperAdminCanAccess();
  ?>


<?php
$user_id = $_SESSION['user']['id'] ?? null;
$loggedInUserId = $user_id;

$sql = "SELECT 
            o.id AS order_id,
            o.status,
            o.payment_method,
            o.total_amount,
            od.price,
            od.subtotal,
            od.quantity,
            p.product_name
        FROM order_details od
        JOIN orders o ON o.id = od.order_id
        JOIN products p ON od.product_id = p.id
        WHERE od.user_id=$loggedInUserId 
        ORDER BY o.id DESC";

$result = $db->conn->query($sql);
$rows = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];

// Count rows per order (for rowspan)
$orderCounts = [];
foreach ($rows as $r) {
    $orderCounts[$r['order_id']] = ($orderCounts[$r['order_id']] ?? 0) + 1;
}

$currentOrderId = null;
$sn = 1;
?>

<h1>Order Table</h1>
<div class="container">
    <table class="table" border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>S.N</th>
            <th>Order ID</th>
            <th>Product</th>
            <th>Quantity</th>
            <th>Price</th>
            <th>Status</th>
            <th>Payment Method</th>
            <th>Total Amount</th>
        </tr>

        <?php foreach ($rows as $row): 
            $isNewOrder = $currentOrderId !== $row['order_id'];
        ?>
            <tr>
                <?php if ($isNewOrder): ?>
                    <td rowspan="<?= $orderCounts[$row['order_id']] ?>"><?= $sn++ ?></td>
                    <td rowspan="<?= $orderCounts[$row['order_id']] ?>">ORD-<?= $row['order_id'] ?></td>
                <?php endif; ?>

                <td><?= $row['product_name'] ?></td>
                <td><?= $row['quantity'] ?></td>
                <td><?= $row['price'] ?></td>

                <?php if ($isNewOrder): ?>
                    <td rowspan="<?= $orderCounts[$row['order_id']] ?>"><?= $row['status'] ?></td>
                    <td rowspan="<?= $orderCounts[$row['order_id']] ?>"><?= $row['payment_method'] ?></td>
                    <td rowspan="<?= $orderCounts[$row['order_id']] ?>"><?= $row['subtotal'] ?></td>
                <?php endif; ?>
            </tr>

        <?php
            $currentOrderId = $row['order_id'];
        endforeach; ?>
    </table>
</div>

<script>
document.querySelectorAll('select[name="status"]').forEach(select => {
    select.addEventListener('change', function() {
        const orderId = this.closest('form').querySelector('input[name="order_id"]').value;
        const status = this.value;

        fetch('/order_update', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `order_id=${orderId}&status=${status}`
        })
        .then(res => res.text())
        .then(data => alert('Status updated!'))
        .catch(err => console.error(err));
    });
});
</script>

<?php include('./views/partials/footer.php') ?>