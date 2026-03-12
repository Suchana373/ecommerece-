  <?php  include './views/admin/superadmin_dashboard.php';?>
<?php
RedirectNotLoginUserToLoginPage();

$stmt = $db->conn->prepare("
    SELECT p.*, u.name AS added_by 
    FROM products p
    LEFT JOIN users u ON p.user_id = u.id
");
$stmt->execute();
$result = $stmt->get_result();
$rows = $result->fetch_all(MYSQLI_ASSOC);



?>
<br>

<h1>My Products</h1>
<br>
<table class="table">
    <tr>
        <th>S.N</th>
        <th>Name</th>
        <th>Price</th>
        <th>Quantity</th>
        <th>category</th>
        <th>desciption</th>
        <th>Image</th>
        <th>Action</th>
    </tr>
    <?php foreach ($rows as $index => $row) { ?>
        <tr>
            <td><?= ++$index ?></td>
            <td><?= $row['product_name'] ?></td>
            <td>Rs. <?= $row['price'] ?></td>
            <td><?= $row['quantity'] ?></td>
            <td><?= $row['category'] ?></td>
            <td><?= $row['description'] ?></td>
            <td> <img src="/images/<?= $row['image'] ?>" width="70"></td>

            <th>
                <button class='edit-btn'>
                    <a href="/admin_edit?id=<?= $row['id'] ?>">Edit</a>
                </button>

                </button>
                <button class="del-btn">
                    <a href="/admindelete?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to delete this item?');">Delete
                    </a>
                </button>
            </th>
        </tr>
    <?php } ?>
</table>
<br>
<br>

