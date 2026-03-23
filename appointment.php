<?php
require_once "config.php";
session_start();

if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}

$success = "";

/* INSERT APPOINTMENT */
if($_SERVER["REQUEST_METHOD"] == "POST"){

    $patient_name = trim($_POST["patient_name"]);
    $phone = trim($_POST["phone"]);
    $date = trim($_POST["appointment_date"]);
    $time = trim($_POST["appointment_time"]);
    $doctor = "Dr. Sharma";

    if(!empty($patient_name) && !empty($phone) && !empty($date) && !empty($time)){

        $stmt = mysqli_prepare($link,
        "INSERT INTO appointments (patient_name, phone, appointment_date, appointment_time, doctor_name)
         VALUES (?, ?, ?, ?, ?)");

        mysqli_stmt_bind_param($stmt, "sssss",
            $patient_name, $phone, $date, $time, $doctor);

        if(mysqli_stmt_execute($stmt)){
            header("Location: appointment.php?success=1");
            exit();
        }

        mysqli_stmt_close($stmt);
    }
}

/* SUCCESS MESSAGE */
if(isset($_GET['success'])){
    $success = "Appointment Booked Successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Doctor Appointment</title>
<link rel="stylesheet" href="appointment.css">
</head>
<body>

<div class="appointment-container">

    <h2>🩺 Book Appointment - Dr. Sharma</h2>

    <?php if(!empty($success)) echo "<p class='success'>$success</p>"; ?>

    <form method="post">

        <input type="text" name="patient_name" placeholder="Patient Name" required>

        <input type="text" name="phone" placeholder="Phone Number" required>

        <input type="date" name="appointment_date" required>

        <input type="time" name="appointment_time" required>

        <button type="submit">Book Appointment</button>

    </form>

    <hr>

    <h3>📋 Upcoming Appointments</h3>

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

    <a href="welcome2.php" class="back-btn">⬅ Back</a>

</div>

</body>
</html>
