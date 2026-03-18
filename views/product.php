<?php include('./views/partials/header.php') ?>
<?php

$stmt = $db->conn->prepare("
    SELECT p.*, u.name AS added_by 
    FROM products p
    LEFT JOIN users u ON p.user_id = u.id
");
$stmt->execute();
$result = $stmt->get_result();
$rows = $result->fetch_all(MYSQLI_ASSOC);
$user = $_SESSION['user'] ?? [];
//  $user_id = $_SESSION['user']['id'];

?>
<div class="product">

    <?php foreach ($rows as $index => $row) { ?>
        <div class="card">

            <?php if (!empty($row['image'])) { ?>
                <a href="/display?id=<?= $row['id'] ?>">

                    <img class="image" src="/images/<?= ($row['image']) ?>" width="150">
                </a>

            <?php }; ?>


            <h3 class="product-title">Product Name:
                <a href="/display?id=<?= $row['id'] ?>">
                    <?= ($row['product_name']) ?>
                </a>
            </h3>

            <h4 class="product-price">Price:
                <a href="/display?id=<?= $row['id'] ?>">
                    <?= ($row['price']) ?> </a>
            </h4>

            <h4 class="product-price">
                <a href="/display?id=<?= $row['id'] ?>">
                    quantity :
                    <?= ($row['quantity']) ?> </a>
            </h4>


      
        </div>
    <?php } ?>
</div>
