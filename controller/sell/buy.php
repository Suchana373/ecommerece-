<?php

$conn = db();

$user = $_SESSION['user'];
$user_id = $user['id'];

$product_id   = (int) $_POST['product_id'];
$buy_quantity = (int) $_POST['buy_quantity'];

// Get product info
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Product not found");
}

$product = $result->fetch_assoc();

// Check stock
if ($product['quantity'] < $buy_quantity) {
    die("Not enough stock available");
}

// Calculate total
$price     = $product['price'];
$subtotal  = $price * $buy_quantity;
$total     = $subtotal;

$stmtOrder = $conn->prepare("
    INSERT INTO orders (user_id, total_amount, status, payment_method, created_at)
    VALUES (?, ?, 'Pending', 'Cash', NOW())
");

$stmtOrder->bind_param("id", $user_id, $total);
$stmtOrder->execute();

$order_id = $stmtOrder->insert_id;


$stmtDetails = $conn->prepare("
    INSERT INTO order_details 
    (order_id, product_id, product_name, category_name, quantity, price, subtotal, created_at)
    VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
");

$stmtDetails->bind_param(
    "iissidd",
    $order_id,
    $product_id,
    $product['product_name'],
    $product['category'],
    $buy_quantity,
    $price,
    $subtotal
);

$stmtDetails->execute();


$stmtUpdate = $conn->prepare("
    UPDATE products 
    SET quantity = quantity - ? 
    WHERE id = ?
");

$stmtUpdate->bind_param("ii", $buy_quantity, $product_id);
$stmtUpdate->execute();


header("Location: /orders");
exit;