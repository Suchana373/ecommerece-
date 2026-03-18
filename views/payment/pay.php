<?php include('./views/partials/header.php') ?>

<?php
$data = $_SESSION['checkout_data'] ?? null;

if (!$data) {
    header("Location: /cart");
    exit;
}

$total = 0;

foreach ($data['products'] as $product) {
    $total += $product['total_amount'];
}
?>

<h2>Online Payment</h2>

<p>Total Amount: Rs <?= $total ?></p>

<form action="/pay-khalti" method="POST">
    <input type="hidden" name="amount" value="<?= $total * 100 ?>">
    
    <button type="submit">Pay with Khalti</button>
</form>

