<?php
// Initialize the session
session_start();
 
// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}
if(!isset($_SESSION["username"]) || $_SESSION["username"] !== "pharmacist"){
    header("location: welcome2.php");
    exit;
}
?>
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.css">
    <style type="text/css">
        body{ font: 14px sans-serif; text-align: center; }
    </style>
</head>
<body>
    <div class="page-header">
        <h1>Hi, <b><?php echo htmlspecialchars($_SESSION["username"]); ?></b>. Welcome to DPS Pharmacy.</h1>
    </div>
<!-- <p>
<a href="drugs.php">DRUGS AVAILABLE</a>.</p>
<p> -->
<!-- <a href="customer.php">CUSTOMERS</a>.</p>
<p> -->
<a href="prescriptions.php">PRESCRIPTIONS</a>.</p>
<p>
<a href="receipts.php">VIEW RECEIPT</a>.</p>

<p>
<a href="reset.php" class="btn btn-warning">Reset Your Password</a>
        <a href="logout.php" class="btn btn-danger">Sign Out of Your Account</a>
  </p>
  <footer class="footer">
    <div class="footer-container">
    <link rel="stylesheet" href="footer.css">
        <div class="footer-grid">

            <div class="footer-col">
                <h4>💊 Pharmacy</h4>
                <p>Your trusted online pharmacy store. Quality medicines at affordable prices.</p>
            </div>

            <div class="footer-col">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="welcome.php">Home</a></li>
                    <li><a href="shop.php">Shop</a></li>
                    <li><a href="cart.php">Cart</a></li>
                    <li><a href="history.php">Order History</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Customer Support</h4>
                <ul>
                    <li>Email: support@pharmacy.com</li>
                    <li>Phone: +91 9876543210</li>
                    <li>Available: 24/7</li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Follow Us</h4>
                <div class="social-icons">
                    <span>Facebook</span>
                    <span>Instagram</span>
                    <span>LinkedIn</span>
                    <span>YouTube</span>
                </div>
            </div>

        </div>

        <div class="footer-bottom">
            © <?php echo date("Y"); ?> Pharmacy System. All Rights Reserved.
        </div>

    </div>
</footer>
</body>
</html>