<?php
session_start();

if(!isset($_SESSION["loggedin"]) || $_SESSION["role"] !== "admin"){
    header("location: welcome.php");
    exit();
}
?>
 
 <!DOCTYPE html>
<html>
</head>
<body> 
    <title>Admin Dashboard</title> 
    <link rel="stylesheet" href="admin.css?v=<?php echo time(); ?>">
<div class="sidebar">
    <h2>👑 Admin</h2>
    <a href="staff_register.php">➕ Add Staff</a>
    <a href="admin_drugs.php">💊 Manage Drugs</a>
    <a href="history.php">📦 View Orders</a>
    <a href="shop.php">🛒 View Shop</a>
    <a href="logout.php" class="logout">🚪 Logout</a>
</div>

<div class="main-content">
    <div class="topbar">
        <h1>Dashboard</h1>
        <p>Welcome, <strong><?php echo $_SESSION["username"]; ?></strong> 👋</p>
    </div>

    <div class="cards">
        <div class="card">
            <h3>Staff Management</h3>
            <p>Add or manage staff members.</p>
            <a href="staff_register.php">Open</a>
        </div>

        <div class="card">
            <h3>Drug Inventory</h3>
            <p>Manage medicines & stock.</p>
            <a href="admin_drugs.php">Open</a>
        </div>

        <div class="card">
            <h3>Orders History</h3>
            <p>View all customer orders.</p>
            <a href="history.php">Open</a>
        </div>

        <div class="card">
            <h3>Drug Details</h3>
            <p>View all drug details.</p>
            <a href="drugs.php">Open</a>
        </div>

          <div class="card">
        <h3>Management Section</h3>
        <p>Browse available management details</p>
        <a href="management.php">View</a>
    </div>

        <div class="card">
            <h3>Shop Preview</h3>
            <p>Check live shop page.</p>
            <a href="shop.php">Open</a>
        </div>
    </div>
</div>

</body>
</html>
