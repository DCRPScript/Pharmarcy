<?php
require_once "config.php";
session_start();

if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}

$sql = "SELECT * FROM management";
$res = mysqli_query($link, $sql);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Employee Management</title>
<link rel="stylesheet" href="management.css">
</head>

<body>

<div class="wrapper">

    <h2>👨‍💼 Employee Management</h2>

    <?php if($res && mysqli_num_rows($res) > 0){ ?>

    <div class="table-box">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Designation</th>
                    <th>Phone</th>
                    <th>Date Joined</th>
                    <th>Salary</th>
                </tr>
            </thead>

            <tbody>
                <?php while($row = mysqli_fetch_assoc($res)){ ?>
                <tr>
                    <td><?php echo $row['staff_id']; ?></td>
                    <td><?php echo htmlspecialchars($row['FirstName']); ?></td>
                    <td><?php echo htmlspecialchars($row['LastName']); ?></td>
                    <td><?php echo htmlspecialchars($row['Designation']); ?></td>
                    <td><?php echo $row['Phone_no']; ?></td>
                    <td><?php echo $row['date_joined']; ?></td>
                    <td>₹ <?php echo $row['salary']; ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <?php } else { ?>
        <p class="no-data">No staff records found.</p>
    <?php } ?>

    <div class="buttons">
        <a href="update_staff.php" class="btn edit">Edit Staff</a>
        <a href="admin.php" class="btn back">Go Back</a>
    </div>

</div>

</body>
</html>
