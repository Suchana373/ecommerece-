<?php include('./views/partials/header.php') ?>

<?php
$message = $_SESSION['success_msg'] ?? null;
$errors = $_SESSION['error'] ?? [];
$data   = $_SESSION['data'] ?? [];


if (empty($_GET['id'])) {
    echo "id is not found";
    header('location: /list');
    die();
}

$id = $_GET['id'];
$conn = $db->conn;

$sql = "SELECT * FROM users WHERE id = $id LIMIT 1";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    echo "user not found";
    header("location: /list");
    die();
}

$row = $result->fetch_assoc();

?>

<div class="container">
    <div class="box">
        <form action="/update?id=<?= $id ?>" method="post">
            <?php if (isset($message)) { ?>
                <p style="color:green"><?= $message ?></p>
            <?php } ?>

            <h2>Edit</h2>

            <div class="divname">
                <label for="name">name</label>
                <input type="text" name="name" placeholder="Enter your name" value="<?= $row['name'] ?? '' ?>"> <!-- to keep same data data basi rakhni -->

                <?php if (isset($errors['name'])) { ?>
                    <p style="color:red"><?= $errors['name'] ?></p>
                <?php } ?>
                <br>
                <br>

                <div class="email">
                    <label for="text">E-mail</label>
                    <input type="text" name="email" placeholder="ENTER YOUR E-mail" value="<?= $row['email'] ?? '' ?>">
                    <br>
                </div> <?php if (isset($errors['email'])) { ?>
                    <p style="color :red"><?= $errors['email'] ?></p>
                <?php } ?>
            
                <br>
                <label for = "address">Address</label>
                <input type = "text" name = "address" placeholder="Enter Your address" value="="<?= $row['address'] ?? ''
                ?>">


                <label for="phonenumber">Phone-Number</label>
                <input type="text" name="phonenumber" placeholder="Enter YOUR PHONE-NUMBER" value="<?= $row['phonenumber'] ?? '' ?> ">

                <?php if (isset($errors['phonenumber'])) { ?>
                    <p style="color :red"><?= $errors['phonenumber'] ?></p>
                <?php } ?>
                <br>
                <br>

                <div class="button">
                    <button type="submit">Update</button>
                </div>

        </form>
    </div>

</div>
</div>
<?php include('./views/partials/footer.php') ?>