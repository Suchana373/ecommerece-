<?php include('./views/partials/header.php') ?>
<?php if (isset($_SESSION['error_msg'])): ?>
    <p style="color:red;">
        <?= $_SESSION['error_msg'] ?>
    </p>
    <?php unset($_SESSION['error_msg']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['success_msg'])): ?>
    <p style="color:green;">
        <?= $_SESSION['success_msg'] ?>
    </p>
    <?php unset($_SESSION['success_msg']); ?>
<?php endif; ?>

<?php

RedirectNotLoginUserToLoginPage();
$user_id = $_SESSION['user']['id'];
$errors = $_SESSION['error'] ?? [];
$data = $_SESSION['data'] ?? [];
$message = $_SESSION['success_msg'] ?? null;


// Only process Add to Cart if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'] ?? 1;

    // Check if product already in cart
    $stmt = $db->conn->prepare("SELECT id, quantity FROM cart WHERE user_id=? AND product_id=?");
    $stmt->bind_param("ii", $user_id, $product_id);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows > 0) {
        // Update quantity
        $row = $res->fetch_assoc();
        $newQty = $row['quantity'] + $quantity;
        $stmt = $db->conn->prepare("UPDATE cart SET quantity=? WHERE id=?");
        $stmt->bind_param("ii", $newQty, $row['id']);
        $stmt->execute();
    } else {
        // Insert new cart item
        $stmt = $db->conn->prepare("INSERT INTO cart(user_id, product_id, quantity) VALUES (?, ?, ?)");
        $stmt->bind_param("iii", $user_id, $product_id, $quantity);
        $stmt->execute();
    }

    // Redirect to avoid resubmission
    header("Location: /cart");
    exit;
}

// Fetch cart items
$stmt = $db->conn->prepare("
    SELECT 
    p.id AS product_id,
    c.id AS cart_id,
    c.user_id,   -- ADD THIS
    p.product_name,
    p.price,
    c.quantity,
    (p.price * c.quantity) AS total_amount
FROM cart c
JOIN products p ON c.product_id = p.id
WHERE c.user_id = ?
ORDER BY c.id DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$rows = $result->fetch_all(MYSQLI_ASSOC);

$cartTotal = 0;
$quantityTotal = 0;
$price = 0;

?>

<h1>My Cart</h1>
<div class="container">


    <table class="table">
        <tr>
            <th>S.N</th>
            <th>Product Name</th>
            <th>Quantity</th>
            <th>Price</th>
            <th>Total</th>
            <th>Action</th>

        </tr>

        <?php if (!empty($rows)): ?>
            <?php foreach ($rows as $index => $row):

                $cartTotal = $cartTotal + $row['total_amount'];
                $quantityTotal = $quantityTotal + $row['quantity'];
                $price = $price + $row['price'] ?>

                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= $row['product_name'] ?></td>


                    <td>
                        <form action="/cart_update" method="POST" style="display:flex; gap:5px; align-items:center;">
                            <input type="hidden" name="cart_id" value="<?= $row['cart_id'] ?>">

                            <input type="number" name="quantity" value="<?= $row['quantity'] ?>" min="1" style="width:50px; text-align:center;">
                            <button type="submit">Update</button>
                        </form>
                    </td>

                    <!-- <?= $row['quantity'] ?></td>
                     -->
                    <td>Rs <?= $row['price'] ?></td>
                    <td>Rs <?= $row['total_amount'] ?></td>
                    <td>
                        <button class="del-btn">
                            <a href="/cart_delete?id=<?= $row['cart_id'] ?>" onclick="return confirm('Are you sure you want to delete this item?');">Delete
                            </a>
                        </button>
                    </td>

                </tr>
            <?php endforeach; ?>
            <tr>
                <td colspan="2">total</td>
                <td> <?= $quantityTotal ?></td>
                <td>Rs<?= $price ?></td>
                <td colspan="2"> Rs<?= $cartTotal ?></td>
            </tr>
        <?php else: ?>

        <?php endif; ?>
    </table>
    <div class="cart-wrapper">
        <div class="box">

            <form action="/checkout" method="POST">
                <?php if (isset($message)) { ?>
                    <p style="color:green"><?= $message ?></p>
                <?php } ?>

                <h1>Checkout</h1>
                <label for="name">Name</label>
                <input type="text" name="name" placeholder="ENTER YOUR NAME" value="<?= $data['name'] ?? '' ?>" required>

                <?php if (isset($errors['name'])) { ?>
                    <p style="color :red"><?= $errors['name'] ?></p>
                <?php } ?>


                <label for="email">E-mail</label>
                <input type="text" name="email" placeholder="ENTER YOUR E-MAIL" value="<?= $data['email'] ?? '' ?>" required>


                <?php if (isset($errors['email'])) { ?>
                    <p style="color :red"><?= $errors['email'] ?></p>
                <?php } ?>

                <?php foreach ($rows as $index => $row):
                    // dd($row) 
                ?>
                    <input type="hidden" name="products[<?= $index ?>][product_id]" value="<?= $row['product_id'] ?>">
                    <input type="hidden" name="products[<?= $index ?>][product_name]" value="<?= $row['product_name'] ?>">
                    <input type="hidden" name="products[<?= $index ?>][price]" value="<?= $row['price'] ?>">
                    <input type="hidden" name="products[<?= $index ?>][total_amount]" value="<?= $row['total_amount'] ?>">
                    <input type="hidden" name="products[<?= $index ?>][product_owner_user_id]" value="<?= $row['user_id'] ?>">
                    <input type="hidden" name="products[<?= $index ?>][quantity]" value="<?= $row['quantity'] ?>">
                <?php endforeach; ?>



                <label for="payment">Payment Method</label>
                <select name="payment_method" name="payment_method" id="payment" required>
                    <option value="">-- Select Payment --</option>
                    <option value="">-- Select Payment --</option>
                    <option value="cash" <?= (isset($data['payment_method']) && $data['payment_method'] == 'cash') ? 'selected' : '' ?>>Cash</option>
                    <option value="esewa" <?= (isset($data['payment_method']) && $data['payment_method'] == 'esewa') ? 'selected' : '' ?>>eSewa</option>
                    <option value="khalti" <?= (isset($data['payment_method']) && $data['payment_method'] == 'khalti') ? 'selected' : '' ?>>Khalti</option>
                </select>

                <?php if (isset($errors['payment_method'])) { ?>
                    <p style="color:red"><?= $errors['payment_method'] ?></p>
                <?php } ?>

                <label for="phonenumber">Phone-Number</label>
                <input type="tel" name="phone" placeholder="Enter YOUR PHONE-NUMBER" value="<?= $data['phone'] ?? '' ?> " required>

                <?php if (isset($errors['phone'])) { ?>
                    <p style="color :red"><?= $errors['phone'] ?></p>
                <?php } ?>
                <br>
                <label for="address">Address</Address> </label>
                <input type="address" name="address" placeholder="ENTER YOUR address" value="<?= $data['address'] ?? '' ?>" required>
                <br>
                <br>

                <?php if (isset($errors['address'])) { ?>
                    <p style="color :red"><?= $errors['address'] ?></p>
                <?php } ?>

                <br>
                <div class="button">


                    <button type="submit">Place Order </button>
                </div>
            </form>
        </div>
    </div>
</div>
</div>


<?php
$errors = $_SESSION['error'] ?? [];
$data = $_SESSION['data'] ?? [];
$message = $_SESSION['success_msg'] ?? null;
$product_id = $_POST['product_id'] ?? null;



RedirectNotLoginUserToLoginPage();

?>







<?php include('./views/partials/footer.php') ?>