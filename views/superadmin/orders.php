  <?php  include './views/admin/superadmin_dashboard.php';?>
<?php
$user_id = $_SESSION['user']['id'] ?? null;

$loggedInUserId = $user_id;

$sql = "SELECT 
            o.id,
            o.name,
            o.email,
            o.phone,
            o.address,
            o.payment_method,
            o.total_amount,
            o.status
        FROM orders o
        ORDER BY o.id DESC";

$result = $db->conn->query($sql);

$rows = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];



//$rows = $db->findall('orders');
// dd($rows);
?>

<h1>table-content</h1>
<div class="container">
    <table class="table">
        <tr>
            <th>S.N</th>
            <th>Buyer</th>
            <th>order id</th>
            <th>Email</th>
            <th>Phonenumber</th>
            <!-- <th>Address</th> -->
            <!-- <th>quantity</th> -->
            <!-- <th>price</th> -->
            <th>payment_method</th>
            <th>Price</th>
            <th>status</th>

        </tr>

        <?php foreach ($rows as $index => $row) { ?>
            <tr>
                <th><?= ++$index ?></th>
                <th><?= $row['name'] ?></th>
                <th>Ord-<?= $row['id'] ?></th>
                <th><?= $row['email'] ?></th>
                <th><?= $row['phone'] ?></th>
                <!-- <th><?= $row[' address'] ?></th> -->
                <th><?= $row['payment_method'] ?></th>

                <th><?= $row['total_amount'] ?></th>

                <th>

                    <form action="order_update" method="POST">
                        <input type="hidden" name="order_id" value="<?= $row['id'] ?>">


                        <select id="status" name="status">

                            <option value="pending" <?= $row['status'] == 'pending' ? 'selected' : '' ?>>pending</option>
                            <option value="available" <?= $row['status'] == 'cancelled' ? 'selected' : '' ?>>cancelled</option>
                            <option value="deliver" <?= $row['status'] == 'deliver' ? 'selected' : '' ?>>delivered</option>
                            <option value="processing" <?= $row['status'] == 'processing' ? 'selected' : '' ?>>processing</option>
                </th>


                </select>

                </form>


            <?php } ?>

            </tr>



    </table>
</div>
</div>
<script>
    // console.log(document.querySelectorAll('select[name="status"]'));
    document.querySelectorAll('select[name="status"]').forEach(select => {
        select.addEventListener('change', function() {
            const orderId = this.closest('form').querySelector('input[name="order_id"]').value;
            const status = this.value;
            //  console.log('Order ID:', orderId);
            //  console.log('Selected Status:', status);

            fetch('/order_update', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: `order_id=${orderId}&status=${status}`
                })
                .then(res => res.text())
                .then(data => alert('Status updated!'))
                .catch(err => console.error(err));
        });
    });
</script>
