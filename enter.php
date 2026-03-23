<?php
require_once "config.php";
session_start();

if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}

$success = "";

/* ===== SUCCESS MESSAGE AFTER REDIRECT ===== */
if(isset($_GET['success']) && $_GET['success'] == 1){
    $success = "Prescription Saved Successfully!";
}

/* ===== INSERT DATA ===== */
if($_SERVER["REQUEST_METHOD"] == "POST"){

    $cust_name = trim($_POST["cust_name"]);
    $Age = trim($_POST["Age"]);
    $sex = trim($_POST["sex"]);
    $address = trim($_POST["address"]);
    $Phone = trim($_POST["Phone"]);
    $date = trim($_POST["date"]);

    if(!empty($cust_name) && !empty($Age) && !empty($sex) &&
       !empty($address) && !empty($Phone) && !empty($date)){

        $stmt = mysqli_prepare($link,
        "INSERT INTO prescription (cust_name, Age, sex, address, Phone, date)
         VALUES (?, ?, ?, ?, ?, ?)");

        mysqli_stmt_bind_param($stmt, "sissss",
            $cust_name, $Age, $sex, $address, $Phone, $date);

        if(mysqli_stmt_execute($stmt)){
            mysqli_stmt_close($stmt);

            // PRG Pattern (Prevent Duplicate)
            header("Location: ".$_SERVER['PHP_SELF']."?success=1");
            exit();
        }

        mysqli_stmt_close($stmt);
    }
}

/* ===== TOTAL COUNT ===== */
$count_query = mysqli_query($link, "SELECT COUNT(*) AS total FROM prescription");
$count_row = mysqli_fetch_assoc($count_query);
$total_prescriptions = $count_row['total'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Prescription Details</title>
<link rel="stylesheet" href="details.css?v=<?php echo time(); ?>">
</head>
<body>

<div class="form-container">

    <h2>💊 Prescription Details</h2>

    <!-- <p class="count-box">
        📊 Total Registered Patients: <?php echo $total_prescriptions; ?>
    </p> -->

    <?php if(!empty($success)) echo "<p class='success'>$success</p>"; ?>

    <form method="post">

        <input type="text" name="cust_name" placeholder="Full Name" required>

        <input type="number" name="Age" placeholder="Age" required>

        <select name="sex" required>
            <option value="">Select Gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
        </select>

        <input type="text" name="address" placeholder="Address" required>

        <input type="text" name="Phone" placeholder="Phone Number" required>

        <input type="date" name="date" required>

        <button type="submit">Submit</button>
        <a href="welcome2.php">Back to Dashboard</a>
    </form>
<!-- 
    <hr>

    <h3>📋 All Prescriptions</h3>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Age</th>
            <th>Gender</th>
            <th>Phone</th>
            <th>Date</th>
        </tr> -->

<?php
$res = mysqli_query($link, "SELECT * FROM prescription ORDER BY id DESC");

while($row = mysqli_fetch_assoc($res)){
?>

        <!-- <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['cust_name']); ?></td>
            <td><?php echo $row['Age']; ?></td>
            <td><?php echo $row['sex']; ?></td>
            <td><?php echo $row['Phone']; ?></td>
            <td><?php echo $row['date']; ?></td>
        </tr> -->

<?php } ?>

    </table>

</div>

</body>
</html>
