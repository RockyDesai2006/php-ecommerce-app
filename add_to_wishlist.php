<?php
include 'connection.php';
session_start();
$user_id = $_SESSION['user']['id'];

echo '<input name="product_id" id="product_id" value="'.$product_id.'">';

if(isset($_POST['product_id_wishlist'])){
    $product_id = $_POST['product_id_wishlist'];
    // echo $user_id.'---'.$product_id;
    
    $add_wishlist = "INSERT INTO `wishlist`(`product_id`, `user_id`) VALUES ('$product_id','$user_id')";
    
    if ($conn->query($add_wishlist) === TRUE) {
        // echo "New record created successfully"
        ?>
        <script>
            alert('Product added to wishlist');
            window.location.href = "wishlist";
        </script>
        <?php
       
    } else {
        echo "Error: " . $add_wishlist . "<br>" . $conn->error;
    }

}elseif (isset($_GET['product_id_wishlist'])) {
    $product_id = $_GET['product_id_wishlist'];
    // echo $user_id.'---'.$product_id;
    
    $add_wishlist = "INSERT INTO `wishlist`(`product_id`, `user_id`) VALUES ('$product_id','$user_id')";
    
    if ($conn->query($add_wishlist) === TRUE) {
        // echo "New record created successfully"
        ?>
        <script>
            alert('Product added to wishlist');
            window.location.href = "wishlist";
        </script>
        <?php
    } else {
        echo "Error: " . $add_wishlist . "<br>" . $conn->error;
    }
}


?>