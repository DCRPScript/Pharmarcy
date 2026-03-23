<?php
require_once "config.php";
session_start();

if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}

/* COUNT TOTAL */
$total = mysqli_fetch_assoc(mysqli_query($link, "SELECT COUNT(*) AS total FROM appointments"))['total'];

$today = mysqli_fetch_assoc(mysqli_query($link, 
"SELECT COUNT(*) AS today FROM appointments 
 WHERE appointment_date = CURDATE()"))['today'];

$pending = mysqli_fetch_assoc(mysqli_query($link, 
"SELECT COUNT(*) AS pending FROM appointments 
 WHERE status='Pending'"))['pending'];

$approved = mysqli_fetch_assoc(mysqli_query($link, 
"SELECT COUNT(*) AS approved FROM appointments 
 WHERE status='Approved'"))['approved'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Doctor Dashboard</title>
<link rel="stylesheet" href="doctor.css">
</head>
<body>

<div class="doctor-container">

<h2>🩺 Doctor Dashboard</h2>

<div class="stats">

    <div class="card">
        <h3>Total Appointments</h3>
        <p><?php echo $total; ?></p>
    </div>

    <div class="card">
        <h3>Today's Appointments</h3>
        <p><?php echo $today; ?></p>
    </div>

    <div class="card">
        <h3>Pending</h3>
        <p><?php echo $pending; ?></p>
    </div>

    <div class="card">
        <h3>Approved</h3>
        <p><?php echo $approved; ?></p>
    </div>

</div>

<h3>📋 Appointment List</h3>

<table>
<tr>
    <th>ID</th>
    <th>Patient</th>
    <th>Date</th>
    <th>Time</th>
    <th>Status</th>
</tr>

<?php
$res = mysqli_query($link,
"SELECT * FROM appointments ORDER BY appointment_date ASC");

while($row = mysqli_fetch_assoc($res)){
?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo htmlspecialchars($row['patient_name']); ?></td>
    <td><?php echo $row['appointment_date']; ?></td>
    <td><?php echo $row['appointment_time']; ?></td>
    <td><?php echo $row['status']; ?></td>
</tr>

<?php } ?>

</table>

<a href="doctor_main.php" class="back-btn">⬅ Back</a>

</div>

</body>
</html>
