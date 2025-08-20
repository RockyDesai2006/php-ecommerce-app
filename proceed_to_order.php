<?php

include 'connection.php';
require('config.php');
require('razorpay-php/Razorpay.php');


session_start();
use Razorpay\Api\Api;
?>


<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>E-commerce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Ysabeau:wght@300;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="owl_style_1.css">
    <script src="jq.js"></script>
    <link rel="stylesheet" href="OwlCarousel2-2.3.4/dist/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="OwlCarousel2-2.3.4/dist/assets/owl.theme.default.min.css">
    <style>
      .action_table{
        color: black;
        transition: color 0.3s;
    }
      
    .action_table:hover{
        color: red;
    }

    a:hover{
        cursor: pointer;
    }

    .cart-product{
      margin-bottom: 2%;
      margin-top: 2%;
      box-shadow: 0px 0px 0px grey;
      transition: all 0.2s;
    }

    .cart-product:hover{
      margin-bottom: 4%;
      margin-top: 0%;
      box-shadow: 10px 10px 5px grey;
    }

    .btn-outline-primary{
      margin-bottom: 1%;
      margin-top: 1%;
      box-shadow: 0px 0px 0px grey;
      transition: all 0.2s;
    }

    .btn-outline-primary:hover{
      margin-bottom: 2%;
      margin-top: 0%;
      box-shadow: 5px 5px 2.5px grey;
    }

    .btn-outline-danger{
      margin-bottom: 1%;
      margin-top: 1%;
      box-shadow: 0px 0px 0px grey;
      transition: all 0.2s;
    }

    .btn-outline-danger:hover{
      margin-bottom: 2%;
      margin-top: 0%;
      box-shadow: 5px 5px 2.5px grey;
    }
    </style>
  </head>
  <body>

  


<?php
  $url_name = explode('/',$_SERVER['REQUEST_URI'])[3];
  $url_self = explode('/',$_SERVER['PHP_SELF'])[3];

  include "navbar.php";
?>



<div class="container p-5 "></div>



<?php

$sub_total = $_POST['total'];
$address = $_POST['address'];
$user_id = $_SESSION['user']['id'];

if($sub_total < 200){
    $total = $sub_total + 20;
}else{
    $total = $sub_total;
}

$insert_order = "INSERT INTO `orders`(`user_id`, `total`, `sub_total`, `order_date`, `payment_status`, `order_status`,`address`) VALUES ('$user_id','$total','$sub_total',now(),'pending','pending','$address')";

if ($conn->query($insert_order) === TRUE) {
    
    $last_id = $conn->insert_id;
    // echo "New record created successfully";
    // echo $last_id;
} else {
    echo "Error: " . $insert_order . "<br>" . $conn->error;
}

$select_cart = "SELECT * FROM `cart` WHERE `user_id`='$user_id'";
$result = $conn->query($select_cart);

