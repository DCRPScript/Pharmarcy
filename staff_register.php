<?php
require_once "config.php";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = "staff";

    $stmt = mysqli_prepare($link,
    "INSERT INTO users (username, password, role) VALUES (?, ?, ?)");

    mysqli_stmt_bind_param($stmt, "sss", $username, $password, $role);
    mysqli_stmt_execute($stmt);

    $success = "Staff Registered Successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Staff Registration</title>
    <link rel="stylesheet" href="staf_register.css?v=<?php echo time(); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

<div class="register-card">
    <h2>👨‍💼 Staff Registration</h2>

    <form method="post">
        <input type="text" name="username" placeholder="Enter Username" required>
        <input type="password" name="password" placeholder="Enter Password" required>
        <button type="submit">Register Staff</button>
         <a href="admin.php">⬅ Back</a>
    </form>

    <?php if(isset($success)){ ?>
        <div class="success"><?php echo $success; ?></div>
    <?php } ?>

    <div class="footer-text">
        Pharmacy Management System
    </div>
</div>

</body>
</html>
