<?php
session_start();
include "connection.php";

?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php echo '<title>Products</title>'; ?>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Ysabeau:wght@300;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="style_input_range.css">
  <link rel="stylesheet" href="owl_style_1.css">
  <script src="jq.js"></script>
  <link rel="stylesheet" href="OwlCarousel2-2.3.4/dist/assets/owl.carousel.min.css">
  <link rel="stylesheet" href="OwlCarousel2-2.3.4/dist/assets/owl.theme.default.min.css">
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
      --bs-btn-focus-shadow-rgb: 49, 132, 253;
      --bs-btn-active-color: #fff;
      --bs-btn-active-bg: #5c5c5c;
      --bs-btn-active-border-color: #5c5c5c;
      --bs-btn-active-shadow: inset 0 3px 5px rgba(0, 0, 0, 0.125);
      --bs-btn-disabled-color: #fff;
      --bs-btn-disabled-bg: #5c5c5c;
      --bs-btn-disabled-border-color: #5c5c5c;
    }

    .btn-dark {
      --bs-btn-color: #fff;
      --bs-btn-bg: #212529;
      --bs-btn-border-color: #212529;
      --bs-btn-hover-color: #212529;
      --bs-btn-hover-bg: #fff;
      --bs-btn-hover-border-color: #373b3e;
      --bs-btn-focus-shadow-rgb: 66, 70, 73;
      --bs-btn-active-color: #fff;
      --bs-btn-active-bg: #212529;
      --bs-btn-active-border-color: #212529;
      --bs-btn-active-shadow: inset 0 3px 5px rgba(0, 0, 0, 0.125);
      --bs-btn-disabled-color: #fff;
      --bs-btn-disabled-bg: #212529;
      --bs-btn-disabled-border-color: #212529;
    }



    .action_table_white {
      color: white;
      transition: color 0.3s;
    }

    .action_table_white:hover {
      color: red;
    }

    .action_table {
      color: black;
      transition: color 0.3s;
    }

    .action_table:hover {
      color: red;
    }



    a:hover {
      cursor: pointer;
    }

    .img_hover {
      width: 124px;
      transition: all 0.5s;

    }

    .img_hover:hover {
      width: 141px;
      cursor: pointer;
    }

    .fa_1,
    .fa_2,
    .fa_3:hover {
      cursor: pointer;
    }



    .carousel-control-prev-icon {
      background-color: black;
      border-radius: 11px;

    }

    .carousel-control-next-icon {
      background-color: black;
      border-radius: 11px;
    }

    .align-items-end {
      transition: all 1s;
    }

    .w-80 {
      width: 90%;
    }

    .ihov {
      transition: font-size 0.6s;
      overflow: hidden;
    }

    .img-hov {
      background-color: white;
      transition: all 0.6s;
    }

    .ihov:hover .img-hov {
      padding: 0px;
      transform: scale(115%);
    }




    .wish-logo-hov:hover {
      color: red;
      cursor: pointer;
    }

    .c-p {
      cursor: pointer;
    }

    a:hover {
      cursor: pointer;
    }

    .card-btns {
      display: flex;
      height: 0%;
      transition: height 0.2s;
    }

    .btn-dark {
      --bs-btn-color: #fff;
      --bs-btn-bg: #fff;
      --bs-btn-border-color: #fff;
      --bs-btn-hover-color: #fff;
      --bs-btn-hover-bg: #fff;
      --bs-btn-hover-border-color: #fff;
      --bs-btn-focus-shadow-rgb: 66, 70, 73;
      --bs-btn-active-color: #fff;
      --bs-btn-active-bg: #fff;
      --bs-btn-active-border-color: #fff;
      --bs-btn-active-shadow: inset 0 3px 5px rgba(0, 0, 0, 0.125);
      --bs-btn-disabled-color: #fff;
      --bs-btn-disabled-bg: #fff;
      --bs-btn-disabled-border-color: #fff;
    }


    .best-selling-card:hover .card-btns {
      display: flex;
    }

    .best-selling-card:hover .card-btns {
      height: 8%;
    }

    .best-selling-card:hover .btn-dark {
      --bs-btn-color: #fff;
      --bs-btn-bg: #212529;
      --bs-btn-border-color: #212529;
      --bs-btn-hover-color: #fff;
      --bs-btn-hover-bg: #424649;
      --bs-btn-hover-border-color: #373b3e;
      --bs-btn-focus-shadow-rgb: 66, 70, 73;
      --bs-btn-active-color: #fff;
      --bs-btn-active-bg: #4d5154;
      --bs-btn-active-border-color: #373b3e;
      --bs-btn-active-shadow: inset 0 3px 5px rgba(0, 0, 0, 0.125);
      --bs-btn-disabled-color: #fff;
      --bs-btn-disabled-bg: #212529;
      --bs-btn-disabled-border-color: #212529;
    }

    .cat-img-hov {
      padding: 5%;
      transition: padding 0.6s;
    }

    .cat-img-hov:hover {
      padding: 0%;
      cursor: pointer;
    }

    .cat-text-hov {
      color: black;
      transition: color 0.3s;
    }

    .cat-text-hov:hover {
      color: red;
    }

    .btn-white {
      --bs-btn-color: #000;
      --bs-btn-bg: #fff;
      --bs-btn-border-color: #fff;
      --bs-btn-hover-color: #fff;
      --bs-btn-hover-bg: #000;
      --bs-btn-hover-border-color: #000;
      --bs-btn-focus-shadow-rgb: 49, 132, 253;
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
      --bs-btn-focus-shadow-rgb: 49, 132, 253;
      --bs-btn-active-color: #fff;
      --bs-btn-active-bg: #5c5c5c;
      --bs-btn-active-border-color: #5c5c5c;
      --bs-btn-active-shadow: inset 0 3px 5px rgba(0, 0, 0, 0.125);
      --bs-btn-disabled-color: #fff;
      --bs-btn-disabled-bg: #5c5c5c;
      --bs-btn-disabled-border-color: #5c5c5c;
    }

    .btn-dark-1 {
      --bs-btn-color: #fff;
      --bs-btn-bg: #212529;
      --bs-btn-border-color: #212529;
      --bs-btn-hover-color: #fff;
      --bs-btn-hover-bg: #424649;
      --bs-btn-hover-border-color: #373b3e;
      --bs-btn-focus-shadow-rgb: 66, 70, 73;
      --bs-btn-active-color: #fff;
      --bs-btn-active-bg: #4d5154;
      --bs-btn-active-border-color: #373b3e;
      --bs-btn-active-shadow: inset 0 3px 5px rgba(0, 0, 0, 0.125);
      --bs-btn-disabled-color: #fff;
      --bs-btn-disabled-bg: #212529;
      --bs-btn-disabled-border-color: #212529;
    }

    .action_table_white {
      color: white;
      transition: color 0.3s;
    }

    .action_table_white:hover {
      color: red;
    }

    .action_table {
      color: black;
      transition: color 0.3s;
    }

    .action_table:hover {
      color: red;
    }

    .form-check-input:checked {
      background-color: #212529;
      border-color: #212529;
    }
  </style>
