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


<main>
    <h2>Hello, <?= $user['name'] ?? 'visitor' ?>!</h2>

    <div class="content">
        <img src="https://media.wired.com/photos/5c9040ee4950d24718d6da99/3:2/w_2560%2Cc_limit/shoppingcart-1066110386.jpg" class="hero-img">
        <div class="text-overlay">

        
            <h1>Let Exchange.</h1>
            <p>Stay informed. Build better content.</p>
            <form action="./about" method="GET">
                <button class="primary-btn">Get Started</button>
            </form>
        </div>
    </div>

</main>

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


<?php include('./views/partials/footer.php') ?>
