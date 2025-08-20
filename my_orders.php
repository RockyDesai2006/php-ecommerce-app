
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
    <?php
    
    if($_SESSION['user']['role']==2){
      echo '
      <title>My Orders</title>
      ';
    }else{
      echo '
      <title>All Orders</title>
      ';
    }
    
    ?>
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
    </style>
  </head>
  <body>
    <?php include 'navbar.php' ?>
    <div class="mt-5 pt-5 container">
        <div class="row">
        </div>
        <div class="row py-3">
          <?php
          if($_SESSION['user']['role']==2){
            echo '
            <p class="h1 fw-bold text-uppercase">My orders</p>
            ';
          }else{
            echo '
            <p class="h1 fw-bold text-uppercase">All orders</p>
            ';
          }
          
          
          ?>
            
            <nav  style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a class="text-black text-decoration-none" href="homepage.php">Home</a></li>
              <li class="breadcrumb-item"><a class="text-black text-decoration-none" href="my_account.php">My Account</a></li>
              <?php
              if($_SESSION['user']['role']==2){
                echo '
                <li class="breadcrumb-item active" aria-current="page">My Orders</li>
                ';
              }else{
                echo '
                <li class="breadcrumb-item active" aria-current="page">All Orders</li>
                ';
              }
              
              ?>
              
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

            if($_SESSION['user']['role']==2){

              $user_id = $_SESSION['user']['id'];
              $sel_rev = "SELECT * FROM `orders` WHERE `user_id`='$user_id'";
              $result_2 = $conn->query($sel_rev);

              if ($result_2->num_rows > 0) {
                echo'
                <p class="h4 fw-bold text-uppercase py-4 px-0" id="my_product_list">My Orders</p>

                

                <div id="table" class="m-0 p-0">

                <table class="table table-striped fnt border border-secondary-subtle w-100 border-opacity-10 ">
                    <thead>
                    <tr>
                    <th scope="col"><p class="p-0 m-0">#</p></th>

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
                      $user_id = $row['user_id'];
                      // echo $user_id;

                      $username = "SELECT * FROM `users` WHERE `id`='$user_id'";
                      $result_3 = $conn->query($username);

                      if ($result_3->num_rows > 0) {
                        // output data of each row
                        while($row_3 = $result_3->fetch_assoc()) {
                          // echo "username: ".$row_3["username"]. "<br>";
                          $username = $row_3["username"];
                        }
                      } else {
                        echo "0 results";
                      }



                      echo '
                      
                      <tr>
                      <th scope="row"><p class="p-0 m-0">'.$i.'</p></th>

                      <td><p class="p-0 m-0">'.$row['sub_total'].'$</p></td>
                      <td><p class="p-0 m-0">'.$row['total'].'$</p></td>
                      <td><p class="p-0 m-0">'.date('M d,Y', strtotime($row['order_date'])).'</p></td>
                      <td><p class="p-0 m-0">';
                      if($row['payment_status']=='Completed'){
                        echo $row['payment_status'];
                      }else{
                        echo '<a href="pay_now.php?rzp_order_id='.$row['razorpay_order_id'].'" type="submit" class="action_table border-0"><em>Pay Now!</em></a>';
                      }
                      echo '
                      </p></td>
                      <td><p class="p-0 m-0">'.$row['order_status'].'</p></td>
                      <td>';
                      if($row['order_status']=='pending'){
                        echo'<a type="submit" class="action_table border-0"><em>Cancel</em></a>';
                      }elseif ($row['order_status']=='canceled') {
                        echo'<p class="p-0 m-0 border-0"><em>Canceled</em></p>';
                      }else{
                        echo'<p  class="p-0 m-0 border-0"><em>Completed</em></p>';
                      }
                      echo'
                      </td>
                      <td>
                        <a class="action_table border-0" href="order_items.php?order_id='.$row["id"].'"><em>View</em></a>
                      </td>
                      </tr>';
                      $i++;
                    }
                    echo'
                    </tbody>
                    </table>

                    </div>
                    ';


                  
              }else{
                echo '
                    <div class="alert alert-warning rounded-0 " role="alert">
                    <i class="bi bi-exclamation-triangle-fill"></i> You have no ordered anything.
                    </div>  
                    
                    ';

              }


              
            }
            elseif ($_SESSION['user']['role']==1) {
              $vender_id = $_SESSION['user']['id'];
              $search_id = ','.$vender_id.',';
              // echo $vender_id;
              $sel_rev = "SELECT * FROM `orders` WHERE `vender_id` LIKE '%{$search_id}%'";
              $result_2 = $conn->query($sel_rev);

              if ($result_2->num_rows > 0) {
                




                echo'
                <p class="h4 fw-bold text-uppercase py-4 px-0" id="my_product_list">All Orders</p>

                

                <div id="table" class="m-0 p-0">

                <table class="table table-striped fnt border border-secondary-subtle w-100 border-opacity-10 ">
                    <thead>
                    <tr>
                    <th scope="col"><p class="p-0 m-0">#</p></th>
                    <th scope="col"><p class="p-0 m-0">User</p></th>
                    <th scope="col"><p class="p-0 m-0">Sub-Total</p></th>
                    <th scope="col"><p class="p-0 m-0">Total</p></th>
                    <th scope="col"><p class="p-0 m-0">Order Date</p></th>
                    <th scope="col"><p class="p-0 m-0">Payment Status</p></th>
                    <th scope="col"><p class="p-0 m-0">Order Status</p></th>
                    <th scope="col"><p class="p-0 m-0">Products</p></th>
                    </tr>
                    </thead>
                    <tbody>
                    ';
                    // output data of each row
                    $i = 1;
                    while($row = $result_2->fetch_assoc()) {
                      $venders = $row['vender_id'];
                      $user_id = $row['user_id'];
                      // echo $user_id;

                      $username = "SELECT * FROM `users` WHERE `id`='$user_id'";
                      $result_3 = $conn->query($username);

                      if ($result_3->num_rows > 0) {
                        // output data of each row
                        while($row_3 = $result_3->fetch_assoc()) {
                          // echo "username: ".$row_3["username"]. "<br>";
                          $username = $row_3["username"];
                        }
                      } else {
                        echo "0 results";
                      }



                      echo '
                      
                      <tr>
                      <th scope="row"><p class="p-0 m-0">'.$i.'</p></th>
                      <td><p class="p-0 m-0">'.$username.'</p></td>
                      <td><p class="p-0 m-0">'.$row['sub_total'].'$</p></td>
                      <td><p class="p-0 m-0">'.$row['total'].'$</p></td>
                      <td><p class="p-0 m-0">'.date('M d,Y', strtotime($row['order_date'])).'</p></td>
                      <td><p class="p-0 m-0">'.$row['payment_status'].'</p></td>
                      <td><p class="p-0 m-0">'.$row['order_status'].'</p></td>
                      <td>
                        <a class="action_table border-0" href="order_items.php?order_id='.$row["id"].'"><em>View</em></a>
                      </td>
                      </tr>';
                      $i++;
                    }
                    echo'
                    </tbody>
                    </table>
                    </div>
                    ';
                    // $insert_data = implode("','", $venders);
                    // echo $insert_data;


                  
              }else{
                echo '
                    <div class="alert alert-warning rounded-0 " role="alert">
                    <i class="bi bi-exclamation-triangle-fill"></i> You have no ordered anything.
                    </div>  
                    
                    ';

              }
            }
            elseif ($_SESSION['user']['role']==0) {
              $sel_rev = "SELECT * FROM `orders` ";
              $result = $conn->query($sel_rev);

              if ($result->num_rows > 0) {
                echo'
                <p class="h4 fw-bold text-uppercase py-4 px-0" id="my_product_list">All Orders</p>

                <form method="post" class="d-flex mb-3 w-100 m-0 p-0">
                  <input type="text" id="filter" class="me-3  form-control border-2 focus-ring focus-ring-dark border-secondary rounded-0" placeholder="Search Username">
                  <button class="btn btn-outline-dark rounded-0" type="button">Search</button>
                </form>

                <div id="table" class="m-0 p-0">

                <table class="table table-striped fnt border border-secondary-subtle w-100 border-opacity-10 ">
                    <thead>
                    <tr>
                    <th scope="col"><p class="p-0 m-0">#</p></th>
                    <th scope="col"><p class="p-0 m-0">User</p></th>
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
                    while($row = $result->fetch_assoc()) {
                      $user_id = $row['user_id'];
                      // echo $user_id;

                      $username = "SELECT * FROM `users` WHERE `id`='$user_id'";
                      $result_3 = $conn->query($username);

                      if ($result_3->num_rows > 0) {
                        // output data of each row
                        while($row_3 = $result_3->fetch_assoc()) {
                          // echo "username: ".$row_3["username"]. "<br>";
                          $username = $row_3["username"];
                        }
                      } else {
                        echo "0 results";
                      }



                      echo '
                      
                      <tr>
                      <th scope="row"><p class="p-0 m-0">'.$i.'</p></th>
                      <td><p class="p-0 m-0">'.$username.'</p></td>
                      <td><p class="p-0 m-0">'.$row['sub_total'].'$</p></td>
                      <td><p class="p-0 m-0">'.$row['total'].'$</p></td>
                      <td><p class="p-0 m-0">'.date('M d,Y', strtotime($row['order_date'])).'</p></td>
                      <td><p class="p-0 m-0">'.$row['payment_status'].'</p></td>
                      <td><p class="p-0 m-0">'.$row['order_status'].'</p></td>
                      <td>
                          <button type="submit" class="action_table border-0"><em>Delete</em></button>
                      </td>
                      <td>
                        <a class="action_table border-0" href="order_items.php?order_id='.$row["id"].'"><em>View</em></a>
                      </td>
                      </tr>';
                      $i++;
                    }
                    echo'
                    </tbody>
                    </table>

                    </div>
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



            $('#filter').on('keyup', function() {
              // console.log("Rocky");
              var search = $(this)[0].value;
              console.log(search);


              $.ajax({
                type: "POST",
                url: "orders_by_search.php",
                data: {
                  'search': search
                },
                success: function(result) {
                  $('#table').html(result);
                  // console.log(result);
                }
              });

            })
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