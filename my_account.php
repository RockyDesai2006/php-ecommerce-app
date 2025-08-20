<?php
session_start();
if($_SESSION['user']){
  ?>






<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Account</title>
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
    </style>
  </head>
  <body>
    <?php include 'navbar.php' ?>
    <div class="mt-5 pt-5 container">
        <div class="row">
        </div>
        <div class="row py-3">
            <p class="h1 fw-bold">MY ACCOUNT</p>
            <nav  style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a class="text-black text-decoration-none" href="homepage.php">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">My Account</li>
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
            <p class="h4 fw-bold py-4">ACCOUNT INFORMATION</p>
            <div class="col">
              <p class="h5 fw-bold">Contact Information</p>
              <?php
                include'connection.php';

                if($_SESSION['user']['role']==0){

                  $id = $_SESSION['user']['id'];
                  $sel_1 = "SELECT `username`, `email` FROM `admins`  WHERE id = $id ";
                  $result = $conn->query($sel_1);
  
                  if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                      echo '<p class="p-0 m-0">'.$row['username'].'</p>';
                      echo '<p class="p-0 m-0">'.$row['email'].'</p>';
                    }
                  } else {
                    echo "0 results";
                  }
                }

                if($_SESSION['user']['role']==1){

                  $id = $_SESSION['user']['id'];
                  $sel_1 = "SELECT `username`, `email` FROM `venders`  WHERE id = $id ";
                  $result = $conn->query($sel_1);
  
                  if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                      echo '<p class="p-0 m-0">'.$row['username'].'</p>';
                      echo '<p class="p-0 m-0">'.$row['email'].'</p>';
                    }
                  } else {
                    echo "0 results";
                  }
                }

                elseif($_SESSION['user']['role']==2) {

                  $id = $_SESSION['user']['id'];
                  $sel_1 = "SELECT `username`, `email`,`address` FROM `users`  WHERE id = $id ";
                  $result = $conn->query($sel_1);
  
                  if ($result->num_rows > 0) {
                    $row = $result->fetch_assoc();
                    $address = $row['address'];
                    echo '<p class="p-0 m-0">Name - '.$row['username'].'</p>';
                    echo '<p class="p-0 m-0">Email - '.$row['email'].'</p>';
                    
                  } else {
                    echo "0 results";
                  }
                }
                 
              ?>

              <a href="account_info" class="text-black">Edit</a>
              <a href="account_info" class="text-black">Change Password</a>
              <?php
              
              if($_SESSION['user']['role']==1){

                $id = $_SESSION['user']['id'];
                $sel_1 = "SELECT `username`, `email`,`wallet` FROM `venders`  WHERE id = $id ";
                $result = $conn->query($sel_1);

                if ($result->num_rows > 0) {
                  while($row = $result->fetch_assoc()) {
                    // echo '<p class="p-0 m-0">'.$row['username'].'</p>';
                    // echo '<p class="p-0 m-0">'.$row['email'].'</p>';
                    echo '
                      <div class="mt-5">
                        <p class="h5 fw-bold">Wallet</p>
                        <p class="p-0 m-0">Total Money: '.$row['wallet'].'$</p>
                      </div>
                    ';
                  }
                } else {
                  echo "0 results";
                }
              }
              
              
              
              ?>

              
            </div>
            <?php
              if($_SESSION['user']['role']==0){

              }else{
                ?>
                <div class="col">
                  <p class="h5 fw-bold">Newsletter</p>
                  <p class="p-0 m-0">You aren't subscribed to our newsletter.</p>
                  <a href="" class="text-black">Edit</a>
                </div>
                <?php

              }
            ?>
            
            </div>
            <div class="row">
            <?php
    
              if($_SESSION['user']['role']==2){
                ?>
                  <div class="container ">
                    <p class="h4 fw-bold py-4">ADDRESS BOOK</p>
                    <div class="row">
                      <div class="col-sm-6">
                        <p class="h5 fw-bold">Default Shipping Address</p>
                        <?php
                        echo '<p class="p-0 m-0">Address - '.$address.'</p>';
                        ?>
                        <a href="account_info" class="text-black">Edit Address</a>
                      </div>
                    </div>
                  </div>
                <?php
              
              
              ?>
            </div>
            <div class="row container">
            <?php
                  $user_id = $_SESSION['user']['id'];
                  $sel_rev = "SELECT * FROM `orders` WHERE `user_id`='$user_id'";
                  $result_2 = $conn->query($sel_rev);
    
                  if ($result_2->num_rows > 0) {
                    echo'
                    <p class="h4 fw-bold text-uppercase py-4 px-0" id="my_product_list">My Orders</p>
                    
                    <table class="table table-striped fnt border border-secondary-subtle w-100 border-opacity-10 ">
                        <thead>
                        <tr>
                        <th scope="col"><p class="p-0 m-0">Order No.</p></th>
                        <th scope="col"><p class="p-0 m-0">Sub-Total</p></th>
                        <th scope="col"><p class="p-0 m-0">Total</p></th>
                        <th scope="col"><p class="p-0 m-0">Order Date</p></th>
                        <th scope="col"><p class="p-0 m-0">Payment Status</p></th>
                        <th scope="col"><p class="p-0 m-0">Order Status</p></th>
                        <th scope="col"><p class="p-0 m-0">Order</p></th>
                        <th scope="col"><p class="p-0 m-0">Products</p></th>
                        
    
                        </tr>
                        </thead>
                        <tbody>
                        ';
                        // output data of each row
                        $i = 1;
                        while($row = $result_2->fetch_assoc()) {
                          echo '
                          
                          <tr>
                          <th scope="row"><p class="p-0 m-0">'.$i.'</p></th>
                          <td><p class="p-0 m-0">'.$row['sub_total'].'$</p></td>
                          <td><p class="p-0 m-0">'.$row['total'].'$</p></td>
                          <td><p class="p-0 m-0">'.date('M d,Y', strtotime($row['order_date'])).'</p></td>
                          <td><p class="p-0 m-0">'.$row['payment_status'].'</p></td>
                          <td><p class="p-0 m-0">'.$row['order_status'].'</p></td>
                          <td>
                              <a type="submit" class="action_table border-0"><em>Cancel</em></a>
                          </td>
                          <td>
                            <form action="order_items" method="post">
                              <input type="text" class="d-none" name="order_id" value="'.$row["id"].'">
                              <a type="submit" class="action_table border-0" href="order_items.php?order_id='.$row["id"].'" ><em>View</em></a>
                            </form>
                          </td>
                          </tr>';
                          $i++;
    
                        }
                        echo'
                        </tbody>
                        </table>
                        ';
    
    
                      
                  }else{
                    echo '
                        <div class="alert alert-warning rounded-0 " role="alert">
                        <i class="bi bi-exclamation-triangle-fill"></i> You have no ordered anything.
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

