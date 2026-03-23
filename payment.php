<?php
session_start();
require_once "config.php";

if(empty($_SESSION['cart']) && !isset($_SESSION['buy_now'])){
    header("location: cart.php");
    exit;
}

/* ================= CALCULATE TOTAL (RUPEES) ================= */

$cart_total = 0;

if(isset($_GET['type']) && $_GET['type'] == "buy" && isset($_SESSION['buy_now'])){
    $item = $_SESSION['buy_now'];
    $cart_total = $item['price'] * $item['quantity'];
} else {
    foreach($_SESSION['cart'] as $item){
        $cart_total += $item['price'] * $item['quantity'];
    }
}

/* ================= STORE TOTAL ================= */

$_SESSION['total_amount'] = $cart_total;

/* ================= RAZORPAY SETUP ================= */

require('razorpay-php/Razorpay.php');
use Razorpay\Api\Api;

$keyId = "rzp_test_SFLDcjiFFEth0X";
$keySecret = "H2gg8bn5tOBpz2I2P6v3k1xh";

$api = new Api($keyId, $keySecret);

$display_total = $_SESSION['total_amount'];   // in rupees
$razorpay_total = $display_total * 100;      // convert to paisa

$orderData = [
    'receipt'  => "order_" . rand(1000,9999),
    'amount'   => (int) $razorpay_total,
    'currency' => 'INR'
];

$razorpayOrder = $api->order->create($orderData);
$_SESSION['razorpay_order_id'] = $razorpayOrder['id'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Checkout</title>
<link rel="stylesheet" href="checkout.css?v=<?php echo time(); ?>">
</head>
<body>

<div class="checkout-container">

    <!-- PRODUCT SUMMARY -->
    <div class="product-summary">
        <?php if(isset($item)): ?>
            <img src="images/<?php echo $item['image']; ?>">
            <h3><?php echo htmlspecialchars($item['name']); ?></h3>
            <p class="price">
                ₹ <?php echo number_format($item['price'] * $item['quantity'], 2); ?>
            </p>
        <?php endif; ?>
    </div>

    <!-- BILLING FORM -->
    <div class="checkout-form">
        <h2>Billing Details</h2>

        <form>
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="text" name="contact" placeholder="Phone Number" required>
            <textarea name="address" placeholder="Delivery Address" rows="3" required></textarea>

            <div class="total-box">
                Total: ₹ <?php echo number_format($display_total, 2); ?>
            </div>

            <button id="pay-btn" class="checkout-btn">
                Pay ₹ <?php echo number_format($display_total, 2); ?>
            </button>
             <a href="cart.php">Go To Cart</a>
        </form>
    </div>

</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<script>
var options = {
    "key": "<?php echo $keyId; ?>",
    "amount": "<?php echo $razorpay_total; ?>",
    "currency": "INR",
    "name": "DPS Pharmacy",
    "order_id": "<?php echo $razorpayOrder['id']; ?>",
    "handler": function (response){
        window.location = "payment_success.php?payment_id=" + response.razorpay_payment_id;
    }
};

var rzp = new Razorpay(options);

document.getElementById('pay-btn').onclick = function(e){
    rzp.open();
    e.preventDefault();
}
</script>

</body>
</html>
