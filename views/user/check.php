<?php include('./views/partials/header.php') ?>
<?php
$errors = $_SESSION['error'] ?? [];
$data = $_SESSION['data'] ?? [];
$message = $_SESSION['success_msg'] ?? null;
$product_id = $_POST['product_id'] ?? null;



RedirectNotLoginUserToLoginPage();

?>


<div class="container">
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
            <input type="hidden" name="product_id" value="<?= $product_id?>">
           


            <label for="payment">Payment Method</label>
            <select name="payment_method" name="payment_method" id="payment" required>
                <option value="">-- Select Payment --</option>
                <option value="cash" <?= (isset($data['payment_method']) && $data['payment_method'] == 'cash') ? 'selected' : '' ?>>Cash</option>
                <option value="online" <?= (isset($data['payment_method']) && $data['payment_method'] == 'online') ? 'selected' : '' ?>>Online Payment</option>
            </select>

            <?php if (isset($errors['payment_method'])) { ?>
                <p style="color:red"><?= $errors['payment_method'] ?></p>
            <?php } ?>

            <label for="phonenumber">Phone-Number</label>
            <input type="tel" name="phone" placeholder="Enter YOUR PHONE-NUMBER" value="<?= $data['phonenumber'] ?? '' ?> " required>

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
            <label for="quantity">Quantity</label>
            <input type="number" name="quantity" id="quantity" placeholder="Enter quantity" min="1" value="<?= $data['quantity'] ?? 1 ?>" required>
            <br><br>

            <?php if (isset($errors['quantity'])) { ?>
                <p style="color:red"><?= $errors['quantity'] ?></p>
            <?php } ?>


            <br>
            <div class="button">
                <button type="submit">Place Order </button>
            </div>
        </form>
    </div>
</div>

<?php include('./views/partials/footer.php') ?>