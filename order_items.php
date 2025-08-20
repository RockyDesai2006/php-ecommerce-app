
<?php
include 'connection.php';
session_start();
if($_SESSION['user']){
  ?>
  
  
  
  <!doctype html>
  <html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Ysabeau:wght@300;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
    <script src="jq.js"></script>
    <style>
        .footer-input::placeholder { 
            color: whitesmoke;
            opacity: 0.5; 
        }

        .btn-grey {
            --bs-btn-color: #fff;
            --bs-btn-bg: #5c5c5c;
            --bs-btn-border-color: #5c5c5c;
            --bs-btn-hover-color: #fff;
            --bs-btn-hover-bg: #5c5c5c;
            --bs-btn-hover-border-color: #5c5c5c;
            --bs-btn-focus-shadow-rgb: 49,132,253;
            --bs-btn-active-color: #fff;
            --bs-btn-active-bg: #5c5c5c;
            --bs-btn-active-border-color: #5c5c5c;
            --bs-btn-active-shadow: inset 0 3px 5px rgba(0, 0, 0, 0.125);
            --bs-btn-disabled-color: #fff;
            --bs-btn-disabled-bg: #5c5c5c;
            --bs-btn-disabled-border-color: #5c5c5c;
        }

        a:hover{
          cursor: pointer;
        }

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
    </style>
  </head>
  <body>
    <?php include 'navbar.php' ?>
    <div class="mt-5 pt-5 container">
        <div class="row">
        </div>
        <div class="row py-3">
            <p class="h1 fw-bold text-uppercase">Products</p>
            <nav  style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a class="text-black text-decoration-none" href="homepage.php">Home</a></li>
              <li class="breadcrumb-item"><a class="text-black text-decoration-none" href="my_account.php">My Account</a></li>
              <li class="breadcrumb-item active" aria-current="page">All Orders</li>
              <li class="breadcrumb-item active" aria-current="page">Products</li>
            </ol>
            </nav>
        </div>
      </div>

      <div class="py-5 container">
        <div class="row">
          <div class="col-sm-3">
            <?php
              include'my_account_navbar.php';
            ?>
          </div>
          <div class="col-sm-8">
            <div class="row">
            <?php

            if($_SESSION['user']['role']==1){

              $vender_id = $_SESSION['user']['id'];
              $order_id = $_GET['order_id'];

              $sel_address="SELECT * FROM `orders` WHERE `id`='$order_id'";

              $result = $conn->query($sel_address);

              if ($result->num_rows > 0) {
                // output data of each row
                $row = $result->fetch_assoc();
                $address = $row['address'];
                // echo $address;
                echo'
                <p class="h4 p-0 m-0">Address: '.$address.'</p>
                ';
                
              } else {
                echo "0 results";
              }




              //   echo "$order_id";
              $sel_rev = "SELECT * FROM `order_items` WHERE `vender_id`='$vender_id' AND `order_id`='$order_id'";
              $result_2 = $conn->query($sel_rev);

              if ($result_2->num_rows > 0) {

                echo'
                  <p class="h4 fw-bold text-uppercase py-4 px-0">Products</p>
                ';
                // output data of each row
                $i = 1;
                while($row = $result_2->fetch_assoc()) {



                  $product_id = $row['product_id'];
                  $sel_pro = "SELECT * FROM `products` WHERE `id`='$product_id'";
                  $result_3 = $conn->query($sel_pro);

                  if($result_3->num_rows > 0){
                    while($row_2=$result_3->fetch_assoc()){
                      echo'
                        <div class="cart-product card p-0">
                        <div class="row g-0">
                          <div class="col-md-4">
                            <img src="images/'.$row_2['image_1'].'" class="img-fluid rounded-start" alt="...">
                          </div>
                          <div class="col-md-8">
                            <div class="card-body">
                              <p class="h2 card-title">'.$row_2['name'].'</p>
                              <p class="h5 fw-light card-text">'.$row_2['discription'].'</p>
                              <p class="card-text p-0 m-0">Price:- '.$row_2['price'].'$</p>
                              <p class="card-text "><small class="text-body-secondary text-capitalize">Category:- '.$row_2['categories'].'</small></p>
                              <div class="justify-content-between d-flex">
                                <a class="btn btn-outline-dark text-capitalize rounded-0 py-2 px-3" href="single_product.php?product_id='.$row['product_id'].'"><p class="m-0 p-0 text-uppercase">View product</p></a>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                        ';


                    }





                  }
                  $i++;
                }
              } else {
                echo '
                <div class="alert alert-warning rounded-0 " role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i> No Product Added In Wishlist Yet.
                </div>
                ';
              }

            }
            else{

              $user_id = $_SESSION['user']['id'];
              $order_id = $_GET['order_id'];

              $sel_address="SELECT * FROM `orders` WHERE `id`='$order_id'";

              $result = $conn->query($sel_address);

              if ($result->num_rows > 0) {
                // output data of each row
                $row = $result->fetch_assoc();
                $address = $row['address'];
                // echo $address;
                echo'
                <p class="h4 p-0 m-0">Address: '.$address.'</p>
                ';
                
              } else {
                echo "0 results";
              }




              //   echo "$order_id";
              $sel_rev = "SELECT * FROM `order_items` WHERE `order_id`='$order_id'";
              $result_2 = $conn->query($sel_rev);

              if ($result_2->num_rows > 0) {

                echo'
                  <p class="h4 fw-bold text-uppercase py-4 px-0">Products</p>
                ';
                // output data of each row
                $i = 1;
                while($row = $result_2->fetch_assoc()) {



                  $product_id = $row['product_id'];
                  $sel_pro = "SELECT * FROM `products` WHERE `id`='$product_id'";
                  $result_3 = $conn->query($sel_pro);

                  if($result_3->num_rows > 0){
                    while($row_2=$result_3->fetch_assoc()){
                      echo'
                        <div class="cart-product card p-0">
                        <div class="row g-0">
                          <div class="col-md-4">
                            <img src="images/'.$row_2['image_1'].'" class="img-fluid rounded-start" alt="...">
                          </div>
                          <div class="col-md-8">
                            <div class="card-body">
                              <p class="h2 card-title">'.$row_2['name'].'</p>
                              <p class="h5 fw-light card-text">'.$row_2['discription'].'</p>
                              <p class="card-text p-0 m-0">Price:- '.$row_2['price'].'$</p>
                              <p class="card-text "><small class="text-body-secondary text-capitalize">Category:- '.$row_2['categories'].'</small></p>
                              <div class="justify-content-between d-flex">
                                <a class="btn btn-outline-dark text-capitalize rounded-0 py-2 px-3" href="single_product.php?product_id='.$row['product_id'].'"><p class="m-0 p-0 text-uppercase">View product</p></a>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                        ';


                    }





                  }
                  $i++;
                }
              } else {
                echo '
                <div class="alert alert-warning rounded-0 " role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i> No Product Added In Wishlist Yet.
                </div>
                ';
              }


              
            }
            
                  ?>




            </div>
          </div>
        </div>

    </div>





    <?php
    
    include "footer.php";
    
    ?>

    <script>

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
      })

    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe" crossorigin="anonymous"></script>
  </body>
</html>
  
  
  
  
  
  
  
  
  
  
  <?php
}else{
  header("location: login");
}
?>
















