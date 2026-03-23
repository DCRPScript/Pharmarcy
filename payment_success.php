<?php
session_start();
require_once "config.php";
require('razorpay-php/Razorpay.php');

use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

$keyId = "rzp_test_SFLDcjiFFEth0X";
$keySecret = "H2gg8bn5tOBpz2I2P6v3k1xh";

$api = new Api($keyId, $keySecret);

$attributes = array(
    'razorpay_order_id' => $_GET['order_id'],
    'razorpay_payment_id' => $_GET['payment_id'],
    'razorpay_signature' => $_GET['signature']
);

try {
    $api->utility->verifyPaymentSignature($attributes);

    echo "<h2>Payment Successful 🎉</h2>";

    // Yaha database me order save kar sakte ho

    unset($_SESSION['cart']);
    unset($_SESSION['buy_now']);

} catch(SignatureVerificationError $e) {
    echo "<h2>Payment Failed</h2>";
}
