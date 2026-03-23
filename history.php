<?php
session_start();
require_once "config.php";

if(!isset($_SESSION["username"])){
    header("location: login.php");
    exit();
}

$username = $_SESSION["username"];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order History</title>
    <link rel="stylesheet" href="history.css?v=<?php echo time(); ?>">
</head>
<body>

<h2 style="text-align:center;">🧾 Your Order History</h2>

<div class="history-container">

<?php

$sql = "SELECT * FROM orders WHERE username=? ORDER BY order_date DESC";
$stmt = mysqli_prepare($link, $sql);

if($stmt){

    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if($result && mysqli_num_rows($result) > 0){

        while($order = mysqli_fetch_assoc($result)){
?>

<div class="order-box">

    <h3>Order ID: #<?php echo htmlspecialchars($order['order_id']); ?></h3>
    <p><strong>Date:</strong> <?php echo htmlspecialchars($order['order_date']); ?></p>
    <p><strong>Payment:</strong> <?php echo htmlspecialchars($order['payment_method']); ?></p>

    <div class="items">

    <?php
    $sql2 = "SELECT * FROM order_items WHERE order_id=?";
    $stmt2 = mysqli_prepare($link, $sql2);

    if($stmt2){
        mysqli_stmt_bind_param($stmt2, "i", $order['order_id']);
        mysqli_stmt_execute($stmt2);
        $items = mysqli_stmt_get_result($stmt2);

        while($item = mysqli_fetch_assoc($items)){
    ?>

        <div class="item-row">
            <span><?php echo htmlspecialchars($item['product_name']); ?></span>
            <span>Qty: <?php echo htmlspecialchars($item['quantity']); ?></span>
            <span>₹ <?php echo htmlspecialchars($item['subtotal']); ?></span>
        </div>

    <?php
        }

        mysqli_stmt_close($stmt2);
    }
    ?>

    </div>

    <h4>Total: ₹ <?php echo htmlspecialchars($order['total_amount']); ?></h4>

</div>

<?php
        }

    } else {
        echo "<p style='text-align:center;'>No orders found.</p>";
    }

    mysqli_stmt_close($stmt);

} else {
    echo "<p style='color:red;text-align:center;'>Error loading orders.</p>";
}
?>

</div>

<a href="welcome2.php" class="back-btn">⬅ Back to Shop</a>

</body>
</html>
