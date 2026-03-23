<?php
// Initialize the session
session_start();
 
// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}
?>
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pharmacy Dashboard</title>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body>

<!-- Navigation -->
<div class="navbar">
    <h2>💊Pharmacy</h2>
    <div>
        <a href="member.php">Home</a>
        <a href="history.php">Order History</a>
         <a href="cart.php">Cart</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<!-- Welcome -->
<div class="welcome">
    <h1>Welcome, <b><?php echo htmlspecialchars($_SESSION["username"]); ?></b> 👋</h1>
    <p>Manage your pharmacy system easily</p>
</div>

<!-- Dashboard Cards -->
<div class="dashboard">

    <div class="card">
        <h3>Enter Details</h3>
        <p>Add customer information</p>
        <a href="enter.php">Go</a>
    </div>

    <div class="card">
        <h3>Appointments</h3>
        <p>View appointment details</p>
        <a href="appointment.php">Open</a>
    </div>
<!-- 
    <div class="card">
        <h3>Drugs</h3>
        <p>Manage drug inventory</p>
        <a href="drugs.php">Manage</a>
    </div> -->

    <div class="card">
        <h3>Medicine Section</h3>
        <p>Browse available medicines</p>
        <a href="shop.php">Shop Now</a>
    </div>

</div>

<!-- Bottom Buttons -->
<!-- <div class="bottom-buttons">
    <a href="reset.php" class="reset-btn">Reset Password</a>
    <a href="logout.php" class="logout-btn">Logout</a>
</div> -->

</body>
</html>
