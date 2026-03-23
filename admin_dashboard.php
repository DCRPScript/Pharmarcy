<?php
session_start();

if(!isset($_SESSION["loggedin"]) || $_SESSION["role"] !== "admin"){
    header("location: welcome.php");
    exit();
}
?>

<h1>👑 Admin Dashboard</h1>
<a href="admin_drugs.php">Manage Drugs</a>
<a href="logout.php">Logout</a>
