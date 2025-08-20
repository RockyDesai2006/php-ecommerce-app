
<?php
session_start();
include "connection.php";

if($_SESSION['user']){
  ?>
  
  
  



  <!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php
        echo '<title>My Cart</title>';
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

    .btn-outline-dark{
      margin-bottom: 1%;
      margin-top: 1%;
      box-shadow: 0px 0px 0px grey;
      transition: all 0.2s;
    }

    .btn-outline-dark:hover{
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
    <?php include 'navbar.php' ?>
    
    <div class="mt-5 pt-5 container">
        <div class="row">
        </div>
        <div class="row py-3">
            <p class="h1 fw-bold text-uppercase">My Cart</p>
            <nav  style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a class="text-black text-decoration-none" href="homepage.php">Home</a></li>
              <li class="breadcrumb-item"><a class="text-black text-decoration-none" href="my_account.php">My Account</a></li>
              <?php
                echo '<li class="breadcrumb-item active" aria-current="page">My Cart</li>';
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

            <audio id="hover_sound_effect">
              <source src="hover_sound_new.mp3" type="audio/mp3">
            </audio>
          </div>
          <div class="col-sm-8">
          <div class="row" id="main_row">

          

                <?php
                  $id = $_SESSION['user']['id'];
                  $sel_rev = "SELECT * FROM `cart` WHERE `user_id`='$id'";
                  $result_2 = $conn->query($sel_rev);

                  if ($result_2->num_rows > 0) {

                    echo'
                      <p class="h4 fw-bold text-uppercase py-4 px-0">My Cart</p>
                    ';
                    // output data of each row
                    $i = 1;
                    $total = 0;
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
                                <img src="images/'.$row_2['image_1'].'" class="img-fluid rounded-start" style="width: 293px; height: 354px;">
                              </div>
                              <div class="col-md-8">
                                <div class="card-body">
                                  <p class="h2 card-title">'.$row_2['name'].'</p>
                                  <p class="h5 fw-light card-text">'.$row_2['discription'].'</p>
                                  <p class="card-text p-0 m-0">Price:- '.$row_2['price'].'$</p>';
                                  $total = $total + ($row_2['price']*$row['stock']);
                                  echo'
                                  <p class="card-text p-0 m-0"><small class="text-body-secondary text-capitalize">Category:- '.$row_2['categories'].'</small></p>
                                  <p class="card-text"><small class="text-body-secondary text-capitalize">Peices to Order:- '.$row['stock'].'</small></p>
                                  ';
                                  
                                  echo'
                                  <div class="justify-content-between d-flex">
                                    <a class="btn btn-outline-dark text-capitalize rounded-0 py-2 px-3" href="single_product.php?product_id='.$row['product_id'].'"><p class="m-0 p-0 text-uppercase">View product</p></a>
                                    <a class="btn btn-outline-dark text-capitalize w-25 rounded-0 py-2 px-3" data-bs-toggle="modal" data-bs-target="#'.$row['id'].'_edit_cart_product_Modal"><p class="m-0 p-0 text-capitalize">EDIT</p></a>
                                    <a class="btn btn-outline-danger text-capitalize rounded-0 py-2 px-3" data-bs-toggle="modal" data-bs-target="#'.$row['id'].'_delete_Modal"><p class="m-0 p-0 text-capitalize">REMOVE FROM CART</p></a>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>

                          <div class="modal fade" id="'.$row['id'].'_edit_cart_product_Modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                            <form action="edit_product_from_cart.php" method="post" >
                                <div class="modal-content rounded-0">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Cart Product</h1>
                                    <button type="button" class="btn-close focus-ring focus-ring-dark" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <p class="text-capitalize">peices to order</p>
                                    <input type="number" class="stock px-4 py-3 w-100" min="1" max="'.$row_2['stocks'].'" name="stock" id="id_'.$row['id'].'" value="'.$row['stock'].'">
                                    <input class="cart_id d-none" name="cart_id" id="cart_id_'.$row['id'].'" value="'.$row['id'].'" hidden>
                                </div>
                                <div class="justify-content-between d-flex p-3">
                                    <button type="button" class="btn btn-secondary rounded-0" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-dark rounded-0">Edit</button>
                                </div>
                                </div>
                            </form>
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
                  } else {
                    echo '
                    <div class="alert alert-warning rounded-0 " role="alert">
                    <i class="bi bi-exclamation-triangle-fill"></i> No Product Added In Cart Yet.
                    </div>
                    ';
                    $dmy = 1;
                  }



                ?>


                <div class="m-0 p-0">
                    <div class="d-flex justify-content-start">
                      <form action="proceed_to_order.php" method="post" class="w-100">
                        <?php

                          $sel_address="SELECT * FROM `users` WHERE `id`='$id'";

                          $result = $conn->query($sel_address);

                          if ($result->num_rows > 0) {
                            $row = $result->fetch_assoc();
                            $address = $row['address'];
                          } else {
                            echo "0 results";
                          }




                          if(isset($dmy)==1){

                          }else{
                            echo '
                            <input name="total" class="d-none" value="'.$total.'" >
                            <input name="address" class="py-3 px-4 w-75 " placeholder="Enter your Address" value="'.$address.'" id="address">
                            <button type="submit" class="text-uppercase btn btn-dark py-3 px-5 my-4  rounded-0"><p class="p-0 m-0">Proceed to order</p></button>
                            ';
                          }

                        ?>
                      </form>
                    </div>
                  </div>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe" crossorigin="anonymous"></script>
  </body>
</html>
  
  
  
  
  
  
  
  
  
  
  
  
  
  <?php
}else{
  header("location: login");
}


?>
















