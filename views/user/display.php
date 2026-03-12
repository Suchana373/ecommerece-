<?php include('./views/partials/header.php') ?>
<?php

$conn = $db->conn;

$id = $_GET['id'] ?? null;

if (!$id) {
    die("Product not found");
}

$stmt = $conn->prepare("
    SELECT p.*, u.name AS seller_name
    FROM products p
    LEFT JOIN users u ON p.user_id = u.id
    WHERE p.id = ?
");

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Product not found");
}

$row = $result->fetch_assoc();

$currentId = $row['id'];
$sellerId  = $row['user_id'];

$stmtRelated = $conn->prepare("
    SELECT * FROM products
    WHERE user_id = ?
    AND id != ?
    ORDER BY id DESC
    LIMIT 3
");

$stmtRelated->bind_param("ii", $sellerId, $currentId);
$stmtRelated->execute();
$resultRelated = $stmtRelated->get_result();
?>

<div class="post">


    <div class="wrap1">

        <?php if (!empty($row['image'])) { ?>

            <img class="single-img" src="/images/<?= ($row['image']) ?>" width="150">

        <?php }; ?>
        <div class="product">
            <h4 class="product">Product Name:

                <?= ($row['product_name']) ?></h4>
        </div>

        <div class="product">

            <h4 class="blog-author">Price:

                RS <?= ($row['price']) ?></h4>
        </div>

        <div class="product">

            <h4 class="category">Category: <?= ($row['category'] ?? '') ?></h4>
        </div>


        <h3 class="quantity">quantity
            <?= ($row['quantity']) ?></h3>


        <article>
            <h3> description:</h3>

            <?= nl2br(($row['description'] ?? '')) ?>
        </article>


        <div class="details">



            <div style="margin-top:20px;">
                <!-- <form method="POST" action="/check">

  
                    <input type="hidden" name="product_id" value="<?= $row['id'] ?>">
                    <button type="submit" class="order-btn">Order Now</button>
                </form> -->
                <br>
                <form method="POST" action="/cart">
                    <input type="hidden" name="product_id" value="<?= $row['id'] ?>">
                  
    
                    <?php if (!empty($row['quantity']) && $row['quantity'] > 0): ?>
                        <button type="submit" class="order-btn">Add to Cart</button>
                    <?php else: ?>
                        <button type="button" class="order-btn" disabled>Out of Stock</button>
                    <?php endif; ?>

                </form>

                </form>
            </div>

        </div>


    </div>
</div>

<h2 style="margin-top:30px;">Related Products</h2>



</div>