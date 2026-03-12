<?php


$errors = [];
$id = $_GET['id'];

$conn = db();
function validation($post)
{
    $errors = [];
    if (empty($post['product_name'])) {
        $errors['product_name'] = "Name is required";
    }


    if (empty($post['price'])) {
        $errors['price'] = 'Email should be entered';
    }

    if (empty($post['image']['name'])) {
        $errors['image'] = "file is required";
    }

    return $errors;
}



if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $data = $_POST;
    //  dd($_P);
    $product_name = $_POST['product_name'];
    $price = $_POST['price'];
    $fileName = $_FILES['image']['name'];

    $postData = array_merge($_POST, array('image' => $_FILES['image']));

    $errors = validation($postData);
    
    if (!empty($errors)) {
        $_SESSION['error'] = $errors;
        $_SESSION['data']  = $_POST;
        header("Location: /admin_edit?id=$id");
        exit;
    }

    

    $uploadDir = __DIR__ . "/../../images/"; // __DIR__ = root of current file
    $fileName = $_FILES['image']['name'];
    fileUpload('image',  $uploadDir);
   


    $data = " product_name ='$productname', price='$price', image='$fileName'";
    $sql = "UPDATE products SET $data WHERE id=$id";
    $conn->query($sql);
    // dd($data);

    header('location: /product_list');
    die();
} else {
    header("location:/product_list");
}
