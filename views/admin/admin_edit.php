<?php include './views/admin/admin-header.php';
?>
<?php


$message = $_SESSION['success_msg'] ?? null;
$errors = $_SESSION['error'] ?? [];
$data   = $_SESSION['data'] ?? [];


if (empty($_GET['id'])) {
    echo "id is not found";
    header('location: /product_list');
    die();
}
$id = $_GET['id'];
$conn = $db->conn;

$sql = "SELECT * FROM products WHERE id = $id LIMIT 1";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    header("location: /product_list");
    die();
}
$row = $result->fetch_assoc();

?>
<br>


<div class="container">
    <div class="box">
        <form action="/admin_update?id=<?= $id ?>" method="POST" enctype="multipart/form-data">
            <?php if (isset($message)) { ?>
                <p style="color:green"><?= $message ?></p>
            <?php } ?>

            <h2>Edit</h2>


            <div class="edit">
                <label for="productname">product name</label>
                <input type="text" name="product_name" placeholder="Enter your name" value="<?= $row['product_name'] ?? '' ?>"> <!-- to keep same data data basi rakhni -->

                <?php if (isset($errors['product_name'])) { ?>
                    <p style="color:red"><?= $errors['product_name'] ?></p>
                <?php } ?>
                <br>
                <br>

                <div class="edit">
                    <label for="text">price</label>
                    <input type="text" name="price" placeholder="Enter your  price" value="<?= $row['price'] ?? '' ?>">
                    <br>
                </div> <?php if (isset($errors['price'])) { ?>
                    <p style="color :red"><?= $errors['price'] ?></p>
                <?php } ?>
                <br>
                <div class="upload">
                    <label for="file">old file:</label>
                    <br>
                    <img src="/images/<?= $row['image'] ?>" width="90">
                </div>
                <div class="upload">
                    <label for="file">File name:</label>
                    <input type="file" name="image">
                    <?php if (isset($errors['image'])) { ?>
                        <p style="color:red"><?= $errors['image'] ?> </P>

                    <?php } ?>
                    <br>
                    <br>
                </div>
                <div class="button">
                </div>
                <button type="submit">Update</button>

        </form>




    </div>
</div>