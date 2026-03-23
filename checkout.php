<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once "config.php";

/* ===== CHECK CART ===== */
if((!isset($_SESSION['cart']) || empty($_SESSION['cart'])) && 
   (!isset($_SESSION['buy_now']) || empty($_SESSION['buy_now']))){
    header("location: cart.php");
    exit;
}

/* ===== CALCULATE TOTAL ===== */
$cart_total = 0;

if(isset($_GET['type']) && $_GET['type'] == "buy" && isset($_SESSION['buy_now'])){

    $item = $_SESSION['buy_now'];
    $cart_total = (float)$item['price'] * (int)$item['quantity'];

} elseif(isset($_SESSION['cart']) && !empty($_SESSION['cart'])){

    foreach($_SESSION['cart'] as $item){
        $cart_total += (float)$item['price'] * (int)$item['quantity'];
    }
}

$_SESSION['total_amount'] = $cart_total;
?>

<!DOCTYPE html>
<html>
<head>
<title>Checkout</title>
<link rel="stylesheet" href="checkout.css?v=<?php echo time(); ?>">
</head>
<body>

<div class="checkout-wrapper">

    <!-- Order Summary Card -->
    <div class="order-card">
        <h2>Order Summary</h2>

        <?php
        if(isset($_GET['type']) && $_GET['type'] == "buy" && isset($_SESSION['buy_now'])){

            $item = $_SESSION['buy_now'];
        ?>
            <div class="item">
                <div class="item-left">
                    <img src="images/<?php echo htmlspecialchars($item['image']); ?>" 
                         onerror="this.src='images/default.png'" 
                         class="cart-img">
                    <div>
                        <h4><?php echo htmlspecialchars($item['name']); ?></h4>
                        <p>Qty: <?php echo $item['quantity']; ?></p>
                    </div>
                </div>
                <span>₹ <?php echo number_format((float)$item['price'] * (int)$item['quantity'],2); ?></span>
            </div>
        <?php

        } else {

            foreach($_SESSION['cart'] as $item){
        ?>
                <div class="item">
                    <div class="item-left">
                        <img src="images/<?php echo htmlspecialchars($item['image']); ?>" 
                             onerror="this.src='images/default.png'" 
                             class="cart-img">
                        <div>
                            <h4><?php echo htmlspecialchars($item['name']); ?></h4>
                            <p>Qty: <?php echo $item['quantity']; ?></p>
                        </div>
                    </div>
                    <span>₹ <?php echo number_format((float)$item['price'] * (int)$item['quantity'],2); ?></span>
                </div>
        <?php
            }
        }
        ?>

        <div class="total">
           All Taxes Are Included 
            Total: ₹ <?php echo number_format((float)$cart_total,2); ?>
        </div>
    </div>

    <!-- Billing Card -->
    <div class="billing-card">
        <h2>Billing Details</h2>

        <form id="checkout-form">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="text" name="contact" placeholder="Phone Number" required>
            <textarea name="address" placeholder="Delivery Address" required></textarea>

            <button type="submit">
                Pay ₹ <?php echo number_format((float)$cart_total,2); ?>
            </button>
            <a href="cart.php">Back to Products</a>
        </form>
    </div>

</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<script>
document.getElementById("checkout-form").addEventListener("submit", function(e){
    e.preventDefault();

    var formData = new FormData(this);

    fetch("create_order.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(data => {

        if(data.status === "success"){

            var options = {
                "key": data.key,
                "amount": data.amount,
                "currency": "INR",
                "name": "Pharmacy",
                "order_id": data.order_id,
                "handler": function (response){
                    window.location = "payment_success.php?payment_id=" + response.razorpay_payment_id +
                                      "&order_id=" + response.razorpay_order_id +
                                      "&signature=" + response.razorpay_signature;
                }
            };

            var rzp = new Razorpay(options);
            rzp.open();

        } else {
            alert("Order Error: " + data.message);
        }
    });
});
</script>

</body>
</html>
