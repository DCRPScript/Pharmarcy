<?php
require_once "config.php";
session_start();

if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pharmacy Drug Section</title>
    <link rel="stylesheet" href="drugs.css?v=<?php echo time(); ?>">
</head>
<body>

<div class="main-container">

    <div class="header">
        <h1>💊 Available Drugs</h1>
        <a href="<?php 
        echo ($_SESSION['role'] == 'admin') ? 'admin.php' : 'staff.php'; ?>"  class="back-btn">⬅ Go Back</a>
    </div>

    <div class="drug-container">

        <?php
        $sql = "SELECT * FROM drugs WHERE availability='yes'";
        $res = mysqli_query($link, $sql);

        if($res && mysqli_num_rows($res) > 0){

            while($row = mysqli_fetch_assoc($res)){
        ?>

        <div class="drug-card"
            onclick="openModal(
            '<?php echo htmlspecialchars($row['drug_name']); ?>',
            '<?php echo htmlspecialchars($row['description']); ?>',
            '<?php echo htmlspecialchars($row['images']); ?>'
            )">

            <img src="images/<?php echo htmlspecialchars($row['images']); ?>" alt="Drug Image">

            <h3><?php echo htmlspecialchars($row['drug_name']); ?></h3>
            <span class="available">Available</span>
        </div>

        <?php
            }
        } else {
            echo "<p class='no-drug'>No Drugs Available Right Now.</p>";
        }

        mysqli_close($link);
        ?>

    </div>

</div>

<!-- MODAL -->
<div id="drugModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <img id="modalImage" src="">
        <h2 id="modalTitle"></h2>
        <p id="modalDescription"></p>
    </div>
</div>

<script>
function openModal(name, description, image){
    document.getElementById("modalTitle").innerText = name;
    document.getElementById("modalDescription").innerText = description;
    document.getElementById("modalImage").src = "images/" + image;
    document.getElementById("drugModal").style.display = "flex";
}

function closeModal(){
    document.getElementById("drugModal").style.display = "none";
}
</script>

</body>
</html>
