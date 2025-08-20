<?php
session_start();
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
      .ccc{
        display: block;
        background-color: white;
        position: absolute;
        width: 100%;
        top: 731px;
        height: 70px;
      }

      .w-80{
        width:90%;
      }

      .ihov{
        transition: font-size 0.6s;
        overflow: hidden;
      }

      .img-hov{
        background-color: white;
        transition: all 0.6s;
      }

      .ihov:hover .img-hov{
          transform: scale(115%);
      }

      .wish-logo-hov:hover{
        color: red;
        cursor: pointer;
      }

      .c-p{
        cursor: pointer;
      }

      a:hover{
        cursor: pointer;
      }

      .card-btns {
        height: 0px;
        transition: height 0.2s;
      }

      .btn-dark {
        --bs-btn-color: #fff;
        --bs-btn-bg: #fff;
        --bs-btn-border-color: #fff;
        --bs-btn-hover-color: #fff;
        --bs-btn-hover-bg: #fff;
        --bs-btn-hover-border-color: #fff;
        --bs-btn-focus-shadow-rgb: 66,70,73;
        --bs-btn-active-color: #fff;
        --bs-btn-active-bg: #fff;
        --bs-btn-active-border-color: #fff;
        --bs-btn-active-shadow: inset 0 3px 5px rgba(0, 0, 0, 0.125);
        --bs-btn-disabled-color: #fff;
        --bs-btn-disabled-bg: #fff;
        --bs-btn-disabled-border-color: #fff;
      }

      .best-selling-card:hover .card-btns{
          height: 8%;
      }

      .best-selling-card:hover .btn-dark {
          --bs-btn-color: #fff;
          --bs-btn-bg: #212529;
          --bs-btn-border-color: #212529;
          --bs-btn-hover-color: #fff;
          --bs-btn-hover-bg: #424649;
          --bs-btn-hover-border-color: #373b3e;
          --bs-btn-focus-shadow-rgb: 66,70,73;
          --bs-btn-active-color: #fff;
          --bs-btn-active-bg: #4d5154;
          --bs-btn-active-border-color: #373b3e;
          --bs-btn-active-shadow: inset 0 3px 5px rgba(0, 0, 0, 0.125);
          --bs-btn-disabled-color: #fff;
          --bs-btn-disabled-bg: #212529;
          --bs-btn-disabled-border-color: #212529;
      }


      .btn-dark-1 {
          --bs-btn-color: #fff;
          --bs-btn-bg: #212529;
          --bs-btn-border-color: #212529;
          --bs-btn-hover-color: #fff;
          --bs-btn-hover-bg: #424649;
          --bs-btn-hover-border-color: #373b3e;
          --bs-btn-focus-shadow-rgb: 66,70,73;
          --bs-btn-active-color: #fff;
          --bs-btn-active-bg: #4d5154;
          --bs-btn-active-border-color: #373b3e;
          --bs-btn-active-shadow: inset 0 3px 5px rgba(0, 0, 0, 0.125);
          --bs-btn-disabled-color: #fff;
          --bs-btn-disabled-bg: #212529;
          --bs-btn-disabled-border-color: #212529;
        }

      .cat-img-hov{
        transition: padding 0.6s;
        height: 10%;
      }

      .cat-img-hov:hover{
        cursor: pointer;
      }

      .cat-text-hov{
        color: black;
        transition: color 0.3s;
      }
      
      .cat-text-hov:hover{
        color: red;
      }
      
      .btn-white {
          --bs-btn-color: #000;
          --bs-btn-bg: #fff;
          --bs-btn-border-color: #fff;
          --bs-btn-hover-color: #fff;
          --bs-btn-hover-bg: #000;
          --bs-btn-hover-border-color: #000;
          --bs-btn-focus-shadow-rgb: 49,132,253;
          --bs-btn-active-color: #000;
          --bs-btn-active-bg: #fff;
          --bs-btn-active-border-color: #fff;
          --bs-btn-active-shadow: inset 0 3px 5px rgba(0, 0, 0, 0.125);
          --bs-btn-disabled-color: #fff;
          --bs-btn-disabled-bg: #fff;
          --bs-btn-disabled-border-color: #fff;
      }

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

      .action_table_white{
            color: white;
            transition: color 0.3s;
        }

        .action_table_white:hover{
            color: red;
        }

        .action_table{
            color: black;
            transition: color 0.3s;
        }

        .action_table:hover{
            color: red;
        }


        .carousel-control-prev-icon {
            background-color: black;
            border-radius: 11px;
           
        }

        .carousel-control-next-icon {
            background-color: black;
            border-radius: 11px;
        }

        .fit-con{
          width: fit-content;
        }

    </style>

  </head>
  <body>
    <?php include 'navbar.php' ?>
    <?php include 'connection.php' ?>

    <div class="carousel-inner owl-carousel">
      <div class="active item">
        <img src="images/img-1.jpg" class="d-block w-100" alt="...">
        <div class="carousel-caption d-none d-md-block w-50 " style="position: absolute;top: 264px;left: 80px;">
          <p class="text-uppercase text-black fw-light p-0 m-0">----- summer 2023 -----</p>
          <p class="h1 text-uppercase display-2 fw-bold text-black">Hello new season</p>
          <p class="text-uppercase text-black">Limited time offer - up to 60% off % free shipping</p>
          <a class="btn btn-outline-dark rounded-0 text-uppercase p-3 px-5" href="products">Discover now</a>
        </div>
      </div>

      <div class="item">
        <img src="images/img-2.png" class="d-block w-100" alt="...">
        <div class="carousel-caption d-none d-md-block w-50 " style="position: absolute;top: 264px;left: 80px;">
          <p class="text-uppercase text-black fw-light p-0 m-0">----- summer 2023 -----</p>
          <p class="h1 text-uppercase display-2 fw-bold text-black">Spring Sale 30%</p>
          <p class="text-uppercase text-black">Limited time offer - up to 70% off % free shipping</p>
          <a class="btn btn-outline-dark rounded-0 text-uppercase p-3 px-5" href="products">Discover now</a>
        </div>
      </div>

      <div class="item">
        <img src="images/img-3.png" class="d-block w-100" alt="...">
        <div class="carousel-caption d-none d-md-block w-50 " style="position: absolute;top: 264px;left: 80px;">
          <p class="text-uppercase text-black fw-light p-0 m-0">----- summer 2023 -----</p>
          <p class="h1 text-uppercase display-2 fw-bold text-black">sale of this week</p>
          <p class="text-uppercase text-black">Limited time offer - up to 50% off % free shipping</p>
          <a class="btn btn-outline-dark rounded-0 text-uppercase p-3 px-5" href="products">Discover now</a>
        </div>
    </div>
    </div>
    <span class="ccc z-3 d-none d-lg-block"></span>
    

    <div class="container my-5">
      <div class="row align-items-center">
        <div class="col-sm-4">
          <div class="card bg-white rounded-0 ihov border-0 text-black ">
          <img src="images/img-4.jpg" class="card-img img-hov rounded-0" alt="...">
          <div class="card-img-overlay d-flex align-items-center">
            <div class=" card-title m-auto text-center w-md-50 text-uppercase nav-underline">
              <p class="h3 fw-bold">NEW HORIZONS</p>
              <a href="products" class="nav-link pt-2 m-auto fit-con w-md-50">Shop Now</a>
            </div>
          </div>
          </div>
        </div>
        <div class="col-sm-4">
          <div class="card bg-white rounded-0 ihov border-0 text-black ">
          <img src="images/img-5.jpg" class="card-img img-hov rounded-0" alt="..." >
          <div class="card-img-overlay d-flex  align-items-center">
            <div class=" card-title m-auto text-center w-md-50 text-uppercase nav-underline">
              <p class="h3 fw-bold">Summer Hats</p>
              <a href="products" class="nav-link pt-2 m-auto fit-con w-md-50">Shop Now</a>
            </div>
          </div>
        </div>
        </div>
        <div class="col-sm-4">
        <div class="card bg-white rounded-0 ihov border-0 text-black rounded-0">
          <img src="images/imageh31.jpg" class="card-img img-hov rounded-0" alt="..." style="height: 416px;">
          <div class="card-img-overlay d-flex  align-items-center">
            <div class=" card-title m-auto text-center text-uppercase nav-underline">
              <p class="w-100">Free delivery for Uomo members</p>
              <p class="h3 fw-bold w-md-75 m-auto ">PROMOTIONS UP TO 10% OFF</p>
              <div class="w-50 m-auto"><a href="products" class="nav-link pt-2 fit-con m-auto w-md-50">See More</a></div>
            </div>
          </div>
        </div>
        </div>
    </div>


    

      

      <?php

                $sel_product_1 = "SELECT * FROM `products`";
                $sel_product_2 = "SELECT * FROM `products`";

                $result_1 = $conn->query($sel_product_1);
                $result_2 = $conn->query($sel_product_2);

                if ($result_1->num_rows > 0) {
                echo '
                <div class="container">
                  <div class="row">
                    <p class="h1 fw-bold text-center my-5">BEST SELLING</p>
                  </div>
                <div class="row d-flex owl-carousel-1 owl-theme">
                ';
                // output data of each row
                
                while($row_1 = $result_1->fetch_assoc()) {
                    
                    echo '
                    
                    <div class="item best-selling-card">
                      <a class="card border-0 ihov rounded-0" href="single_product.php?product_id='.$row_1['id'].'">
                        <img src="images/'.$row_1['image_1'].'" class="card-img-top img-hov img-fluid rounded-0" style="height: 376px; width: 311px;">
                        
                        <div class="card-img-overlay">';

                        if(isset($_SESSION['user'])){
                          echo'
                          <div class="bg-white d-inline-block rounded-circle p-1 px-2 wish-logo-hov"><i class="bi bi-suit-heart"></i></div>
                          ';
                        }else{
                          echo'
                          <div class="bg-white d-inline-block rounded-circle p-1 px-2 wish-logo-hov action_table" href="login"><i class="bi bi-suit-heart"></i></div>
                          ';
                        }
                        echo'
                        </div>
                      </a>
                      <div class="d-flex">';
                        if(isset($_SESSION['user'])){
                          if($_SESSION['user']['role']==2){
                            echo'
                            <a type="button" class="btn btn-dark rounded-0 m-0 w-50 text-uppercase" href="add_to_cart.php?stock=1&product_id_cart='.$row_1['id'].'"><p class="p-0 m-0">Add to Cart</p></a>
                            ';
                          }
                          else {
                            echo'
                            <a type="button" class="btn btn-dark rounded-0 m-0 w-50 text-uppercase"><p class="p-0 m-0">Add to Cart</p></a>
                            ';
                          }
                        }else{
                          echo'
                          <a class="btn btn-dark rounded-0 m-0 w-50 text-uppercase" href="login"><p class="p-0 m-0">Add to Cart</p></a>
                          ';
                        }
                        echo'
                            
                        <a type="button" class="btn btn-dark rounded-0 m-0 w-50 text-uppercase" data-bs-toggle="modal" data-bs-target="#'.$row_1['id'].'_Modal"><p class="p-0 m-0">quick view</p></a>

                      </div>
                      <div class="h5">
                        <p class="badge bg-white p-0 m-0 text-danger text-capitalize">'.$row_1['categories'].'</p>
                        <a class="text-black d-block" href="single_product.php?product_id='.$row_1['id'].'">'.$row_1['name'].'</a>
                        <p class="text-secondary">$'.$row_1['price'].'</p>
                      </div>
                    </div>
                    
                    ';
                    
                }
                echo '
                  </div>
                </div>
                ';
                } else {
                echo "0 results";
                }



                

                if ($result_2->num_rows > 0) {
                
                while($row_2 = $result_2->fetch_assoc()) {
                    
                    echo '
                    
                  <div class="modal fade rounded-0 " id="'.$row_2['id'].'_Modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog rounded-0 modal-dialog-centered modal-lg">
                      <div class="modal-content rounded-0">
                        <div class="modal-header rounded-0" >
                          <p class="h1 modal-title fs-5" id="exampleModalLabel">'.$row_2['name'].'</p>
                          <button type="button" class="btn-close focus-ring focus-ring-dark" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-0">
                          <div class="row m-0">
                            <div class="col-5 m-0 p-0">

                              <div id="carouselExample_'.$row_2['id'].'" class="carousel slide m-0">
                              <div class="carousel-inner m-0">
                                <div class="carousel-item active">
                                  <img src="images/'.$row_2['image_1'].'" class="d-block img-fluid">
                                </div>
                                <div class="carousel-item">
                                  <img src="images/'.$row_2['image_2'].'" class="d-block img-fluid">
                                </div>
                                <div class="carousel-item">
                                  <img src="images/'.$row_2['image_3'].'" class="d-block img-fluid">
                                </div>
                                <div class="carousel-item">
                                  <img src="images/'.$row_2['image_4'].'" class="d-block img-fluid">
                                </div>
                              </div>
                              <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample_'.$row_2['id'].'" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                              </button>
                              <button class="carousel-control-next" type="button" data-bs-target="#carouselExample_'.$row_2['id'].'" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                              </button>
                              </div>


                            </div>

                            <div class="col-7 p-3">

                              <p class="h1 text-dark text-capitalize p-0 m-0">'.$row_2['name'].'</p>
                              <p class="h4 text-dark p-0 m-0">$'.$row_2['price'].'</p>
                              <p class="text-secondary p-0 m-0">'.$row_2['discription'].'</p>

                              <form method="post" action="add_to_cart.php" class="my-3 d-flex">
                                <input type="text" name="product_id_cart" value="'.$row_2['id'].'" class="d-none">
                                <input type="number" name="stock" min="1" max="' . $row_2["stocks"] . '" value="1" class="form-control focus-ring focus-ring-dark w-25 rounded-0 p-3 border border-dark-subtle" id="recipient-name" required>';
                                if (isset($_SESSION['user'])) {
                                  if($_SESSION['user']['role']==2){
                                    echo '<button type="submit" id="button" class="btn btn-dark-1 rounded-0 w-75 p-3 mx-3 ft">ADD TO CART</button>';
                                  }
                                  else {
                                    echo '<a class="btn btn-dark-1 rounded-0 w-75 p-3 mx-3 ft">ADD TO CART</a>';
                                  }
                                } else {
                                  echo '<a class="btn btn-dark-1 rounded-0 w-75 p-3 mx-3 ft" href="login_form.php">LOGIN TO ADD TO CART</a>';
                                }
                                echo '
                              </form>

                            <div class="d-block pb-4">
                              <p class="text-capitalize text-secondary p-0 m-0">availability: <emp class="text-black">'.$row_2['stocks'].' (stocks)</emp></p>
                              <p class="text-capitalize text-secondary p-0 m-0">categories: <emp class="text-black">'.$row_2['categories'].'</emp></p>
                            </div>
                              
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                    
                    ';
                    
                }
                }

      ?>
      
    <div class="container">
      <p class="h1 text-black fw-bold text-center text-uppercase py-5 m-0">shop by category</p>
      <div class="row d-flex owl-carousel-1 owl-theme">
        <?php

          $sel_cat = "SELECT `id`, `category_name`, `image` FROM `product_category`";
          $result_cat = $conn->query($sel_cat);
          if($result_cat->num_rows > 0){
            while($row_cat = $result_cat->fetch_assoc()){
              echo'
              <div class="item" >
                <div class="cate" style="overflow:hidden;">
                  <a class="ihov" href="product_by_cat.php?cat='.$row_cat['category_name'].'" >
                    <img src="images/'.$row_cat['image'].'" class="img-fluid img-hov" style="height:334px;">
                  </a>
                </div>
                <a class="fw-bold h5 text-center d-block text-uppercase cat-text-hov p-3" href="product_by_cat.php?cat='.$row_cat['category_name'].'">'.$row_cat['category_name'].'</a>
              </div>

              ';
            }
          }
        ?>
      </div>
    </div>
  </div>

    <div class="card text-bg-dark rounded-0">
      <img src="images/season.jpg" class="card-img rounded-0" alt="...">
      <div class="card-img-overlay align-items-center justify-content-center m-auto d-flex w-md-50 flex-column ">
        <p class="h1  fw-bold card-title text-center text-uppercase">New season</p>
        <p class="card-title text-center  text-uppercase">New Collection Release</p>
        <a class="btn btn-white rounded-0 py-2 px-4" href="products"><i class="bi bi-dash-lg"></i> Shop Now</a>
      </div>
    </div>

    

      <?php
        $sel_product_1 = "SELECT * FROM `products`";
        $sel_product_2 = "SELECT * FROM `products`";

        $result_1 = $conn->query($sel_product_1);
        $result_2 = $conn->query($sel_product_2);

        if ($result_1->num_rows > 0) {
        echo '
        <div class="container pb-5">
          <div class="row">
            <p class="h1 fw-bold text-center my-5">BEST SELLING</p>
          </div>
        <div class="row d-flex owl-carousel-1 owl-theme">
        ';
        // output data of each row
        
        while($row_1 = $result_1->fetch_assoc()) {
            
            echo '
            
            <div class="item best-selling-card">
              <a class="card border-0 ihov rounded-0" href="single_product.php?product_id='.$row_1['id'].'">
                <img src="images/'.$row_1['image_1'].'" class="card-img-top img-hov img-fluid rounded-0" style="height: 376px; width: 311px;">
                <div class="card-img-overlay">';

                if(isset($_SESSION['user'])){
                  echo'
                  <div class="bg-white d-inline-block rounded-circle p-1 px-2 wish-logo-hov"><i class="bi bi-suit-heart"></i></div>
                  ';
                }else{
                  echo'
                  <div class="bg-white d-inline-block rounded-circle p-1 px-2 wish-logo-hov action_table" href="login_form.php"><i class="bi bi-suit-heart"></i></div>
                  ';
                }
                echo'
                </div>
              </a>
              <div class="d-flex">';
              if(isset($_SESSION['user'])){
                if($_SESSION['user']['role']==2){
                  echo'
                  <a type="button" class="btn btn-dark rounded-0 m-0 w-50 text-uppercase" href="add_to_cart.php?stock=1&product_id_cart='.$row_1['id'].'"><p class="p-0 m-0">Add to Cart</p></a>
                  ';
                }
                else {
                  echo'
                  <a type="button" class="btn btn-dark rounded-0 m-0 w-50 text-uppercase"><p class="p-0 m-0">Add to Cart</p></a>
                  ';
                }
              }else{
                echo'
                <a class="btn btn-dark rounded-0 m-0 w-50 text-uppercase" href="login_form.php"><p class="p-0 m-0">Add to Cart</p></a>
                ';
              }
              echo'
                  
              <a type="button" class="btn btn-dark rounded-0 m-0 w-50 text-uppercase" data-bs-toggle="modal" data-bs-target="#'.$row_1['id'].'_Modal"><p class="p-0 m-0">quick view</p></a>

              </div>
              <div class="h5">
                <p class="badge bg-white p-0 m-0 text-danger text-capitalize">'.$row_1['categories'].'</p>
                <a class="text-black d-block" href="single_product.php?product_id='.$row_1['id'].'">'.$row_1['name'].'</a>
                <p class="text-secondary">$'.$row_1['price'].'</p>
              </div>
            </div>
            
            ';
            
        }
        echo '
          </div>
        </div>
        ';
        } else {
        echo "0 results";
        }



        

        if ($result_2->num_rows > 0) {
        
        while($row_2 = $result_2->fetch_assoc()) {
            
            echo '
            
          <div class="modal fade rounded-0 " id="'.$row_2['id'].'_Modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog rounded-0 modal-dialog-centered modal-lg">
              <div class="modal-content rounded-0">
                <div class="modal-header rounded-0" >
                  <p class="h1 modal-title fs-5" id="exampleModalLabel">'.$row_2['name'].'</p>
                  <button type="button" class="btn-close focus-ring focus-ring-dark" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0">
                  <div class="row m-0">
                    <div class="col-5 m-0 p-0">

                      <div id="carouselExample_'.$row_2['id'].'" class="carousel slide m-0">
                      <div class="carousel-inner m-0">
                        <div class="carousel-item active">
                          <img src="images/'.$row_2['image_1'].'" class="d-block img-fluid">
                        </div>
                        <div class="carousel-item">
                          <img src="images/'.$row_2['image_2'].'" class="d-block img-fluid">
                        </div>
                        <div class="carousel-item">
                          <img src="images/'.$row_2['image_3'].'" class="d-block img-fluid">
                        </div>
                        <div class="carousel-item">
                          <img src="images/'.$row_2['image_4'].'" class="d-block img-fluid">
                        </div>
                      </div>
                      <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample_'.$row_2['id'].'" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                      </button>
                      <button class="carousel-control-next" type="button" data-bs-target="#carouselExample_'.$row_2['id'].'" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                      </button>
                      </div>


                    </div>

                    <div class="col-7 p-3">

                      <p class="h1 text-dark text-capitalize p-0 m-0">'.$row_2['name'].'</p>
                      <p class="h4 text-dark p-0 m-0">$'.$row_2['price'].'</p>
                      <p class="text-secondary p-0 m-0">'.$row_2['discription'].'</p>

                      <form method="post" action="add_to_cart.php" class="my-3 d-flex">
                                <input type="text" name="product_id_cart" value="'.$row_2['id'].'" class="d-none">
                                <input type="number" name="stock" min="1" max="' . $row_2["stocks"] . '" value="1" class="form-control focus-ring focus-ring-dark w-25 rounded-0 p-3 border border-dark-subtle" id="recipient-name" required>';
                                if (isset($_SESSION['user'])) {
                                  if($_SESSION['user']['role']==2){
                                    echo '<button type="submit" id="button" class="btn btn-dark-1 rounded-0 w-75 p-3 mx-3 ft">ADD TO CART</button>';
                                  }
                                  else {
                                    echo '<a class="btn btn-dark-1 rounded-0 w-75 p-3 mx-3 ft">ADD TO CART</a>';
                                  }
                                } else {
                                  echo '<a class="btn btn-dark-1 rounded-0 w-75 p-3 mx-3 ft" href="login_form.php">LOGIN TO ADD TO CART</a>';
                                }
                                echo '
                              </form>

                    <div class="d-block pb-4">
                      <p class="text-capitalize text-secondary p-0 m-0">availability: <emp class="text-black">'.$row_2['stocks'].' (stocks)</emp></p>
                      <p class="text-capitalize text-secondary p-0 m-0">categories: <emp class="text-black">'.$row_2['categories'].'</emp></p>
                    </div>

                    
                      

                      
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
            
            ';
            
        }
        }


      ?>

        

     

    <?php 
      include'footer.php'; 
    ?>


    



    <script>

      $(document).ready(function(){
        
        window.addEventListener("scroll",function(){
            var sval = window.pageYOffset / (document.body.offsetHeight - window.innerHeight)
            // console.log(sval);
            // console.log(window.pageYOffset)
            // console.log(document.body.offsetHeight)
            // console.log(window.innerHeight)

            if(window.pageYOffset >= 200){
              var nav_bar = document.getElementById('nav_bar')
              // console.log(nav_bar)
              nav_bar.classList.remove('bg-tp')
              nav_bar.classList.add("bg-white")
            }

            if(window.pageYOffset < 200){
              var nav_bar = document.getElementById('nav_bar')
              nav_bar.classList.remove("bg-white")
              nav_bar.classList.add('bg-tp')
            }
          }
        );

        

        var owl = $('.owl-carousel');

        owl.owlCarousel({
            items:1,
            loop:true,
            margin:0,
            autoplay:true,
            autoplayTimeout:5000,
            animateOut: 'fadeOut',
            autoplayHoverPause:false
        });
        $('.play').on('click',function(){
            owl.trigger('play.owl.autoplay',[5000])
        })
        $('.stop').on('click',function(){
            owl.trigger('stop.owl.autoplay')
        })

        $('.owl-carousel-1').owlCarousel({
            loop:true,
            margin:10,
            responsiveClass:true,
            responsive:{
                0:{
                    items:1,
                    nav:false
                },
                600:{
                    items:2,
                    nav:false
                },
                1000:{
                    items:4,
                    nav:false,
                    loop:false
                }
            }
        })

      })

      
    </script>
    <script src="OwlCarousel2-2.3.4/docs/assets/vendors/jquery.min.js"></script>
    <script src="OwlCarousel2-2.3.4/dist/owl.carousel.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe" crossorigin="anonymous"></script>
  </body>
</html>