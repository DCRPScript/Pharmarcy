<?php
session_start();
require_once "config.php";

if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

// Increase quantity
if(isset($_GET['increase'])){
    $id = $_GET['increase'];
    $_SESSION['cart'][$id]['quantity'] += 1;
}

// Decrease quantity
if(isset($_GET['decrease'])){
    $id = $_GET['decrease'];
    if($_SESSION['cart'][$id]['quantity'] > 1){
        $_SESSION['cart'][$id]['quantity'] -= 1;
    }
}

// Remove item
if(isset($_GET['remove'])){
    $id = $_GET['remove'];
    unset($_SESSION['cart'][$id]);
}

$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>Your Cart</title>
<link rel="stylesheet" href="cart.css?v=<?php echo time(); ?>">
</head>
<body>

<h2 class="title">🛒 Your Shopping Cart</h2>

<div class="cart-container">

<?php if(empty($_SESSION['cart'])){ ?>
    <p class="empty">Your cart is empty.</p>
<?php } else { ?>

<?php foreach($_SESSION['cart'] as $id => $item){ 
    $subtotal = $item['price'] * $item['quantity'];
    $total += $subtotal;
?>

<div class="cart-item">
    <img src="images/<?php echo $item['image']; ?>" alt="">
    
    <div class="details">
        <h3><?php echo $item['name']; ?></h3>
        <p>Price: ₹ <?php echo $item['price']; ?></p>
        <p>Subtotal: ₹ <?php echo $subtotal; ?></p>

        <div class="qty">
            <a href="cart.php?decrease=<?php echo $id; ?>">➖</a>
            <span><?php echo $item['quantity']; ?></span>
            <a href="cart.php?increase=<?php echo $id; ?>">➕</a>
        </div>

        <a href="cart.php?remove=<?php echo $id; ?>" class="remove">Remove</a>
    </div>
</div>

<?php } ?>

<div class="total-box">
    <h3>Total: ₹ <?php echo $total; ?></h3>
    <a href="checkout.php" class="checkout">Proceed to Buy</a>
</div>

<?php } ?>

<a href="shop.php" class="back">Continue Shopping</a>

</div>

</body>
</html>
