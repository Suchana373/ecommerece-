<?php include('./views/partials/header.php') ?>
<?php
$errors = $_SESSION['error'] ?? [];
$data = $_SESSION['data'] ?? [];
$message = $_SESSION['success_msg'] ?? null;
?>


<div class="container">
    <div class="box">
        <form action="/user/submit" method="POST">
            <?php if (isset($message)) { ?>
                <p style="color:green"><?= $message ?></p>
            <?php } ?>

            <h2>CREATE ACCOUNT</h2>
            <label for="name">Name</label>
            <input type="text" name="name" placeholder="ENTER YOUR NAME" value="<?= $data['name'] ?? '' ?>" required >

            <?php if (isset($errors['name'])) { ?>
                <p style="color :red"><?= $errors['name'] ?></p>
            <?php } ?>

            <label for="email">E-mail</label>
            <input type="text" name="email" placeholder="ENTER YOUR E-MAIL" value="<?= $data['email'] ?? '' ?>" required>


            <?php if (isset($errors['email'])) { ?>
                <p style="color :red"><?= $errors['email'] ?></p>
            <?php } ?>
            <label for="password">Password </label>
            <input type="password" name="password" placeholder="ENTER YOUR PASSWORD" value="<?= $data['password'] ?? '' ?>" required>

            <?php if (isset($errors['password'])) { ?>
                <p style="color :red"><?= $errors['password'] ?></p>
            <?php } ?>
            <label for="phonenumber">Phone-Number</label>
            <input type="tel" name="phonenumber" placeholder="Enter YOUR PHONE-NUMBER" value="<?= $data['phonenumber'] ?? '' ?> " required>

            <?php if (isset($errors['phonenumber'])) { ?>
                <p style="color :red"><?= $errors['phonenumber'] ?></p>
            <?php } ?>
            <br>
             <label for="address">Address</Address> </label>
            <input type="address" name="address" placeholder="ENTER YOUR address" value="<?= $data['address'] ?? '' ?>" required>
            <br>
            <br>

            <?php if (isset($errors['address'])) { ?>
                <p style="color :red"><?= $errors['address'] ?></p>
            <?php } ?>
            <label>Gender:</label><br>

            <input type="radio" name="gender" value="Male"
                <?= (($data['gender'] ?? '') == 'Male') ? 'checked' : '' ?>> Male

            <input type="radio" name="gender" value="Female"
                <?= (($data['gender'] ?? '') == 'Female') ? 'checked' : '' ?>> Female

            <?php if (isset($errors['gender'])) { ?>
                <p style="color:red"><?= $errors['gender'] ?></p>
            <?php } ?>

            <br>

            <label for="role">Role:</label>
            <select name="role" required>
                <option value="">--Select Role--</option>

                <option value="admin"
                    <?= (($data['role'] ?? '') == 'admin') ? 'selected' : '' ?>>
                    Admin
                </option>

                <option value="user"
                    <?= (($data['role'] ?? '') == 'user') ? 'selected' : '' ?>>
                    User
                </option>
            </select>

            <?php if (isset($errors['role'])) { ?>
                <p style="color:red"><?= $errors['role'] ?></p>
            <?php } ?>


            <br>
            <br>
            <div class="button">
                <button type="submit"> CREATE-Account</button>
            </div>
        </form>
    </div>
</div>

<?php include('./views/partials/footer.php') ?>