</head>

<body>
  <?php include "navbar.php" ?>
  <?php include "connection.php" ?>

  <div class="container py-5 my-5">
    <div class="row">
      <div class="col-3">
        <p class="h1 py-3">Products</p>
        <nav class="py-3" aria-label="breadcrumb" style="--bs-breadcrumb-divider: '>';">
          <ol class="breadcrumb">
            <li class="breadcrumb-item "><a class="action_table" href="home">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Products</li>
          </ol>
        </nav>
        <div class="price">
          <div class="form-floating mb-3">
            <input type="text" class="form-control focus-ring focus-ring-dark border-secondary rounded-0 border-end-0 border-start-0 border-top-0" id="floatingInput" placeholder="name@example.com">
            <label for="floatingInput"><i class="bi bi-search"></i> Search Product</label>
          </div>

          <!-- <button class="input-group py-2 px-3 my-4 rounded-4" style="width: 49px;"><i class="bi bi-search"></i></button>
                    <input type="text" class="input-group py-2 px-3 my-4 rounded-4" style="width: 49px;"> -->


          <p class="h3 text-uppercase">Price Range</p>
          <div slider id="slider-distance">
            <div>
              <div inverse-left style="width:70%;"></div>
              <div inverse-right style="width:70%;"></div>
              <div range style="left:0%;right:0%;"></div>
              <span thumb style="left:0%;"></span>
              <span thumb style="left:100%;"></span>
              <div sign style="left:0%;">
                <span id="value">0</span>
              </div>
              <div sign style="left:100%;">
                <span id="value">1000</span>
              </div>
            </div>
            <input class="range_minimum" type="range" tabindex="0" value="0" max="1000" min="0" step="1" oninput="
                      this.value=Math.min(this.value,this.parentNode.childNodes[5].value-1);
                      var value=(100/(parseInt(this.max)-parseInt(this.min)))*parseInt(this.value)-(100/(parseInt(this.max)-parseInt(this.min)))*parseInt(this.min);
                      var children = this.parentNode.childNodes[1].childNodes;
                      children[1].style.width=value+'%';
                      children[5].style.left=value+'%';
                      children[7].style.left=value+'%';children[11].style.left=value+'%';
                      children[11].childNodes[1].innerHTML=this.value;" />

            <input class="range_maximum" type="range" tabindex="0" value="1000" max="1000" min="0" step="1" oninput="
                      this.value=Math.max(this.value,this.parentNode.childNodes[3].value-(-1));
                      var value=(100/(parseInt(this.max)-parseInt(this.min)))*parseInt(this.value)-(100/(parseInt(this.max)-parseInt(this.min)))*parseInt(this.min);
                      var children = this.parentNode.childNodes[1].childNodes;
                      children[3].style.width=(100-value)+'%';
                      children[5].style.right=(100-value)+'%';
                      children[9].style.left=value+'%';children[13].style.left=value+'%';
                      children[13].childNodes[1].innerHTML=this.value;" />
          </div>
        </div>



        <p class="h3 pt-5 text-uppercase">categories</p>



        <?php

        $sel_pro_cat = "SELECT * FROM `product_category`";
        $result_cat = $conn->query($sel_pro_cat);

        if ($result_cat->num_rows > 0) {
          echo '<div class="check_boxes">';
          // output data of each row
          $i = 1;
          while ($row = $result_cat->fetch_assoc()) {
            echo '

                      <div class="form-check focus-ring focus-ring-dark checkbox_parent">
                        <input class="form-check-input focus-ring focus-ring-dark checkbox_cat" type="checkbox" value="' . $row['category_name'] . '" id="checkbox_' . $i . '">
                        <p class="form-check-label p-0 m-0 text-capitalize" for="flexCheckDefault">' . $row['category_name'] . '</p>
                        <input type="text" value="' . $row['category_name'] . '" class="d-none">
                      </div>
                      
                      
                      
                      ';
            $i++;
          }
          echo '</div>';
        } else {
          echo "0 results";
        }


        ?>



      </div>

      <div class="col-9">
        <div class="row">
          <div class="d-flex all_products_area">


            <?php


            $sel_product_1 = "SELECT * FROM `products` WHERE `price` ";
            $sel_product_2 = "SELECT * FROM `products` WHERE `price` ";

            $result_1 = $conn->query($sel_product_1);
            $result_2 = $conn->query($sel_product_2);

            if ($result_1->num_rows > 0) {
              echo '
                <div class="container">
                  <div class="row">
                    <p class="h1 fw-bold text-center my-5">ALL PRODUCTS</p>
                  </div>
                <div class="row d-flex">
                ';
              // output data of each row

              while ($row_1 = $result_1->fetch_assoc()) {

                echo '
                    
                    <div class="col-4 item best-selling-card rounded-4">
                        <a class="card ihov border-0 rounded-4" href="single_product.php?product_id=' . $row_1['id'] . '">
                        <img src="images/' . $row_1['image_1'] . '" class="card-img-top img-hov img-fluid rounded-4" style="height: 360.75px; width: 298px;">
                        <div class="card-img-overlay rounded-4">';

                if (isset($_SESSION['user'])) {
                  echo '
                                    <div class="bg-white d-inline-block rounded-circle p-1 px-2 wish-logo-hov"><i class="bi bi-suit-heart"></i></div>
                                    ';
                } else {
                  echo '
                                    <div class="bg-white d-inline-block rounded-circle p-1 px-2 wish-logo-hov action_table" href="login"><i class="bi bi-suit-heart"></i></div>
                                    ';
                }
                echo '
                        </div>
                      </a>
                      <div class="card-btns" >';
                if (isset($_SESSION['user'])) {
                  if($_SESSION['user']['role']==2){
                    echo'
                    <a type="button" class="btn btn-dark rounded-start-4 rounded-0 m-0 w-50 text-uppercase" href="add_to_cart.php?stock=1&product_id_cart='.$row_1['id'].'"><p class="p-0 m-0">Add to Cart</p></a>
                    ';
                  }
                  else {
                    echo'
                    <a type="button" class="btn btn-dark rounded-start-4 rounded-0 m-0 w-50 text-uppercase"><p class="p-0 m-0">Add to Cart</p></a>
                    ';
                  }
                } else {
                  echo '
                        <a class="btn btn-dark rounded-start-4 rounded-0 m-0 w-50 text-uppercase" href="login"><p class="p-0 m-0">Add to Cart</p></a>
                        ';
                }
                echo '
                          
                      <a type="button" class="btn btn-dark rounded-end-4 rounded-0 m-0 w-50 text-uppercase" data-bs-toggle="modal" data-bs-target="#' . $row_1['id'] . '_Modal"><p class="p-0 m-0">quick view</p></a>

                      </div>
                      <div class="h5">
                        <p class="badge bg-white p-0 m-0 text-danger text-capitalize">' . $row_1['categories'] . '</p>
                        <a class="text-black d-block" href="single_product.php?product_id=' . $row_1['id'] . '">' . $row_1['name'] . '</a>
                        <p class="text-secondary d-inline-block">$</p>
                        <p class="text-secondary d-inline-block">' . $row_1['price'] . '</p>
                        <input class="text-secondary price_ele d-inline-block d-none" value="' . $row_1['price'] . '">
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

              while ($row_2 = $result_2->fetch_assoc()) {

                echo '
                    
                  <div class="modal fade rounded-0 " id="' . $row_2['id'] . '_Modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog rounded-0 modal-dialog-centered modal-lg">
                      <div class="modal-content rounded-0">
                        <div class="modal-header rounded-0" >
                          <p class="h1 modal-title fs-5" id="exampleModalLabel">' . $row_2['name'] . '</p>
                          <button type="button" class="btn-close focus-ring focus-ring-dark" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-0">
                          <div class="row m-0">
                            <div class="col-5 m-0 p-0">

                              <div id="carousel_' . $row_2['id'] . '" class="carousel slide m-0">
                              <div class="carousel-inner m-0">
                                <div class="carousel-item active">
                                  <img src="images/' . $row_2['image_1'] . '" class="d-block img-fluid" style="height:403px; width:333px;">
                                </div>
                                <div class="carousel-item">
                                  <img src="images/' . $row_2['image_2'] . '" class="d-block img-fluid" style="height:403px; width:333px;">
                                </div>
                                <div class="carousel-item">
                                  <img src="images/' . $row_2['image_3'] . '" class="d-block img-fluid" style="height:403px; width:333px;">
                                </div>
                                <div class="carousel-item">
                                  <img src="images/' . $row_2['image_4'] . '" class="d-block img-fluid" style="height:403px; width:333px;">
                                </div>
                              </div>
                              <button class="carousel-control-prev" type="button" data-bs-target="#carousel_' . $row_2['id'] . '" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                              </button>
                              <button class="carousel-control-next" type="button" data-bs-target="#carousel_' . $row_2['id'] . '" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                              </button>
                              </div>


                            </div>

                            <div class="col-7 p-3">

                              <p class="h1 text-dark text-capitalize p-0 m-0">' . $row_2['name'] . '</p>
                              <p class="h4 text-dark p-0 m-0">$' . $row_2['price'] . '</p>
                              <p class="text-secondary p-0 m-0">' . $row_2['discription'] . '</p>

                              <form method="post" action="add_to_cart.php" class="my-3 d-flex">
                                <input type="text" name="product_id_cart" value="' . $row_2['id'] . '" class="d-none">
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
                              <p class="text-capitalize text-secondary p-0 m-0">availability: <emp class="text-black">' . $row_2['stocks'] . ' (stocks)</emp></p>
                              <p class="text-capitalize text-secondary p-0 m-0">categories: <emp class="text-black">' . $row_2['categories'] . '</emp></p>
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

          </div>
        </div>
      </div>
    </div>
  </div>







  <?php include 'footer.php'; ?>

</body>







<script>
  $(document).ready(function() {

    var nav_bar = document.getElementById('nav_bar')
    // console.log(nav_bar)
    nav_bar.classList.remove('bg-tp')
    nav_bar.classList.add("bg-white")


    $('.owl-carousel-1').owlCarousel({
      loop: true,
      margin: 10,
      responsiveClass: true,
      responsive: {
        0: {
          items: 1,
          nav: false
        },
        600: {
          items: 2,
          nav: false
        },
        1000: {
          items: 4,
          nav: false,
          loop: false
        }
      }
    })

    $('.range_minimum').on('mouseup', function() {
      var min_val = $(this)[0].value;
      // console.log("This is Minimum value: "+min_val);
      var max_val = $('.range_maximum')[0].value;
      // console.log("This is Maximum value: "+max_val);

      var SlectedList = new Array();
      $("input.checkbox_cat:checked").each(function() {
        SlectedList.push($(this).val());
      });

      $.ajax({
        type: "POST",
        url: "all_products_by_cat.php",
        data: {
          'cat': SlectedList,
          'min_val': min_val,
          'max_val': max_val
        },
        success: function(result) {
          $('.all_products_area').html(result);
          // console.log(result);
        }
      });

    })

    $('.range_maximum').on('mouseup', function() {
      var min_val = $('.range_minimum')[0].value;
      // console.log("This is Minimum value: "+min_val);
      var max_val = $(this)[0].value;
      // console.log("This is Maximum value: "+max_val);

      var SlectedList = new Array();
      $("input.checkbox_cat:checked").each(function() {
        SlectedList.push($(this).val());
      });

      $.ajax({
        type: "POST",
        url: "all_products_by_cat.php",
        data: {
          'cat': SlectedList,
          'min_val': min_val,
          'max_val': max_val
        },
        success: function(result) {
          $('.all_products_area').html(result);
          // console.log(result);
        }
      });

    })





    $('#floatingInput').on('keyup', function() {
      // console.log("Rocky");
      var search = $(this)[0].value;
      // console.log(search);


      $.ajax({
        type: "POST",
        url: "all_products_by_search.php",
        data: {
          'search': search
        },
        success: function(result) {
          $('.all_products_area').html(result);
          // console.log(result);
        }
      });

    })





  })
</script>
<script src="OwlCarousel2-2.3.4/docs/assets/vendors/jquery.min.js"></script>
<script src="OwlCarousel2-2.3.4/dist/owl.carousel.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe" crossorigin="anonymous"></script>
<script>
  $('.checkbox_cat').on("click", function() {
    // console.log($(this)[0]);
    var cat_check = $(this)[0].checked;
    // console.log(cat_check);
    var cat_now = $(this)[0].parentElement.children[2].value;
    // console.log(cat_now);

    // console.log(checkbox_cat);
    var SlectedList = new Array();
    $("input.checkbox_cat:checked").each(function() {
      SlectedList.push($(this).val());
    });
    // console.log(SlectedList);

    var min_val = $('.range_minimum')[0].value;
    var max_val = $('.range_maximum')[0].value;


    $.ajax({
      type: "POST",
      url: "all_products_by_cat.php",
      data: {
        'cat': SlectedList,
        'min_val': min_val,
        'max_val': max_val

      },
      success: function(result) {
        $('.all_products_area').html(result);
        // console.log(result);
      }
    });





  })
</script>
</body>

</html>