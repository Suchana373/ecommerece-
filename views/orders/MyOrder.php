<?php include('./views/partials/header.php') ?>


<?php
// dd('test');
RedirectNotLoginUserToLoginPage();
// Proper join query
$loggedInUserId = $_SESSION['user']['id'] ?? null;

$sql = "SELECT 
            od.id AS order_detail_id,
            o.id AS order_id,
            
            o.status,
            o.payment_method,
            o.total_amount,
            p.product_name,
            od.quantity,
            od.created_at,
            od.price
        FROM order_details od
        JOIN orders o ON od.order_id = o.id
        JOIN products p ON od.product_id = p.id
        WHERE o.orderBy_id = $loggedInUserId
        ORDER BY o.id DESC";

$result = $db->conn->query($sql);


// dd($result);
$rows = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
// dd($rows);
$ordersGrouped = [];
foreach ($rows as $row) {
    $orderId = $row['order_id'];
    if (!isset($ordersGrouped[$orderId])) {
        $ordersGrouped[$orderId] = [
            'status' => $row['status'],
            'order_id' => $row['order_id'],
            'price' => $row['price'],
            'payment_method' => $row['payment_method'],
            'total_amount' => $row['total_amount'],
            'created_at' => $row['created_at'],
            'products' => []
        ];
    }
    $ordersGrouped[$orderId]['products'][] = [
        'product_name' => $row['product_name'],
        'quantity' => $row['quantity'],
        'price' => $row['price'],

    ];
}
// Initialize grand totals
$totalQuantityAll = 0;
$totalAmountAll = 0;
foreach ($ordersGrouped as $order) {
    foreach ($order['products'] as $product) {
        $totalQuantityAll += $product['quantity'];
    }
    $totalAmountAll += $order['total_amount'];
}
?>


<h1>Order Table</h1><br>

<div class="container">


    <table class="table">
        <tr>
            <th>S.N</th>
            <th>order_id</th>
            <th>Product Name</th>
            <!-- <th>Price</th> -->
            <th>Quantity</th>
            <th>Price</th>
            <th>Status</th>
            <th>Payment Method</th>
            <th>Total Amount</th>
            <th>Time</th>

        </tr>


        <?php if (!empty($ordersGrouped)) : ?>
            <?php $sn = 1; ?>
            <?php foreach ($ordersGrouped as $orderId => $orderData) : ?>

                <?php foreach ($orderData['products'] as $index => $product) : ?>
                    <tr>
                        <?php if ($index == 0) { ?>
                            <td rowspan="<?= count($orderData['products']) ?>"><?= $sn++; ?></td>
                            <td rowspan="<?= count($orderData['products']) ?>">ORD-<?= $orderData['order_id']; ?></td>
                        <?php } ?>

                        <td><?= $product['product_name'] ?></td>
                        <td><?= $product['quantity'] ?></td>

                        <?php if ($index == 0) { ?>
                            <td rowspan="<?= count($orderData['products']) ?>"><?= $orderData['price'] ?></td>
                            <td rowspan="<?= count($orderData['products']) ?>"><?= $orderData['status'];?></td>
                            <td rowspan="<?= count($orderData['products']) ?>"><?= $orderData['payment_method']; ?></td>
                            <td rowspan="<?= count($orderData['products']) ?>"><?= $orderData['total_amount']; ?></td>
                            <td rowspan="<?= count($orderData['products']) ?>"><?= $orderData['created_at']; ?></td>
                        <?php } ?>


                    </tr>

                <?php endforeach; ?>



            <?php endforeach; ?>

            <tr style="font-weight:bold; background-color:#f0f0f0;">
                <td colspan="3" style="text-align:right;">Grand Total:</td>
                <td><?= $totalQuantityAll ?></td>
                <td colspan="3"></td>
                <td><?= $totalAmountAll ?></td>
            </tr>

        <?php else : ?>
            <tr>
                <td colspan="7" style="text-align:center;">No orders found</td>
            </tr>
        <?php endif; ?>
    </table>
</div>