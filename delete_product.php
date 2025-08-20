<?php
include 'connection.php';
$product_id = $_POST['product_id'];

$del = "DELETE FROM `products` WHERE `id` = '$product_id'";

if ($conn->query($del) === TRUE) {
    // echo "Record deleted successfully";
    ?>
        <script>
            alert('The Product has been deleted successfully');
            window.location.href = "products_table.php";
        </script>
    <?php
} else {
    echo "Error deleting record: " . $conn->error;
}



?>