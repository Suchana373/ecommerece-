<?php

$errors = [];
$id = $_GET['id'];

$conn = db();

function validation($post)
{
    $errors = [];
    if (empty($post['name'])) {
        $errors['name'] = "Name is required";
    }


    if (empty($post['email'])) {
        $errors['email'] = 'Email should be entered';
    }

    if (!empty($post['email'])) {
        if (!filter_var($post['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = "Invalid email format";
        }
    }
    if (empty($post['phonenumber'])) {
        $errors['phonenumber'] = "Phone number is required";
    }
    
  
    return $errors;
}

function emailCheck($email, $conn, $id)
{
    $sql = "SELECT *FROM users WHERE email='$email' AND id!=$id";
    $row = $conn->query($sql);
    return $row->num_rows > 0;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = $_POST;
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phonenumber = $_POST['phonenumber'];
   

    $errors = validation($_POST);
    if (!empty($errors)) {
        $_SESSION['error'] = $errors;
        $_SESSION['data']  = $_POST;
        header("Location: /edit?id=$id");
        exit;
    }

    $emailExist = emailCheck($email, $conn, $id);
    if ($emailExist) {
        $_SESSION['error']['email'] = "Email already exists";
        $_SESSION['data'] = $_POST;
        header("Location:/edit?id=$id");
        exit;
    }


    $data = "name='$name', email='$email', phonenumber='$phonenumber'";
    $sql = "UPDATE users SET $data WHERE id=$id";
    $conn->query($sql);

    header('location: /list');
    die();
} else {
    header("location:/list");
}



