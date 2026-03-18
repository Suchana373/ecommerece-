<?php include('./views/partials/header.php'); ?>

<?php

$query = $_GET['query'] ?? '';

$stmt = $db->conn->prepare("
    SELECT p.*, u.name AS added_by
    FROM products p
    LEFT JOIN users u ON p.user_id = u.id
    WHERE p.product_name LIKE ?
");

$searchTerm = "%".$query."%";

$stmt->bind_param("s", $searchTerm);

$stmt->execute();

$result = $stmt->get_result();

$rows = $result->fetch_all(MYSQLI_ASSOC);

?>

<h2>Search Results for: <?= htmlspecialchars($query) ?></h2>

<div class="product">

<?php if (count($rows) > 0) { ?>

    <?php foreach ($rows as $row) { ?>

        <div class="card">

        <?php if (!empty($row['image'])) { ?>
            <a href="/display?id=<?= $row['id'] ?>">
                <img class="image" src="/images/<?= $row['image'] ?>" width="150">
            </a>
        <?php } ?>

        <h3>
            <a href="/display?id=<?= $row['id'] ?>">
                <?= $row['product_name'] ?>
            </a>
        </h3>

        <p>Price: <?= $row['price'] ?></p>

        </div>

    <?php } ?>

<?php } else { ?>

    <h3>No results found for "<?= htmlspecialchars($query) ?>"</h3>

<?php } ?>

</div>

<?php include('./views/partials/footer.php'); ?>