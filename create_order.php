<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
header('Content-Type: application/json');

require_once "config.php";
require('razorpay-php/Razorpay.php');

use Razorpay\Api\Api;

/* ===== CHECK TOTAL ===== */
if(!isset($_SESSION['total_amount'])){
    echo json_encode([
        "status" => "error",
        "message" => "Total amount not found"
    ]);
    exit;
}

/* ===== SAVE BILLING DETAILS ===== */
$_SESSION['billing'] = [
    "name" => $_POST['name'] ?? '',
    "email" => $_POST['email'] ?? '',
    "contact" => $_POST['contact'] ?? '',
    "address" => $_POST['address'] ?? ''
];

$total = $_SESSION['total_amount'];

/* ===== YOUR REAL KEYS ===== */
$keyId = RAZORPAY_KEY_ID;
$keySecret = RAZORPAY_KEY_SECRET;

try {

    $api = new Api($keyId, $keySecret);

    $order = $api->order->create([
        'receipt' => "order_" . rand(1000,9999),
        'amount' => $total * 100,
        'currency' => 'INR'
    ]);

    $_SESSION['razorpay_order_id'] = $order['id'];

    echo json_encode([
        "status" => "success",
        "order_id" => $order['id'],
        "amount" => $total * 100,
        "key" => $keyId
    ]);

} catch(Exception $e) {

    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}
