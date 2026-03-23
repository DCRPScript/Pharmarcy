<?php
require_once "config.php";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = password_hash(trim($_POST["password"]), PASSWORD_DEFAULT);
    $role = "member";

    $sql = "INSERT INTO users (username, password, email, role) VALUES (?, ?, ?, ?)";

    $stmt = mysqli_prepare($link, $sql);

    // 4 values = 4 type specifiers
    mysqli_stmt_bind_param($stmt, "ssss", $username, $password, $email, $role);

    if(mysqli_stmt_execute($stmt)){
        echo "Registration successful!";
    } else{
        echo "Error: " . mysqli_error($link);
    }

    mysqli_stmt_close($stmt);
    mysqli_close($link);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="Register.css">
</head>
<body>

<div class="wrapper">
    <form method="post">
        <h2>Register Here</h2>

        <div class="input-box">
            <label>Username</label>
            <input type="text" name="username" required>
        </div>
        
        <div class="input-box">
            <label>email</label>
            <input type="email" name="email" required>
        </div>


        <div class="input-box">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <!-- <div class="input-box">
            <label>Role</label>
            <select name="role" required>
                <option value="">Select Role</option> 
                <option value="admin">Admin</option>
                <option value="doctor">Doctor</option>
                 <option value="staff">Staff</option>
                <option value="member">Member</option> 
            </select>
        </div>  -->

        <button type="submit" class="btn">Register</button>
        <p>Already have an account? <a href="login.php">Login here</a>.</p>
    </form>
</div>

</body>
</html>


