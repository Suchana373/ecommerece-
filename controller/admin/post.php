<?php
$user_id = $_SESSION['user']['id'] ?? null;
$conn = db();
function validate($post)
{
    $errors = [];

    if (empty($post['product_name'])) {
        $errors['product_name'] = "Product name is required";
    }
    if (empty($post['price'])) {
        $errors['price'] = "Price is required";
    }
    if (empty($post['description'])) {
        $errors['description'] = "Details are required";
    }
    if (empty($post['quantity'])) {
        $errors['quantity'] = "quantity are required";
    }

    if (empty($post['category'])) {
        $errors['category'] = "categoryare required";
    }
    if (empty($_FILES['image']['name'])) {
        $errors['image'] = "Image is required";
    }


    return $errors;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = validate($_POST);


    if (!empty($errors)) {
        $_SESSION['error'] = $errors;
        $_SESSION['data'] = $_POST;
        header("Location: /add");
        exit;
    }
   

    $uploadDir = __DIR__ . "/../../images/";
    $fileName = $_FILES['image']['name'];
    $upload = fileUpload('image',  $uploadDir);
  


    if (!$upload) {
        $errors['image'] = 'File is upload failed';
        $_SESSION['error'] = $errors;
        $_SESSION['data']  = $_POST;
        header("Location: /add");
        exit;
    }


    $data = [
        'product_name' => $_POST['product_name'],
        'price' => $_POST['price'],
        'description' => $_POST['description'],
        'quantity' => $_POST['quantity'],
        'category' => $_POST['category'],
        'image' => $fileName,
        'status' => 'available',
        'user_id' => (int)$user_id
    ];
 //dd($data);


    $result =    $db->insert('products', $data);
    if (!$result) {
        echo 'error:' . mysqli_error($db->conn);
        die();
    } // Assuming your DB class has insert method

    $_SESSION['success_msg'] = "Product added successfully";
    header("Location: /home");
    die();
}
