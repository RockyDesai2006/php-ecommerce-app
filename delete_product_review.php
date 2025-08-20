<?php
include "connection.php";
$id = $_POST['id'];
$product_id = $_POST['product_id'];

$del = "DELETE FROM `product_review` WHERE `id`='$id'";

if ($conn->query($del) === TRUE) {
    // echo "Record deleted successfully";
    ?>
    <script>
        alert("Review Deleted Successfully");
    </script>
    <?php
    header("Location: single_product.php?product_id=".$product_id);
  } else {
    echo "Error deleting record: " . $conn->error;
  }



?>