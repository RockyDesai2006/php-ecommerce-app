<?php

include 'connection.php';
$stock = $_POST['stock'];
$cart_id = $_POST['cart_id'];

$upt = "UPDATE `cart` SET `stock`='$stock' WHERE `id`='$cart_id'";
if ($conn->query($upt) === TRUE) {
    // echo "Record updated successfully";
    ?>
    <script>
        alert("Cart Product Updated Successfully");
        window.location.href = "my_cart.php";
    </script>
    <?php
} else {
    echo "Error updating record: " . $conn->error;
}


?>