if ($result->num_rows > 0) {
  $vender_ids = array();
  while($row = $result->fetch_assoc()) {
      
    $product_id = $row['product_id'];
    $stock = $row['stock'];

    $select_vender = "SELECT * FROM `products` WHERE `id`='$product_id'";
    $result_2 = $conn->query($select_vender);
    if ($result_2->num_rows > 0) {
      // output data of each row
      $row_2 = $result_2->fetch_assoc();
      $vender_id = $row_2['vender_id']; 
      $vender_ids[] = $row_2['vender_id']; 
      // echo "Vender_id = ".$vender_id."<br>";
    }

    $insert_order_items = "INSERT INTO `order_items`(`order_id`, `product_id`,`vender_id`,`stock`) VALUES ('$last_id','$product_id','$vender_id','$stock')";
    if ($conn->query($insert_order_items) === TRUE) {
    //   echo "New record created successfully";
      
    } else {
        echo "Error: " . $insert_order . "<br>" . $conn->error;
    }
  }

  // print_r($vender_ids);
  $venders = implode(",", $vender_ids);
  $search_id_new = ",".$venders.",";
  // echo $venders."<br>";

  $update_vender = "UPDATE `orders` SET `vender_id`='$search_id_new' WHERE `id`='$last_id'";
  if ($conn->query($update_vender) === TRUE) {
    // echo "Record updated successfully";
  } else {
    // echo "Error updating record: " . $conn->error;
  }



  /* In this config file you may set Keyid and secret id of the Razorpay and other credentials*/
    /* This is from downloaded Github folder just put in directory and using here */


    $keyId='rzp_test_agW4UpDGg4qo90';
    $keySecret='cFdmPzPwRKv4D79CRqqZBIND';
    // use Razorpay\Api\Api;

    $api = new Api($keyId, $keySecret);
    $orderData = [
        'receipt'         => $last_id,
        'amount'          => $total*100,
        'currency'        => 'INR',
        'payment_capture' => 1
    ];
    $razorpayOrder = $api->order->create($orderData);
    $razorpayOrderId = $razorpayOrder['id'];
    $_SESSION['razorpay_order_id'] = $razorpayOrderId;
    $displayAmount = $amount = $orderData['amount'];
    $razorpayOrderId = $razorpayOrder['id'];

    // echo $razorpayOrderId; //------------------------------------------------------------------------------------------------------------

    $update_order = "UPDATE `orders` SET `razorpay_order_id`='$razorpayOrderId' WHERE `id`='$last_id'";
    if ($conn->query($update_order) === TRUE) {
      // echo "Record updated successfully";
    } else {
      echo "Error updating record: " . $conn->error;
    }


    $sql_pro = "SELECT `id`, `vender_id`, `stocks`, `discription`, `categories`, `name`, `price`, `image_1`, `image_2`, `image_3`, `image_4` FROM `products` WHERE `id`= '$product_id'";
    $result = $conn->query($sql_pro);

    if ($result->num_rows > 0) {
      // output data of each row
      $row = $result->fetch_assoc();
      // echo "name =".$row['name']."<br>";
      // echo "discription =".$row['discription']."<br>";
      // echo "price =".$row['price']."<br>";
      // echo "image =".$row['image_1']."<br>";

      $name = $row['name'];
      $id = $row['id'];
      $discription = $row['discription'];
      $price = $row['price'];
      $image = $row['image_1'];
      $vender_id = $row['vender_id'];

    } else {
      echo "0 results";
    }

    

    $sel_vender = "SELECT `id`, `username`, `email`, `password`, `wallet`, `phone_no` FROM `venders` WHERE `id`='$vender_id'";
    $result = $conn->query($sel_vender);

    if ($result->num_rows > 0) {
      // output data of each row
      $row = $result->fetch_assoc();
      // echo "username =".$row['username']."<br>";
      // echo "email =".$row['email']."<br>";
      // echo "phone_no =".$row['phone_no']."<br>";

      $username = $row['username'];
      $email = $row['email'];
      $phone_no = $row['phone_no'];

    } else {
      echo "0 results";
    }



?>


<div class="container ">
<div class="row" id="main_row">
<audio id="hover_sound_effect">
              <source src="hover_sound_new.mp3" type="audio/mp3">
            </audio>

          

<?php
  $id = $_SESSION['user']['id'];
  $sel_rev = "SELECT * FROM `order_items` WHERE `order_id`='$last_id'";
  $result_2 = $conn->query($sel_rev);

  if ($result_2->num_rows > 0) {

    echo'
      <p class="h4 fw-bold text-uppercase py-4 px-0 text-center">Your order is done ! You have Ordered :</p>
    ';
    // output data of each row
    $i = 1;
    $total = 0;

    echo '<div class="container " style="width: 60%;">';
    while($row = $result_2->fetch_assoc()) {
      $product_id = $row['product_id'];
      $sel_pro = "SELECT * FROM `products` WHERE `id`='$product_id'";
      $result_3 = $conn->query($sel_pro);

      if($result_3->num_rows > 0){
        while($row_2=$result_3->fetch_assoc()){
          echo'
          <div class="cart-product card ">
            <div class="row g-0">
              <div class="col-md-4">
                <img src="images/'.$row_2['image_1'].'" class="img-fluid rounded-start" style="width: 253px; height: 306px;" >
              </div>
              <div class="col-md-8">
                <div class="card-body">
                  <p class="h2 card-title">'.$row_2['name'].'</p>
                  <p class="h5 fw-light card-text">'.$row_2['discription'].'</p>
                  <p class="card-text p-0 m-0">Price:- '.$row_2['price'].'$</p>';
                  // $total = $total + ($row_2['price']*$row['stock']);
                  // <p class="card-text"><small class="text-body-secondary text-capitalize">Peices to Order:- '.$row['stock'].'</small></p>
                  echo'
                  <p class="card-text p-0 m-0"><small class="text-body-secondary text-capitalize">Category:- '.$row_2['categories'].'</small></p>
                  ';
                  
                  echo'
                </div>
              </div>
            </div>
          </div>
            ';
        }
      }


      echo '


      
      
      
        
      
      <div class="modal fade" id="'.$row['id'].'_delete_Modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
        <form action="remove_from_cart.php" method="post" >
            <div class="modal-content rounded-0">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">SURE ??</h1>
                <button type="button" class="btn-close focus-ring focus-ring-dark" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Do you really want to Remove this Product from Cart ?
                <input class="id d-none" name="id" id="id_'.$row['id'].'" value="'.$row['id'].'" hidden>
                <input class="cart_id d-none" name="cart_id" id="cart_id_'.$row['id'].'" value="'.$row['id'].'" hidden>
            </div>
            <div class="justify-content-between d-flex p-3">
                <button type="button" class="btn btn-secondary rounded-0" data-bs-dismiss="modal">No</button>
                <button type="submit" id="delete_pro_btn" class="btn btn-dark rounded-0">Yes</button>
            </div>
            </div>
        </form>
        </div>
      </div>

      
      
      
      
      ';
      $i++;
    }
    echo '</div>';
  } else {
    echo '
    <div class="alert alert-warning rounded-0 " role="alert">
    <i class="bi bi-exclamation-triangle-fill"></i> No Product In this Order
    </div>
    ';
    $dmy = 1;
  }
?>
</div>
</div>




<?php

    



// Create the Razorpay Order

// $api = new Api($keyId, $keySecret);


// We create an razorpay order using orders api
// Docs: https://docs.razorpay.com/docs/orders

// $orderData = [
//     'receipt'         => $last_id,
//     'amount'          => $total*100, // 2000 rupees in paise
//     'currency'        => 'INR',
//     'payment_capture' => 1 // auto capture
// ];

// $razorpayOrder = $api->order->create($orderData);

// $razorpayOrderId = $razorpayOrder['id'];

// $_SESSION['razorpay_order_id'] = $razorpayOrderId;

// $displayAmount = $amount = $orderData['amount'];

if ($displayCurrency !== 'INR')
{
    $url = "https://api.fixer.io/latest?symbols=$displayCurrency&base=INR";
    $exchange = json_decode(file_get_contents($url), true);

    $displayAmount = $exchange['rates'][$displayCurrency] * $amount / 100;
}

$checkout = 'automatic';

if (isset($_GET['checkout']) and in_array($_GET['checkout'], ['automatic', 'manual'], true))
{
    $checkout = $_GET['checkout'];
}


$data = [
    "key"               => $keyId,
    "amount"            => $total*100,
    "name"              => $name,
    "description"       => $discription,
    "image"             => "images/".$image,
    "prefill"           => [
      "name"              => $username,
      "email"             => $email,
      "contact"           => $phone_no,
      ],
    "notes"             => [
      "address"           => "Hello World",
      "merchant_order_id" => "12312321",
      ],
    "theme"             => [
      "color"             => "#F37254"
      ],
    "order_id"          => $razorpayOrderId,
];

if ($displayCurrency !== 'INR')
{
    $data['display_currency']  = $displayCurrency;
    $data['display_amount']    = $displayAmount;
}

$json = json_encode($data);

require("checkout/{$checkout}.php");
} else {
  echo "0 results";
}


