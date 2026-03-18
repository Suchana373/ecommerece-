<?php
$errors = [];

function validation($post)
{
    $errors = [];
    if (isset($post['email']) && empty($post['email'])) {
        $errors['email'] = 'email should be entred';
    }
    if (isset($post['password']) && empty($post['password'])) {
        $errors['password'] = 'password should be entred';
    }
    return $errors;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = validation($_POST);
    if (count($errors) > 0) {
        $_SESSION['error'] = $errors;
        $_SESSION['data'] = $_POST;
        header("location:login");
        die();
    }
    // dd($_POST);


    //check count
    $conn = db();
    $email = $_POST['email'];
    $password = $_POST['password'];
    $sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $row = $conn->query($sql);
    $userfound = false;
    if ($row->num_rows > 0) {
        $userfound = true;
    }

    if ($userfound == false) {
        $_SESSION['message'] = "user not found";
        $_SESSION['data'] = $_POST;
        header("location:/login");
        die();
    }
    //    $_SESSION['user']['role'] !== 'admin'

    $user = $row->fetch_assoc();
    $_SESSION['user'] = $user;   
    
        if ($user['role'] === 'super_admin') {
            header('location: /superadmin_dashboard'); 
            exit;
        } elseif ($user['role'] === 'admin') {
            header('location: /dashboard');       // normal admin dashboard
            exit;
        } else {

            header('location: /home');            // normal user home
            exit;
        }
    // if ($user['role'] === 'admin') {
    //     header("location:/dashboard");
    // } else if()
    // else {
    //     header("location:/home");
    // }
    // die();

   
}
