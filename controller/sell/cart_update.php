<?php
include('./views/partials/header.php');

$user_id = $_SESSION['user']['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cart_id = $_POST['cart_id'];
    $quantity = max(1, intval($_POST['quantity']));

    // Get product stock for this cart item
    $stmt = $db->conn->prepare("
        SELECT p.quantity AS stock
        FROM cart c
        JOIN products p ON c.product_id = p.id
        WHERE c.id=? AND c.user_id=?
    ");
    $stmt->bind_param("ii", $cart_id, $user_id);
    $stmt->execute();
    $item = $stmt->get_result()->fetch_assoc();

    if ($item) {
        if ($quantity > $item['stock']) {
            // ❌ Not enough stock
            $_SESSION['error_msg'] = "Requested quantity not available. Only {$item['stock']} item(s) in stock.";
        } else {
            // ✅ Update cart
            $stmt = $db->conn->prepare("UPDATE cart SET quantity=? WHERE id=? AND user_id=?");
            $stmt->bind_param("iii", $quantity, $cart_id, $user_id);
            $stmt->execute();

            $_SESSION['success_msg'] = "Cart updated successfully.";
        }
    }
}

header("Location: /cart");
exit;
?>