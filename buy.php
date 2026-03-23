<?php
session_start();
require_once "config.php";

if(!isset($_SESSION["username"])){
    header("location: login.php");
    exit();
}

if(!isset($_GET['id'])){
    header("location: shop.php");
    exit();
}

$product_id = intval($_GET['id']);

$stmt = mysqli_prepare($link, "SELECT id, name, price, image FROM products WHERE id=?");
mysqli_stmt_bind_param($stmt, "i", $product_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if($product = mysqli_fetch_assoc($result)){

    // Create temporary checkout session for single product
    $_SESSION['buy_now'] = [
        "id" => $product['id'],
        "name" => $product['name'],
        "price" => $product['price'],
        "quantity" => 1,
        "image" => $product['image']
    ];

    header("location: payment.php?type=buy");
    exit();
} else {
    header("location: shop.php");
    exit();
}
?>
