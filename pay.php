<?php
include "connection.php";
require('config.php');
require('razorpay-php/Razorpay.php');
session_start();

// Create the Razorpay Order

$sql = "SELECT `id`, `vender_id`, `stocks`, `discription`, `categories`, `name`, `price`, `image_1`, `image_2`, `image_3`, `image_4` FROM `products` WHERE `id`= '2'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  $row = $result->fetch_assoc();
  echo "name =".$row['name']."<br>";
  echo "discription =".$row['discription']."<br>";
  echo "price =".$row['price']."<br>";
  echo "image =".$row['image_1']."<br>";

  $name = $row['name'];
  $id = $row['id'];
  $discription = $row['discription'];
  $price = $row['price'];
  $image = $row['image_1'];

} else {
  echo "0 results";
}


use Razorpay\Api\Api;

$api = new Api($keyId, $keySecret);

//
// We create an razorpay order using orders api
// Docs: https://docs.razorpay.com/docs/orders
//
$orderData = [
    'receipt'         => $id,
    'amount'          => $price*100, // 2000 rupees in paise
    'currency'        => 'INR',
    'payment_capture' => 1 // auto capture
];

$razorpayOrder = $api->order->create($orderData);

$razorpayOrderId = $razorpayOrder['id'];

$_SESSION['razorpay_order_id'] = $razorpayOrderId;

$displayAmount = $amount = $orderData['amount'];

if ($displayCurrency !== 'INR')
{
    $url = "https://api.fixer.io/latest?symbols=$displayCurrency&base=INR";
    $exchange = json_decode(file_get_contents($url), true);

    $displayAmount = $exchange['rates'][$displayCurrency] * $amount / 100;
}

$checkout = 'automatic';

if (isset($_GET['checkout']) and in_array($_GET['checkout'], ['automatic', 'manual'], true))
{
    $checkout = $_GET['checkout'];
}

$order_name = date("dmY-h:i:s");
echo $order_name;

$data = [
    "key"               => $keyId,
    "amount"            => $price,
    "name"              => $name,
    "description"       => $discription,
    "image"             => "images/".$image,
    "prefill"           => [
        "name"              => "vender_name",
        "email"             => "customer@merchant.com",
        "contact"           => "+91 9876543210",
        ],
    "notes"             => [
        "address"           => "Hello World",
        "merchant_order_id" => "12312321",
        ],
    "theme"             => [
        "color"             => "#F37254"
        ],
    "order_id"          => $razorpayOrderId,
];

if ($displayCurrency !== 'INR')
{
    $data['display_currency']  = $displayCurrency;
    $data['display_amount']    = $displayAmount;
}

$json = json_encode($data);

require("checkout/{$checkout}.php");