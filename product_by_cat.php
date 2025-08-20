
<?php
session_start();
include "connection.php";
$cat = $_GET['cat'];
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php echo'<title>'.$cat.'</title>'; ?>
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

        .btn-dark {
            --bs-btn-color: #fff;
            --bs-btn-bg: #212529;
            --bs-btn-border-color: #212529;
            --bs-btn-hover-color: #212529;
            --bs-btn-hover-bg: #fff;
            --bs-btn-hover-border-color: #373b3e;
            --bs-btn-focus-shadow-rgb: 66,70,73;
            --bs-btn-active-color: #fff;
            --bs-btn-active-bg: #212529;
            --bs-btn-active-border-color: #212529;
            --bs-btn-active-shadow: inset 0 3px 5px rgba(0, 0, 0, 0.125);
            --bs-btn-disabled-color: #fff;
            --bs-btn-disabled-bg: #212529;
            --bs-btn-disabled-border-color: #212529;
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
        
        

        a:hover{
            cursor: pointer;
        }

        .img_hover{
          width: 126px;
          transition:all 0.5s;
          
        }

        .img_hover:hover{
            width: 141px;
            cursor: pointer;
           
        }

        .fa_1,.fa_2,.fa_3:hover{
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

        .align-items-end{
          transition: all 1s;
        }

        .w-80{
        width:90%;
      }

      .ihov{
        transition: font-size 0.6s;
      }

      .img-hov{
        padding: 15px;
        background-color: white;
        transition: padding 0.6s;
      }

      .img-hov-2{
        padding: 8px;
        transition: padding 0.6s;
      }

      .ihov:hover  .img-hov{
        padding: 0px;
      }

      .ihov:hover  .img-hov-2{
        padding: 0px;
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

      .card-btns{
        display: flex;
        height: 0%;
        transition: height 0.2s;
      }

      .btn-dark-1 {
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
        display: flex;
      }

      .best-selling-card:hover .card-btns{
        height: 8.5%;
      }

      .best-selling-card:hover .btn-dark-1 {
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
        padding: 5%;
        transition: padding 0.6s;
      }

      .cat-img-hov:hover{
        padding: 0%;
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

    </style>
  </head>
  <body>
    <?php include"navbar.php" ?>
    <?php include"connection.php" ?>

    <div class="mt-5 pt-5 container">
        <div class="row">
        </div>
        <div class="row">
          <?php
            echo'<p class="h1 fw-bold text-uppercase">'.$cat.'</p>';
          ?>
            <nav  style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a class="text-black text-decoration-none" href="homepage.php">Home</a></li>
              <?php
                echo'<li class="breadcrumb-item active text-capitalize" aria-current="page">'.$cat.'</li>';
              ?>
              
            </ol>
            </nav>
        </div>
      </div>

    

      <?php
        $sel_product_1 = "SELECT * FROM `products` WHERE `categories`='$cat'";
        $sel_product_2 = "SELECT * FROM `products` WHERE `categories`='$cat'";

        $result_1 = $conn->query($sel_product_1);
        $result_2 = $conn->query($sel_product_2);

        if ($result_1->num_rows > 0) {
        echo '
        <div class="container pb-5">
        <div class="row d-flex owl-carousel owl-theme">
        ';
        // output data of each row
        
        while($row_1 = $result_1->fetch_assoc()) {
            
            echo '
            
            <div class="item best-selling-card">
              <div class="card border-0 rounded-0">
                <img src="images/'.$row_1['image_1'].'" class="card-img-top img-fluid rounded-0">
                <div class="card-img-overlay">';

                if(isset($_SESSION['user'])){
                  echo'
                  <div class="bg-white d-inline-block rounded-circle p-1 px-2 wish-logo-hov"><i class="bi bi-suit-heart"></i></div>
                  ';
                }else{
                  echo'
                  <a class="bg-white d-inline-block rounded-circle p-1 px-2 wish-logo-hov action_table" href="login_form.php"><i class="bi bi-suit-heart"></i></a>
                  ';
                }
                echo'
                </div>
              </div>
              <div class="card-btns">';
              if(isset($_SESSION['user'])){
                echo'
                <a type="button" class="btn btn-dark-1 rounded-0 m-0 w-50 text-uppercase"><p class="p-0 m-0">Add to Cart</p></a>
                ';
              }else{
                echo'
                <a class="btn btn-dark-1 rounded-0 m-0 w-50 text-uppercase" href="login_form.php"><p class="p-0 m-0">Add to Cart</p></a>
                ';
              }
              echo'
                  
              <a type="button" class="btn btn-dark-1 rounded-0 m-0 w-50 text-uppercase" data-bs-toggle="modal" data-bs-target="#'.$row_1['id'].'_Modal"><p class="p-0 m-0">quick view</p></a>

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
          echo'
            <div class="container">
              <div class="row">
              <div class="alert alert-warning rounded-0 text-capitalize" role="alert">
                <i class="bi bi-exclamation-triangle-fill text-capitalize"></i> There Is No Product Added if '.$cat.' category.  
              </div>
              </div>
            </div>
          ';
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

                      <div id="carouselExample" class="carousel slide m-0">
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
                      <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                      </button>
                      <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                      </button>
                      </div>


                    </div>

                    <div class="col-7 p-3">

                      <p class="h1 text-dark text-capitalize p-0 m-0">'.$row_2['name'].'</p>
                      <p class="h4 text-dark p-0 m-0">$'.$row_2['price'].'</p>
                      <p class="text-secondary p-0 m-0">'.$row_2['discription'].'</p>

                      <div class="my-3 d-flex">
                        <input type="number" name="stock" min="1" max="'.$row_2["stocks"].'" value="1" class="form-control focus-ring focus-ring-dark w-25 rounded-0 p-3 border border-dark-subtle" id="recipient-name" required>';
                        if(isset($_SESSION['user'])){
                          echo'<button type="submit" id="button" class="btn btn-dark rounded-0 w-75 p-3 mx-3 ft">ADD TO CART</button>';
                        }else{
                          echo'<a class="btn btn-dark rounded-0 w-75 p-3 mx-3 ft" href="login_form.php">LOGIN TO ADD TO CART</a>';
                        }
                        echo'
                        
                    </div>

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
        

    

    

<?php include'footer.php'; ?>

  </body>



    



    <script>

      $(document).ready(function(){

        var nav_bar = document.getElementById('nav_bar')
        // console.log(nav_bar)
        nav_bar.classList.remove('bg-tp')
        nav_bar.classList.add("bg-white")

        window.addEventListener("scroll",function(){
            var sval = window.pageYOffset / (document.body.offsetHeight - window.innerHeight)
            // console.log(sval);
            // console.log(window.pageYOffset)
            // console.log(document.body.offsetHeight)
            // console.log(window.innerHeight)

            if(window.pageYOffset >= 200){
              
               var right_col = document.getElementById('right_col');
              //  console.log(right_col);
              right_col.classList.add('align-items-end')


            }

            if(window.pageYOffset < 200){

              var right_col = document.getElementById('right_col');
              //  console.log(right_col);
              right_col.classList.remove('align-items-end')
              
              
              
            }
          }
        );

        $('.owl-carousel').owlCarousel({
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