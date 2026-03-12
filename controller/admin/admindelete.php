<?php
// RedirectNotLoginUserToLoginPage();

$id = $_GET['id'];
if (empty($id)) {
  echo "id is not found";
  die();
}

db();
$conn = db();
if ($conn->connect_error) {
  die("connection failed " . $conn->connect_error);
}

$sql = "DELETE FROM products WHERE id =$id";

if ($conn->query($sql) === TRUE) {

  echo "Record deleted successfully";
} else {
  echo "Error deleting record: " . $conn->error;
}
if (isset($_GET['id'])) {
  header('location: /product_list');
  die();
}