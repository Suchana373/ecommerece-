<?php

$conn = db();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = ($_POST['order_id']); 
    $status=$_POST['status'];
    
     $sql = "UPDATE orders SET status='$status' WHERE id=$order_id";

    if ($conn->query($sql)) {
        echo "success";
    } else {
        echo "error: " . $conn->error;
    }
}






?>