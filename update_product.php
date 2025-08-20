<?php

include 'connection.php';

$pro_name = $_POST['pro_name'];
$stock = $_POST['stock'];
$des = $_POST['discription'];
$price = $_POST['price'];
$product_id = $_POST['product_id'];

$img_1 = $_FILES['image_1']['name'];
$img_2 = $_FILES['image_2']['name'];
$img_3 = $_FILES['image_3']['name'];
$img_4 = $_FILES['image_4']['name'];


// echo $pro_name.'---'.$stock.'---'.$des.'---'.$price.'---'.$product_id;

$upt = "UPDATE `products` SET `stocks`='$stock',`discription`='$des',`name`='$pro_name',`price`='$price', `image_1`='$img_1',`image_2`='$img_2',`image_3`='$img_3',`image_4`='$img_4' WHERE `id` = '$product_id'";

if ($conn->query($upt) === TRUE) {
    // echo "Record updated successfully";
    ?>
        <script>
            alert("Product Edited Successfully !");
            window.location.href = "products_table.php";
        </script>
    <?php
} else {
    echo "Error updating record: " . $conn->error;
}



?>