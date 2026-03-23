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
    <title>Pharmacy Staff Dashboard</title>
    <link rel="stylesheet" href="staff.css?v=<?php echo time(); ?>">
</head>
<body>

    <div class="container">

        <!-- Sidebar -->
        <div class="sidebar">
            <h2>Staff Panel</h2>
            <ul>
                <li><a href="Dashboard.php" class="dashboard-btn">Dashboard</a></li>
                <li><a href="Billing.php" class="dashboard-btn">Billing</a></li>
                <li><a href="customer.php" class="dashboard-btn">Customers</a></li>
                <li><a href="Drugs.php" class="dashboard-btn">Drugs</a></li>
                <li><a href="Prescription.php" class="dashboard-btn">Prescription</a></li>
                <li><a href="Shop.php" class="dashboard-btn">Medicine Section</a></li>
                <li><a href="Reports.php" class="dashboard-btn">Reports</a></li>
                <li><a href="logout.php" class="dashboard-btn">Logout</a></li>


            </ul>
        </div>

        <!-- Main Content -->
        <div class="main">

            <!-- Header -->
            <div class="header">
                <h1>Staff Dashboard</h1>
                <div class="user">
                    Welcome, Staff
                </div>
            </div>

            <!-- Dashboard Cards -->
            <div class="cards">
                <div class="card">
                    <h3>Total Sales</h3>
                    <p>₹ 25,400</p>
                </div>

                <div class="card">
                    <h3>Today's Bills</h3>
                    <p>48</p>
                </div>

                <div class="card">
                    <h3>Low Stock Items</h3>
                    <p>12</p>
                </div>

                <div class="card">
                    <h3>Expired Medicines</h3>
                    <p>3</p>
                </div>
            </div>

        </div>
    </div>

</body>
</html>
