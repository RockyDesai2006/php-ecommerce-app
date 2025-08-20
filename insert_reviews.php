<?php
include "connection.php";

$product_id = $_POST['product_id'];
$user_id = $_POST['user_id'];
$price = $_POST['price'];
$value = $_POST['value'];
$quality = $_POST['quality'];
$nickname = $_POST['nickname'];
$comment = $_POST['comment'];

// echo $product_id."---".$user_id."---".$price."---".$value."---".$quality."---".$nickname."---".$comment;

$ins = "INSERT INTO `product_review`(`product_id`, `user_id`, `price`, `value`, `quality`, `nickname`, `comment`, `date_added`, `updated_at`) VALUES ('$product_id','$user_id','$price','$value','$quality','$nickname','$comment',now(),now())";

if ($conn->query($ins) === TRUE) {
    echo $product_id;
} else {
    echo "Error: " . $ins . "<br>" . $conn->error;
}


?>