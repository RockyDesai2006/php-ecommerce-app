<?php
//  echo "payment done successfully!";
include "connection.php";
require('config.php');
require('razorpay-php/Razorpay.php');
session_start();
use Razorpay\Api\Api;

$user_id = $_SESSION['user']['id'];

$del = "DELETE FROM `cart` WHERE `user_id`='$user_id'";

if ($conn->query($del) === TRUE) {
    // echo "Record added successfully";
    // header('Location: cart');
} else {
    echo "Error deleting record: " . $conn->error;
}


$razorpay_payment_id = $_POST['razorpay_payment_id'];
// $razorpay_signature = $_POST['razorpay_signature'];
// echo $razorpay_payment_id."<br>";

// echo $razorpay_signature;

$shopping_order_id = $_POST['shopping_order_id'];
// echo $shopping_order_id;

$update_order = "UPDATE `orders` SET `payment_status`='Completed',`razorpay_payment_id`='$razorpay_payment_id' WHERE `razorpay_order_id`='$shopping_order_id'";
if ($conn->query($update_order) === TRUE) {
    // echo "Record updated successfully";
    // header("Location: orders");
} else {
    echo "Error updating record: " . $conn->error;
}



$select_order = "SELECT `id` FROM `orders` WHERE `razorpay_payment_id`='$razorpay_payment_id'";
$result_1 = $conn->query($select_order);
if ($result_1->num_rows > 0) {
    $row = $result_1->fetch_assoc();
    $order_id=$row["id"];
    // echo "<br>order_id = ".$order_id."<br>";
} else {
  echo "0 results";
}


$select_order_items = "SELECT `id`, `order_id`, `product_id`, `vender_id`, `stock` FROM `order_items` WHERE `order_id`='$order_id'";
$result_2 = $conn->query($select_order_items);
if ($result_2->num_rows > 0) {
    while($row = $result_2->fetch_assoc()){

        $product_id = $row['product_id'];
        // echo "product_id = ".$product_id."<br>";

        $select_products = "SELECT `vender_id`, `price` FROM `products` WHERE `id`='$product_id'";
        $result_3 = $conn->query($select_products);
        if ($result_3->num_rows > 0) {
            $row = $result_3->fetch_assoc();
            $vender_id=$row["vender_id"];
            $price=$row["price"];
            // echo "~~ vender_id = ".$vender_id."<br>";
            // echo "~~ price = ".$price."<br>";

            $updt_wallet = "UPDATE venders SET wallet = wallet + $price WHERE id = $vender_id ";
            if ($conn->query($updt_wallet) === TRUE) {
                // echo "Record updated successfully";
            } else {
                echo "Error updating record: " . $conn->error;
            }

        } else {
        echo "0 results";
        }

    }
} else {
  echo "0 results";
}

?>

<script>
    alert("Your Payment Is Completed successfully !");
    window.location.href = "orders";
</script>
