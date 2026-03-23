<?php
session_start();
require_once "config.php";

if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

if(isset($_GET['add'])){
    $id = intval($_GET['add']);

    $stmt = mysqli_prepare($link, "SELECT id, name, price, image FROM products WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if($product = mysqli_fetch_assoc($result)){
        if(isset($_SESSION['cart'][$id])){
            $_SESSION['cart'][$id]['quantity']++;
        } else {
            $_SESSION['cart'][$id] = [
                "name"=>$product['name'],
                "price"=>$product['price'],
                "image"=>$product['image'],
                "quantity"=>1
            ];
        }
    }

    header("Location: shop.php");
    exit();
}

$cart_count = 0;
foreach($_SESSION['cart'] as $item){
    $cart_count += $item['quantity'];
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Pharmacy Shop</title>
<link rel="stylesheet" href="shop.css?v=<?php echo time(); ?>">
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
    <h2>💊 Pharmacy</h2>
    <div class="nav-links">
        <a href="<?php 
        echo ($_SESSION['role'] == 'staff') ? 'staff.php' : 'welcome2.php'; ?>">Home</a>
        <a href="history.php">Orders</a>
        <a href="cart.php">Cart (<?php echo $cart_count; ?>)</a>
         <a href="logout.php">Logout</a>
    </div>
</div>

<!-- HERO BANNER -->
<section class="hero">
    <h1>Special 20% OFF On All Medicines 💊</h1>
    <p>Limited time offer – Shop Now & Stay Healthy</p>

</section>

<!-- PROMOTION FEATURES -->
<section class="features">
    <div class="feature-box">
        <h3>🚚 Free Delivery</h3>
        <p>On Orders Above ₹500</p>
    </div>
    <div class="feature-box">
        <h3>✔ Genuine Products</h3>
        <p>100% Verified Medicines</p>
    </div>
    <div class="feature-box">
        <h3>⚡ Fast Support</h3>
        <p>24/7 Customer Assistance</p>
    </div>
</section>

<!-- PRODUCTS -->
<section class="products" id="products">

<?php
$result = mysqli_query($link,"SELECT * FROM products");
while($row = mysqli_fetch_assoc($result)){
?>

<div class="product-card">
    <img src="images/<?php echo htmlspecialchars($row['image']); ?>">
    <h3><?php echo htmlspecialchars($row['name']); ?></h3>
    <p class="price">₹ <?php echo htmlspecialchars($row['price']); ?></p>

    <div class="btn-group">
        <a href="shop.php?add=<?php echo $row['id']; ?>" class="btn cart">Add</a>
        <a href="buy.php?id=<?php echo $row['id']; ?>" class="btn buy">Buy</a>
        <a href="predetails.php?id=<?php echo $row['id']; ?>" class="btn details">Details</a>
    </div>
</div>

<?php } ?>

</section>

<!-- FOOTER -->
<footer>
    <div class="footer-content">
        <div>
            <h3>💊 Pharmacy</h3>
            <p>Your trusted online medical store.</p>
        </div>

        <div>
            <h4>Quick Links</h4>
            <p><a href="welcome.php">Home</a></p>
            <p><a href="cart.php">Cart</a></p>
        </div>

        <div>
            <h4>Contact</h4>
            <p>Email: support@pharmacy.com</p>
            <p>Phone: +91 9876543210</p>
        </div>
    </div>

    <div class="footer-bottom">
        © <?php echo date("Y"); ?> Pharmacy. All rights reserved.
    </div>
</footer>

</body>
</html>
