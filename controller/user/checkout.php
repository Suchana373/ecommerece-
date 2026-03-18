<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: /check");
    exit;
}

$postData = $_POST;
//   dd($_POST);

$errors = validation($postData);
// dd($errors);
if (!empty($errors)) {

    $_SESSION['error'] = $errors;
    // dd($errors);
    $_SESSION['data'] = $postData;
    header("Location: /cart");
    exit;
}
// $request = (object)$_POST;
// dd($request->product_id);
$products = $_POST['products'] ?? [];
$user_id = $_SESSION['user']['id'] ?? null;
$product_id = $_POST['product_id'] ?? null;
// $payment_method = $_POST['payment_method'];
// if ($payment_method == 'online') {

//     // store checkout data temporarily
//     $_SESSION['checkout_data'] = $_POST;

//     // redirect to payment page
//     header("Location: /pay");
//     exit;
// }

// dd($postData);



// dd($product);

// Array
// (
//     [id] => 11
//     [user_id] => 3
//     [product_name] => dog
//     [price] => 100.00
//     [description] => very expensize
//     [quantity] => 10
//     [category] => Beauty & Health
//     [image] => Screenshot 2026-02-11 112210.png
//     [status] => available
//     [created_at] => 2026-02-26 13:58:43
//     [updated_at] => 2026-02-26 13:58:43
// )

// if (empty($product)) {
//     die("Product not available or out of stock.");
// }
// if ($quantity > $product['quantity']){
//     die("quantity is not avaible");
// }



// $product_price = $product['price'];

// $db->connect();

// $productOwnerUserId = $product['user_id'];
$loggedInUserId = $user_id;
$total_amount = 0;

//
//total_amount
//order_details

foreach ($products as $product) {
    $total_amount += $product['total_amount'];
}

//   dd($total_amount);
$data = [
    // 'user_id' => $productOwnerUserId, //product owner
    'orderBy_id' => $loggedInUserId,
    //  'product_id' => $product_id,//order user
    'name' => $_POST['name'],
    'email' => $_POST['email'],
    'phone' => $_POST['phone'],
    'address' => $_POST['address'],
    'payment_method' => $_POST['payment_method'],
    'status' => 'pending',
    'total_amount' => $total_amount
];
// dd($data);



// dd($db);
// get the last inserted order
$result = $db->insert('orders', $data);

// if (empty($result)) {
//     echo 'error:' . mysqli_error($db->conn);
//     die();
// }

$last_order_id = $db->conn->insert_id;
// $product_name=$product['product_name'];

// Start transaction
$db->conn->begin_transaction();
$stmt = $db->conn->prepare("DELETE FROM cart WHERE user_id = ?");
$stmt->bind_param("i", $loggedInUserId);
$stmt->execute();

try {
    foreach ($products as $product) {
        $order_details = [
            'user_id' => $product['product_owner_user_id'],
            'order_id' => $last_order_id,
            'product_name' => $product['product_name'],
            'product_id' => $product['product_id'],
            'quantity' => $product['quantity'],
            'price' => $product['price'],
            'subtotal' => $product['quantity'] * $product['price'],
        ];

        $insertResult = $db->insert('order_details', $order_details);
        if (!$insertResult) {
            throw new Exception("Failed to insert order details for " . $product['product_name']);
        }

        $stmt = $db->conn->prepare("
            UPDATE products 
            SET quantity = quantity - ? 
            WHERE id = ? AND quantity >= ?
        ");

        $stmt->bind_param(
            "iii",
            $product['quantity'],
            $product['product_id'],
            $product['quantity']
            
        );

        $stmt->execute();

        if ($stmt->affected_rows === 0) {
            throw new Exception("Not enough stock for " . $product['product_name']);
        }
    }

    $db->conn->commit();
    echo "Order placed successfully!";

} catch (Exception $e) {
      $db->conn->rollback();
    $_SESSION['error_msg'] = $e->getMessage();
    header("Location: /cart");
    exit;
}




$message = 'Order placed successfully!';
// die();

$_SESSION['success_msg'] = $message;
header("Location: /cart");
die();

function validation($post)
{
    $errors = [];
    if (empty($post['name'])) {
        $errors['name'] = "the name is required";
    }

    if (empty($post['email'])) {
        $errors['email'] = 'Email should be entered';
    }

    if (!empty($post['email'])) {
        if (!filter_var($post['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = "Invalid email format";
        }
    }

    if (isset($post['payment_method']) && empty($post['payment_method'])) {
        $errors['payment_method'] = 'payment method  should be entered';
    }

    if (!is_numeric($post['phone'])) {
        $errors['phone'] = "Phone number must be digits only";
    }
    if (empty($post['address'])) {
        $errors['address'] = "address is required";
    }




    return $errors;
}
