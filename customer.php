<?php
require_once "config.php";
session_start();

if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Customer Prescription List</title>

<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background-color: #f4f6f9;
}

.header {
    background: #1e293b;
    color: white;
    padding: 15px 25px;
}

.card {
    border-radius: 10px;
}

.search-box {
    max-width: 300px;
}

.table thead {
    background-color: #1e293b;
    color: white;
}
</style>

</head>
<body>

<div class="header d-flex justify-content-between align-items-center">
    <h4>Customer Prescription Details</h4>
    <a href="staff.php" class="btn btn-light">Go Back</a>
</div>

<div class="container mt-4">

<div class="card shadow p-4">

<div class="d-flex justify-content-between mb-3">
    <h5>Prescription Records</h5>
    <input type="text" id="searchInput" class="form-control search-box" placeholder="Search customer...">
</div>

<div class="table-responsive">
<table class="table table-bordered table-hover" id="dataTable">
    <thead>
        <tr>
            <th>ID</th>
            <th>Customer Name</th>
            <th>Age</th>
            <th>Sex</th>
            <th>Address</th>
            <th>Phone</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>

<?php
$sql = "SELECT * FROM prescription ORDER BY date DESC";
if ($res = mysqli_query($link, $sql)) {
    if (mysqli_num_rows($res) > 0) {
        while ($row = mysqli_fetch_array($res)) {
            echo "<tr>";
            echo "<td>".$row['id']."</td>";
            echo "<td>".$row['cust_name']."</td>";
            echo "<td>".$row['Age']."</td>";
            echo "<td>".$row['sex']."</td>";
            echo "<td>".$row['address']."</td>";
            echo "<td>".$row['Phone']."</td>";
            echo "<td>".$row['date']."</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='7' class='text-center text-danger'>No Records Found</td></tr>";
    }
} else {
    echo "<tr><td colspan='7'>Error loading data</td></tr>";
}
mysqli_close($link);
?>

    </tbody>
</table>
</div>

</div>
</div>

<!-- Search Script -->
<script>
document.getElementById("searchInput").addEventListener("keyup", function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll("#dataTable tbody tr");

    rows.forEach(row => {
        let text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? "" : "none";
    });
});
</script>

</body>
</html>
