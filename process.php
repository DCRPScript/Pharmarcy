<?php
require_once "config.php";
session_start();

if(!isset($_SESSION["loggedin"])){
    header("location: login.php");
    exit;
}

if(!isset($_SESSION["cust_name"])){
    echo "Customer name session not found!";
    exit;
}

$cust_name = $_SESSION["cust_name"];
$total_amount = 0;

$sql = "SELECT pd.pres_id, pd.cust_name, pd.drug_name, pd.quantity,
               pd.doctor_name, p.date
        FROM prescription_detail pd
        INNER JOIN prescription p ON pd.pres_id = p.pres_id
        WHERE pd.cust_name = ?";

$stmt = mysqli_prepare($link, $sql);
mysqli_stmt_bind_param($stmt, "s", $cust_name);
mysqli_stmt_execute($stmt);

mysqli_stmt_bind_result($stmt, 
    $pres_id, 
    $cust_name_db, 
    $drug_name, 
    $quantity, 
    $doctor_name, 
    $date
);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Pharmacy Receipt</title>
    <link rel="stylesheet" href="receipt.css">
</head>
<body>

<div class="receipt-box">
    <div class="receipt-header">
        <h1>💊 DPS Pharmacy</h1>
        <p>Official Payment Receipt</p>
    </div>

<table>
<tr>
    <th>Prescription ID</th>
    <th>Drug</th>
    <th>Quantity</th>
    <th>Doctor</th>
    <th>Date</th>
    <th>Price</th>
</tr>

<?php
$found = false;

while(mysqli_stmt_fetch($stmt)){
    $found = true;

    $price_per_item = 500; // change later to dynamic price
    $line_total = $quantity * $price_per_item;
    $total_amount += $line_total;
?>

<tr>
    <td><?php echo $pres_id; ?></td>
    <td><?php echo $drug_name; ?></td>
    <td><?php echo $quantity; ?></td>
    <td><?php echo $doctor_name; ?></td>
    <td><?php echo $date; ?></td>
    <td>₹ <?php echo $line_total; ?></td>
</tr>

<?php } ?>

</table>

<?php if($found){ ?>
<div class="total-section">
    <h2>Total: ₹ <?php echo $total_amount; ?></h2>
</div>
<?php } else { ?>
<p style="text-align:center;">No prescription found.</p>
<?php } ?>

<div class="receipt-footer">
    <button onclick="window.print()">Print</button>
    <a href="welcome.php">Back</a>
</div>

</div>
</body>
</html>

<?php
mysqli_stmt_close($stmt);
mysqli_close($link);
?>
