<?php include('./views/partials/header.php') ?>
<?php
RedirectLoginUserToHomePage();



$message = $_SESSION['message'] ?? '';
$errors = $_SESSION['error'] ?? [];
$data   = $_SESSION['data'] ?? [];
 ?>

<div class="container">
<div class="box">
    <form action="/auth" method="post">
        <?php if (isset($message)) { ?>
            <p style="color:red"><?= $message ?></p>
        <?php } ?>

        <h2>Login</h2>

        <div class="name">

            <div class="email">
                <label for="text">E-mail</label>
                <input type="text" name="email" placeholder="Enter your e-mail"value="<?= $data['email'] ?? '' ?>" required>
                <br>
            </div> <?php if (isset($errors['email'])) { ?>
                <p style="color:red"><?= $errors['email'] ?></p>
            <?php } ?>
            <br>

            <br>

            <div class="pass">
                <label for="Password">Password</label>
                <input type="password" name="password" placeholder="Enter your Password" value="<?= $data['password'] ?? '' ?>" required><br>

                <?php if (isset($errors['password'])) { ?>
                    <p style="color :red"><?= $errors['password'] ?></p>
                <?php } ?>

                <br>

                <div class="button">
                    <button type="submit">login</button>
                </div>

    </form>
     <p style="margin-top: 10px;">Don't have an account? <a href="/register">Register here</a></p>
</div>

</div>
</div>
</div>




<?php include('./views/partials/footer.php') ?>