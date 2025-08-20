<?php
include 'connection.php';
session_start();
$user_id = $_SESSION['user']['id'];


if(isset($_POST['stock'])){

    $stock = $_POST['stock'];
    $product_id = $_POST['product_id_cart'];

    $sel_cart="SELECT * FROM `cart` WHERE `product_id`='$product_id' && `user_id`='$user_id'";

    $result = $conn->query($sel_cart);

    if ($result->num_rows > 0) {
        $stock_2 = $stock + 1;
        $add_cart = "UPDATE `cart` SET `stock`='$stock_2' WHERE '$product_id' && `user_id`='$user_id'";
        // $add_cart = "INSERT INTO `cart`(`product_id`, `user_id`, `stock`) VALUES ('$product_id','$user_id','$stock_2')";
    } else {
        $add_cart = "INSERT INTO `cart`(`product_id`, `user_id`, `stock`) VALUES ('$product_id','$user_id','$stock')";
    }

        if ($conn->query($add_cart) === TRUE) {
            // echo "New record created successfully";
            ?>
            <script>
                alert('Product added to cart');
                window.location.href = "cart";
            </script>
            <?php
        } else {
            echo "Error: " . $add_cart . "<br>" . $conn->error;
        }
}
elseif (isset($_GET['stock'])) {
    $stock = $_GET['stock'];
    $product_id = $_GET['product_id_cart'];

    $sel_cart="SELECT * FROM `cart` WHERE `product_id`='$product_id' && `user_id`='$user_id'";

    $result = $conn->query($sel_cart);

    if ($result->num_rows > 0) {
        $stock_2 = $stock + 1;
        $add_cart = "UPDATE `cart` SET `stock`='$stock_2' WHERE '$product_id' && `user_id`='$user_id'";
        // $add_cart = "INSERT INTO `cart`(`product_id`, `user_id`, `stock`) VALUES ('$product_id','$user_id','$stock_2')";
    } else {
        $add_cart = "INSERT INTO `cart`(`product_id`, `user_id`, `stock`) VALUES ('$product_id','$user_id','$stock')";
        $add_cart = "INSERT INTO `cart`(`product_id`, `user_id`, `stock`) VALUES ('$product_id','$user_id','$stock')";
    
            if ($conn->query($add_cart) === TRUE) {
                // echo "New record created successfully";
                ?>
                <script>
                    alert('Product added to cart');
                    window.location.href = "cart";
                </script>
                <?php
            } else {
                echo "Error: " . $add_cart . "<br>" . $conn->error;
            }   
    }

}

// echo $user_id.'---'.$product_id;



?>