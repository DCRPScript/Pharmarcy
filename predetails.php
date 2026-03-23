<?php
session_start();
require_once "config.php";

if(!isset($_GET['id'])){
    echo "No product selected.";
    exit();
}

$id = intval($_GET['id']);

$sql = "SELECT * FROM products WHERE id = ?";
$stmt = mysqli_prepare($link, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if(mysqli_num_rows($result) == 1){
    $row = mysqli_fetch_assoc($result);
} else {
    echo "Product not found.";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo htmlspecialchars($row['name']); ?> - Details</title>
    <link rel="stylesheet" href="predetails.css">
</head>
<body>

<div class="container">

    <div class="product-box">

        <div class="product-image">
            <img src="images/<?php echo htmlspecialchars($row['image']); ?>" alt="Product Image">
        </div>

        <div class="product-info">
            <h1><?php echo htmlspecialchars($row['name']); ?></h1>
            <p class="category">Category: <?php echo htmlspecialchars($row['category']); ?></p>
            
            <p class="price">₹ <?php echo htmlspecialchars($row['price']); ?></p>

            <p class="description">
                <?php echo htmlspecialchars($row['description']); ?>
            </p>

            <div class="details">
                <p><strong>Manufacturer:</strong> <?php echo htmlspecialchars($row['manufacturer']); ?></p>
                <p><strong>Stock:</strong> <?php echo htmlspecialchars($row['stock']); ?></p>
                <p><strong>Expiry:</strong> <?php echo htmlspecialchars($row['expiry']); ?></p>
            </div>

            <div class="actions">
                <!-- Same cart system as shop -->
                <a href="shop.php?add=<?php echo $row['id']; ?>" class="buy-btn">Add to Cart</a>
                <a href="buy.php?id=<?php echo $row['id']; ?>" class="cart-btn">Buy Now</a>
                <button class="back-btn" onclick="history.back()">Go Back</button>
            </div>

        </div>

    </div>

</div>

</body>
</html>