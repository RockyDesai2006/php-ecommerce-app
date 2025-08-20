<?php
include 'connection.php';
$cart_id = $_POST['cart_id'];
// echo $cart_id;

$del = "DELETE FROM `wishlist` WHERE `id`='$cart_id' ";

if ($conn->query($del) === TRUE) {
    // echo "Record deleted successfully";
    ?>
    <script>
        alert("Removed From Wishlist");
        window.location.href = "my_wishlist.php";
    </script>
    
    <?php
} else {
    echo "Error deleting record: " . $conn->error;
}




?>