<?php
include 'connection.php';
$nickname = $_POST['nickname'];
$comment = $_POST['comment'];
$id = $_POST['id'];
$product_id = $_POST['product_id'];

// echo $nickname;
// echo $comment;
// echo $id;
// echo $product_id;

$upt = "UPDATE `product_review` SET `nickname`='$nickname',`comment`='$comment',`updated_at`=now() WHERE `id`='$id'";

if ($conn->query($upt) === TRUE) {
    // echo "Record deleted successfully";
    ?>
    <script>
        alert("Review Edited Successfully");
    </script>
    <?php
    header("Location: single_product.php?product_id=".$product_id);
} else {
    echo "Error deleting record: " . $conn->error;
}



?>