include 'footer.php';
?>


  <script>
      var pay_btn = document.getElementsByClassName("razorpay-payment-button");
      var btn = pay_btn[0];
      // console.log(pay_btn[0]);
      btn.classList.add('py-3');
      btn.classList.add('my-3');
      btn.classList.add('w-25');
      btn.classList.add('btn');
      btn.classList.add('rounded-0');
      btn.classList.add('btn-outline-dark');
      btn.classList.add('d-block');
      btn.classList.add('m-auto');
      
      // var nav_link = document.getElementsByClassName("nav-link");
      // console.log(nav_link);






      $(document).ready(function(){
            if(window.pageYOffset >= 0){
              var nav_bar = document.getElementById('nav_bar')
              // console.log(nav_bar)
              nav_bar.classList.remove('bg-tp')
              nav_bar.classList.add("bg-white")
            }

            if(window.pageYOffset < 0){
              var nav_bar = document.getElementById('nav_bar')
              nav_bar.classList.remove("bg-white")
              nav_bar.classList.add('bg-tp')
            }


            $(".cart-product").hover(function(){
              $('#hover_sound_effect')[0].play();
            });

            $(".btn-outline-danger").hover(function(){
              $('#hover_sound_effect')[0].play();
            });

            $(".btn-outline-dark").hover(function(){
              $('#hover_sound_effect')[0].play();
            });



      })

    </script>
    <script src="OwlCarousel2-2.3.4/docs/assets/vendors/jquery.min.js"></script>
    <script src="OwlCarousel2-2.3.4/dist/owl.carousel.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe" crossorigin="anonymous"></script>
  </body>
</html>