<?php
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


    if (isset($post['password']) && empty($post['password'])) {
        $errors['password'] = 'password should be entered';
    }

    if (isset($post['password']) && !empty($post['password'])) {
        if (strlen($post['password']) <= 4) { //password ko yeti ota chayenxa wala
            $errors['password'] = "password should be 8 letter";
        }
    }
    if (empty($post['phonenumber'])) {
        $errors['phonenumber'] = "Phone number is required";
    }

    if (!is_numeric($post['phonenumber'])) {
        $errors['phonenumber'] = "Phone number must be digits only";
    }
    if (empty($post['address'])) {
        $errors['address'] = "address is required";
    }
    if (empty($post['gender'])) {
        $errors['gender'] = "Gender must be selected";
    }

    if (empty($post['role']) || !in_array($post['role'], ['admin', 'author', 'user'])) {
        $errors['role'] = "Valid role must be selected";
    }

    return $errors;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $postData = $_POST;
    $errors = validation($postData);

    if (!empty($errors)) {
        $_SESSION['error'] = $errors;
        $_SESSION['data'] = $postData;
        header("Location: /register");
        exit;
    }

    $db->connect();
    $data = [
        'name' => $_POST['name'],
        'password' => $_POST['password'],
        'email' => $_POST['email'],
        'phonenumber' => $_POST['phonenumber'],
        'gender' => $_POST['gender'],
        'address'=> $_POST['address'],
        'role' => $_POST['role']

    ];


    //  $db->insert('users', $data);
    $result =    $db->insert('users', $data);
    if (!$result) {
        echo 'errore:' . mysqli_error($db->conn);
        die();
    }
    $message = 'User created';

    $_SESSION['success_msg'] = $message;
    header("Location: /register");
    die();
}
