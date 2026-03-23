<?php
session_start();
require_once "config.php";

/* If already logged in */
    if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true){

        switch(strtolower($_SESSION["role"])) {

            case "admin":
                header("location: admin.php");
                break;

            case "doctor":
                header("location: doctor_main.php");
                break;    

            case "member":
                header("location: member.php");
                break;

            case "staff":
                header("location: staff.php");
                break;

            default:
                header("location: welcome.php");
                break;
        }

        exit;
    }


$username = $password = "";
$username_err = $password_err = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    if(empty(trim($_POST["username"]))){
        $username_err = "Please enter username.";
    } else{
        $username = trim($_POST["username"]);
    }

    if(empty(trim($_POST["password"]))){
        $password_err = "Please enter password.";
    } else{
        $password = trim($_POST["password"]);
    }

    if(empty($username_err) && empty($password_err)){

        $sql = "SELECT id, username, password, role FROM users WHERE username = ?";
        $stmt = mysqli_prepare($link, $sql);
        mysqli_stmt_bind_param($stmt, "s", $username);

        if(mysqli_stmt_execute($stmt)){
            $result = mysqli_stmt_get_result($stmt);

            if($row = mysqli_fetch_assoc($result)){

                if(password_verify($password, $row['password'])){

                    $_SESSION["loggedin"] = true;
                    $_SESSION["id"] = $row['id'];
                    $_SESSION["username"] = $row['username'];
                    $_SESSION["role"] = $row['role'];

                //     if($row['role'] === "admin"){
                //         header("location: admin.php");
                //     } else {
                //         header("location: welcome.php");
                //     }
                //     exit;
                // if($row['role'] === "Member"){
                //         header("location: welcome1.php");
                //     } else {
                //         header("location: welcome1.php");
                //     }
                //     exit;
                } else{
                    $password_err = "Invalid password.";
                }

            } else{
                $username_err = "No account found.";
            }
        }

        mysqli_stmt_close($stmt);
    }

    mysqli_close($link);
}
?>

 
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="login.css">

    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="Register.css">
    <style type="text/css">
        body{ font: 14px sans-serif; }
        .wrapper{ width: 350px; padding: 20px; }
    </style>
</head>
<body>
    <div class="wrapper">
        <h2>Login</h2>
        <p>Please fill in your credentials to login.</p>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
              <div class="input-box">
    <label>Username</label>
    <input type="text" name="username"
           value="<?php echo $username ?? ''; ?>">
    <small><?php echo $username_err ?? ''; ?></small>
</div>

<div class="input-box">
    <label>Password</label>
    <input type="password" name="password">
    <small><?php echo $password_err ?? ''; ?></small>
</div>
            <div class="form-group">
                <input type="submit" class="btn btn-primary" value="Login">
            </div>
            <p>Don't have an account? <a href="register.php">Sign up now</a>.</p>
        </form>
    </div>    
</body>
</html>