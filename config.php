<?php
/* Database credentials. Assuming you are running MySQL
server with default setting (user 'root' with no password) */
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'pharmacy');
 
/* Attempt to connect to MySQL database */
$link = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
 
// Check connection
if($link === false){
    die("ERROR: Could not connect. " . mysqli_connect_error());
}
require('razorpay-php/Razorpay.php');
use Razorpay\Api\Api;

define('RAZORPAY_KEY_ID', 'rzp_test_SFLDcjiFFEth0X');
define('RAZORPAY_KEY_SECRET', 'H2gg8bn5tOBpz2I2P6v3k1xh');

$api = new Api(RAZORPAY_KEY_ID, RAZORPAY_KEY_SECRET);

?>

