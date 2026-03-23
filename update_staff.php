<?php
require_once "config.php";
session_start();

if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}

if(!isset($_GET['id'])){
    die("No ID provided");
}

$old_id = intval($_GET['id']);

/* FETCH DATA */
$stmt = mysqli_prepare($link, "SELECT * FROM management WHERE staff_id=?");
mysqli_stmt_bind_param($stmt, "i", $old_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if(mysqli_num_rows($result) == 0){
    die("Staff not found");
}

$row = mysqli_fetch_assoc($result);

/* UPDATE */
if(isset($_POST['update'])){

    $new_id = intval($_POST['staff_id']);
    $fname  = trim($_POST['FirstName']);
    $lname  = trim($_POST['LastName']);
    $desig  = trim($_POST['Designation']);
    $phone  = trim($_POST['Phone_no']);
    $date   = trim($_POST['date_joined']);
    $salary = trim($_POST['salary']);

    /* CHECK DUPLICATE ID */
    $check = mysqli_query($link,
        "SELECT staff_id FROM management WHERE staff_id=$new_id"
    );

    if(mysqli_num_rows($check) > 0 && $new_id != $old_id){
        die("ID already exists. Choose another ID.");
    }

    $update = mysqli_prepare($link,
        "UPDATE management 
         SET staff_id=?, FirstName=?, LastName=?, Designation=?, Phone_no=?, date_joined=?, salary=? 
         WHERE staff_id=?"
    );

    mysqli_stmt_bind_param($update, "issssssi",
        $new_id, $fname, $lname, $desig, $phone, $date, $salary, $old_id
    );

    if(mysqli_stmt_execute($update)){
        echo "<script>
                alert('Staff Updated Successfully');
                window.location='management.php';
              </script>";
        exit;
    } else {
        echo "Update Failed: " . mysqli_error($link);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Update Staff</title>
<link rel="stylesheet" href="staff.css">
</head>
<body>

<div class="container">
<h2>✏ Update Staff</h2>

<form method="post">

<input type="number" name="staff_id" value="<?php echo $row['staff_id']; ?>" required>
<input type="text" name="FirstName" value="<?php echo htmlspecialchars($row['FirstName']); ?>" required>
<input type="text" name="LastName" value="<?php echo htmlspecialchars($row['LastName']); ?>" required>
<input type="text" name="Designation" value="<?php echo htmlspecialchars($row['Designation']); ?>" required>
<input type="text" name="Phone_no" value="<?php echo htmlspecialchars($row['Phone_no']); ?>" required>
<input type="date" name="date_joined" value="<?php echo $row['date_joined']; ?>" required>
<input type="number" name="salary" value="<?php echo $row['salary']; ?>" required>

<button type="submit" name="update">Update Staff</button>

</form>

<a href="management.php" class="back">⬅ Back</a>

</div>

</body>
</html>
