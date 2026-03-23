<?php
require_once "config.php";
session_start();

if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}

/* ADD DRUG */
if(isset($_POST['add'])){
    $name = $_POST['drug_name'];
    $desc = $_POST['description'];
    $availability = $_POST['availability'];
    $stock = $_POST['stock'];

    $stmt = mysqli_prepare($link, "INSERT INTO drugs (drug_name, description, availability, stock) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sssi", $name, $desc, $availability, $stock);
    mysqli_stmt_execute($stmt);
}

/* DELETE DRUG */
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    mysqli_query($link, "DELETE FROM drugs WHERE id=$id");
}

/* UPDATE DRUG */
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $name = $_POST['drug_name'];
    $desc = $_POST['description'];
    $availability = $_POST['availability'];
    $stock = $_POST['stock'];

    $stmt = mysqli_prepare($link, "UPDATE drugs SET drug_name=?, description=?, availability=?, stock=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "sssii", $name, $desc, $availability, $stock, $id);
    mysqli_stmt_execute($stmt);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Drug Management</title>
<link rel="stylesheet" href="admin_drug.css">
</head>
<body>

<div class="admin-container">

<h2>🏥 Admin Drug Management</h2>

<!-- Add Drug Form -->
<form method="post" class="drug-form">
    <input type="text" name="drug_name" placeholder="Drug Name" required>
    <input type="text" name="description" placeholder="Description" required>
    <input type="number" name="stock" placeholder="Stock Quantity" required>

    <select name="availability">
        <option value="yes">Available</option>
        <option value="no">Out of Stock</option>
    </select>

    <button type="submit" name="add">Add Drug</button>
</form>

<hr>

<h3>All Drugs</h3>

<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Description</th>
    <th>Stock</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php
$res = mysqli_query($link, "SELECT * FROM drugs");

while($row = mysqli_fetch_assoc($res)){
?>

<tr>
<form method="post">
    <td><?php echo $row['id']; ?>
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
    </td>

    <td><input type="text" name="drug_name" value="<?php echo $row['drug_name']; ?>"></td>

    <td><input type="text" name="description" value="<?php echo $row['description']; ?>"></td>

    <td><input type="number" name="stock" value="<?php echo $row['stock']; ?>"></td>

    <td>
        <select name="availability">
            <option value="yes" <?php if($row['availability']=='yes') echo 'selected'; ?>>Available</option>
            <option value="no" <?php if($row['availability']=='no') echo 'selected'; ?>>Out</option>
        </select>
    </td>

    <td>
        <button type="submit" name="update">Update</button>
        <a href="admin_drugs.php?delete=<?php echo $row['id']; ?>" class="delete">Delete</a>
    </td>
</form>
</tr>

<?php } ?>

</table>

<a href="admin.php" class="back">⬅ Back</a>

</div>

</body>
</html>
