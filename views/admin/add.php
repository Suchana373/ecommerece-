  <?php  include './views/admin/superadmin_dashboard.php';
 


$message = $_SESSION['success_msg'] ?? null;
$errors = $_SESSION['error'] ?? [];
$data = $_SESSION['data'] ?? [];

?>



<?php if ($message): ?>
    <p style="color: green;"><?= $message ?></p>
<?php endif; ?>
<br>
<br>
<form action="/post" method="post" enctype="multipart/form-data">
    <div class="add1">
        <div class="add">

            <h2>Add Product</h2>

            <label>Product Name</label>
            <input type="text" name="product_name" value="<?= $data['product_name'] ?? '' ?>">
            <?php if (isset($errors['product_name'])) { ?>
                <p style="color:red"><?= $errors['product_name'] ?></p>
            <?php } ?>
            <br>
           

            <label>Price</label>
            <input type="text" name="price" value="<?= $data['price'] ?? '' ?>">
            <?php if (isset($errors['price'])) { ?>
                <p style="color:red"><?= $errors['price'] ?></p>
            <?php }; ?>
            <br><br>
            <label>Details</label>
            <textarea name="description"><?= $data['description'] ?? '' ?></textarea>
            <?php if (isset($errors['description'])) { ?>
                <p style="color:red"><?= $errors['description'] ?></p>
            <?php } ?>
            <br>
            <br>

            <label>Image</label>
            <input type="file" name="image">
            <?php if (isset($errors['image'])): ?>
                <p style="color:red"><?= $errors['image'] ?></p>
            <?php endif; ?>

            <label>Quantity</label>
            <input type="number" name="quantity" min="1" value="<?= $data['quantity'] ?? 1 ?>">
            <br>
            <br>
            <label for="category">Category</label>
            <select name="category" required>
                <option value="">-- Select Category --</option>
                <option value="Automobiles" <?= (isset($data['category']) && $data['category'] == 'Automobiles') ? 'selected' : '' ?>>Automobiles</option>
                <option value="Beauty & Health" <?= (isset($data['category']) && $data['category'] == 'Beauty & Health') ? 'selected' : '' ?>>Beauty & Health</option>
                <option value="Electronics" <?= (isset($data['category']) && $data['category'] == 'Electronics') ? 'selected' : '' ?>>Electronics</option>
                <option value="Mobile Phones" <?= (isset($data['category']) && $data['category'] == 'Mobile Phones') ? 'selected' : '' ?>>Mobile Phones</option>
            </select>
            <br>
            <br>
            <br>
            <button type="submit">Add Product</button>
        </div>
</form>
</div>
<br>
<br>

