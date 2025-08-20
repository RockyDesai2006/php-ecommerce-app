<?php
include 'connection.php';
session_start();
$pro_name = $_POST['pro_name'];
$stock = $_POST['stock'];
$des = $_POST['description'];
$cat = $_POST['catagory'];
$price = $_POST['price'];

$img_1 = $_FILES['image_1']['name'];
$img_2 = $_FILES['image_2']['name'];
$img_3 = $_FILES['image_3']['name'];
$img_4 = $_FILES['image_4']['name'];



$vender_id = $_SESSION['user']['id'];
// echo $pro_name.'---'.$stock.'---'.$des.'---'. $cat.'---'. $price.'$'.'---'.$vender_id.'---'.$file.'---';

$ins = "INSERT INTO `products`(`vender_id`, `stocks`, `discription`, `categories`, `name`, `price`,`image_1`, `image_2`, `image_3`, `image_4`) VALUES ('$vender_id','$stock','$des','$cat','$pro_name','$price','$img_1','$img_2','$img_3','$img_4')";

if ($conn->query($ins) === TRUE) {
    // echo "New record created successfully";
    ?>
        <script>
            alert("Product Added Successfully !");
            window.location.href = "products_table.php";

        </script>
    <?php
} else {
    echo "Error: " . $ins . "<br>" . $conn->error;
}


?>