<?php
session_start();
include "connection.php";

if(isset($_SESSION['user'])){

  $user_id = $_SESSION['user']['id'];
  $sel_user = "SELECT `username` FROM `users` WHERE `id`='$user_id'";
  $result = $conn->query($sel_user);
  
  if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
      $nickname = $row['username'];
    }
  } else {
    echo "0 results";
  }
}


$id = $_GET['product_id'];
      // echo "<h1>".$id."</h1>";
      $sel_product = "SELECT * FROM `products` WHERE `id`='$id'";
      $result = $conn->query($sel_product);
              if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                  $name = $row['name'];
                }
              }
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php echo'<title>'.$name.'</title>'; ?>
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
          width: 124px;
          transition: all 0.5s;
          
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

    </style>
  </head>
  <body>
    <?php include"navbar.php" ?>
    <?php include"connection.php" ?>

    <?php
      $id = $_GET['product_id'];
      // echo "<h1>".$id."</h1>";
      $sel_product = "SELECT * FROM `products` WHERE `id`='$id'";
      $result = $conn->query($sel_product);

                if ($result->num_rows > 0) {
                
                
                while($row = $result->fetch_assoc()) {

                    
                    $vender_id = $row['vender_id'];
                    
                    echo '

                    <div class="container py-5 my-5">
                      <nav  style="--bs-breadcrumb-divider: `>`;" aria-label="breadcrumb">
                      <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a class="action_table text-decoration-none" href="homepage.php">Home </a></li>
                        <li class="breadcrumb-item active" aria-current="page"> > '.$row['name'].'</li>
                      </ol>
                      <div class="row">
                        <div class="col">
                          
                            <div id="carouselExample" class="carousel slide">
                              <div class="carousel-inner">
                                <div class="carousel-item active">
                                  <img src="images/'.$row['image_1'].'" class="d-block border border-secondary rounded-4 img-fluid" id="img_1" style="height:768px; width:634px">
                                </div>
                                <div class="carousel-item">
                                  <img src="images/'.$row['image_2'].'" class="d-block border border-secondary rounded-4 img-fluid" id="img_2" style="height:768px; width:634px">
                                </div>
                                <div class="carousel-item">
                                  <img src="images/'.$row['image_3'].'" class="d-block border border-secondary rounded-4 img-fluid" id="img_3" style="height:768px; width:634px">
                                </div>
                                <div class="carousel-item">
                                  <img src="images/'.$row['image_4'].'" class="d-block border border-secondary rounded-4 img-fluid" id="img_4" style="height:768px; width:634px">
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
                        <div class="col d-flex" id="right_col">
                          <div class="d-block">
                              <p class="h1">'.$row['name'].'</p>
                              <p class="h3 text-secondary">$'.$row['price'].'.00</p>
                              <p class="text-secondary">'.$row['discription'].'</p>
                            
                            <div class="mb-3 d-flex">
                                <form method="post" action="add_to_cart.php" class="w-100 d-flex">
                                <input type="number" name="stock" min="1" max="'.$row["stocks"].'" value="1" class="form-control focus-ring focus-ring-dark w-25 rounded-0 p-3 border border-dark-subtle" id="recipient-name" required>';
                                if(isset($_SESSION['user'])){
                                  if($_SESSION['user']['role']==2){
                                    echo'<input name="product_id_cart" value="'.$row['id'].'" hidden>';
                                    echo'<button type="submit" id="button" class="btn btn-dark rounded-0 w-75 p-3 mx-3 ft">ADD TO CART</button>';
                                    echo'</form>';
                                  }else{

                                    echo'<button type="submit" id="button" class="btn btn-dark rounded-0 w-75 p-3 mx-3 ft disabled">ADD TO CART</button>
                                    </form>';
                                    
                                  }
                                }else{
                                  echo'<a class="btn btn-dark rounded-0 w-75 p-3 mx-3 ft" href="login_form.php">LOGIN TO ADD TO CART</a>';
                                }
                                echo'
                                
                            </div>

                            <div class="bttns d-flex my-3">';

                              if(isset($_SESSION['user'])){
                                if($_SESSION['user']['role']==2){
                                  echo'
                                    <form action="add_to_wishlist.php" method="post">
                                      <input name="product_id_wishlist" value="'.$row['id'].'" hidden>
                                      <button type="submit" class="nav-link action_table text-uppercase fw-bold mx-3"><i class="bi text-dark bi-suit-heart"></i> Add to wish list</button>
                                    </form>
                                  ';
                                }else{
                                  echo'<a class="nav-link action_table text-uppercase fw-bold mx-3 disabled" href="login_form.php"><i class="bi text-dark bi-suit-heart"></i> Add to wish list</a>';
                                }
                              }
                              else{
                                echo'<a class="nav-link action_table text-uppercase fw-bold mx-3" href="login_form.php"><i class="bi text-dark bi-suit-heart"></i> Add to wish list</a>';
                              }

                              $actual_link = $_SERVER['HTTP_HOST'].$_SERVER['PHP_SELF'];



                            echo'
                                <a class="nav-link action_table text-uppercase fw-bold mx-3" data-bs-toggle="modal" data-bs-target="#share_Modal"><i class="bi text-dark bi-share"></i> Share</a>
                                <a class="nav-link action_table text-uppercase fw-bold mx-3"><i class="bi text-dark bi-question-circle"></i> Ask a Question</a>
                                <a class="nav-link action_table text-uppercase fw-bold mx-3"><i class="bi text-dark bi-rulers"></i> size guide</a>
                            </div>

                            <div class="d-block pb-4">
                              
                              <p class="text-capitalize text-secondary p-0 m-0">availability: <emp class="text-black">'.$row['stocks'].' (stocks)</emp></p>
                              <p class="text-capitalize text-secondary p-0 m-0">categories: <emp class="text-black">'.$row['categories'].'</emp></p>
                            </div>

                            ';
                            
                            $cat = $row['categories'];
                            
                            echo'


                            
                            <div class="d-block">
                              <p class="text-capitalize text-dark fw-bold p-0 m-0"><i class="bi bi-truck"></i> Estimated Delivery: <emp class="text-secondary fw-light">' . date('M d,Y', strtotime(date('Y-m-d'))) . '  -  '.date('M d,Y', strtotime(date('Y-m-d')."+15 days")).'</emp></p>
                              <p class="text-capitalize text-dark fw-bold p-0 m-0"><i class="bi bi-box2"></i> Free Shipping & returns:<emp class="text-secondary fw-light"> On all orders over $200</emp>  </p>
                            </div>

                            <div class="row pt-5">
                                <div class="col"><img src="images/'.$row['image_1'].'" class="m-auto d-block border border-secondary rounded-4 img-fluid img_hover" id="image_1" style="height:148px; width:122px;"></div>
                                <div class="col"><img src="images/'.$row['image_2'].'" class="m-auto d-block border border-secondary rounded-4 img-fluid img_hover" id="image_2" style="height:148px; width:122px;"></div>
                                <div class="col"><img src="images/'.$row['image_3'].'" class="m-auto d-block border border-secondary rounded-4 img-fluid img_hover" id="image_3" style="height:148px; width:122px;"></div>
                                <div class="col"><img src="images/'.$row['image_4'].'" class="m-auto d-block border border-secondary rounded-4 img-fluid img_hover" id="image_4" style="height:148px; width:122px;"></div>
                              </div>
                          
                          </div>
                          


                          
                          
                        </div>
                      </div>
                    </div>


                    <div class="modal fade" id="share_Modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                      <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content rounded-0">
                          
                          <div class="modal-body ">
                            <a class"action_table" id="url_copy" ><emp>Copy Url</emp></a>
                            <div class="border border-secondary p-3 mt-2 url" id="url">'.$actual_link.'?product_id='.$row['id'].'</div>
                          </div>
                          
                        </div>
                      </div>
                    </div>
                    
                    ';
                    
                }
                } else {
                echo "0 results";
                }
        
    
    ?>







    <div class="container">
      <p class="h1 text-capitalize fw-bold pb-4">review</p>
      
      <?php
        if(isset($_SESSION['user'])){

          if($_SESSION['user']['role'] == 1){
            if($_SESSION['user']['id'] == $vender_id){
              ?>
              
              
              <?php
                  $sel_rev = "SELECT * FROM `product_review` WHERE `product_id`='$id'";
                  $result_2 = $conn->query($sel_rev);
                  
                  if ($result_2->num_rows > 0) {
                    echo'
                    <table class="table table-striped fnt border border-secondary-subtle w-100 border-opacity-10 ">
                    <thead>
                    <tr>
                    <th scope="col"><p class="p-0 m-0">#</p></th>
                    <th scope="col"><p class="p-0 m-0">Nickname</p></th>
                    <th scope="col"><p class="p-0 m-0">Price</p></th>
                        <th scope="col"><p class="p-0 m-0">Value</p></th>
                        <th scope="col"><p class="p-0 m-0">Quality</p></th>
                        <th scope="col"><p class="p-0 m-0">Comment</p></th>
                        <th scope="col"><p class="p-0 m-0">Delete</p></th>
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
                          <td><p class="p-0 m-0">'.$row['nickname'].'</p></td>
                          <td><p class="p-0 m-0">'.$row['price'].' (Stars)</p></td>
                          <td><p class="p-0 m-0">'.$row['value'].' (Stars)</p></td>
                          <td><p class="p-0 m-0">'.$row['quality'].' (Stars)</p></td>
                          <td><p class="p-0 m-0">'.$row['comment'].'</p></td>
                          <td><a class="action_table" data-bs-toggle="modal" data-bs-target="#'.$row['id'].'_delete_Modal"><em>Delete</em></a></td>
                          </tr>
                          
                          
                          <div class="modal fade" id="'.$row['id'].'_delete_Modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                          <div class="modal-dialog">
                          <form action="delete_product_review.php" method="post" >
                          <div class="modal-content rounded-0">
                          <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">SURE ??</h1>
                                <button type="button" class="btn-close focus-ring focus-ring-dark" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                Do you really want to delete this Product Review ?
                                <input class="id d-none" name="id" id="id_'.$row['id'].'" value="'.$row['id'].'" hidden>
                                <input class="product_id d-none" name="product_id" id="product_id_'.$row['id'].'" value="'.$row['product_id'].'" hidden>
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
                    <i class="bi bi-exclamation-triangle-fill"></i> No Reviews Added Yet.
                    </div>  
                    
                    ';
                  }

                  echo '
                  </tbody>
                </table>
                  ';
                  
                  
                  ?>
                  
              
              
              
              
              <?php
          }else{
            echo'<p class="text-danger">You are different vendor you cant see comments*</p>';
          }

        }
        elseif ($_SESSION['user']['role'] == 2) {
          
          $user_id = $_SESSION['user']['id'];
          $sel_rev = "SELECT * FROM `product_review` WHERE `product_id`='$id' AND `user_id`='$user_id'";
          $result_2 = $conn->query($sel_rev);
          
          if ($result_2->num_rows > 0) {
            // output data of each row
            while($row = $result_2->fetch_assoc()) {
              
              ?>
                        <div class="row">
                          <p class="h5 fw-bold ">Your Rating</p>
                          <p class="text-secondary" id="stars_1">Price :
                            <span id="price" class="text-dark price">
                              <?php
                              
                              for ($j=0; $j < $row['price']; $j++) { 
                                echo'<i class="bi bi-star-fill px-1"></i>';
                              }
                              for ($j=0; $j < (5-$row['price']); $j++) { 
                                echo'<i class="bi bi-star px-1"></i>';
                              }
                              
                              ?>
                            </span>
                          </p>
                          <p class="text-secondary" id="stars_2">Value :
                            <span id="value" class="text-dark rating_stars">
                              <?php
                              
                              for ($j=0; $j < $row['value']; $j++) { 
                                echo'<i class="bi bi-star-fill px-1"></i>';
                              }
                              for ($j=0; $j < (5-$row['value']); $j++) { 
                                echo'<i class="bi bi-star px-1"></i>';
                              }
                              
                              ?>
                            </span>
                          </p>
                          <p class="text-secondary" id="stars_3">Quality :
                            
                            <span id="quality" class="text-dark rating_stars">
                              <?php
                              
                              for ($j=0; $j < $row['quality']; $j++) { 
                                echo'<i class="bi bi-star-fill px-1"></i>';
                              }
                              for ($j=0; $j < (5-$row['quality']); $j++) { 
                                echo'<i class="bi bi-star px-1"></i>';
                              }
                              
                              ?>
                            </span>
                          </p>

                          <p class="h5 fw-bold pt-3">Your Comment</p>
                          <div class="d-flex">
                            <p class="fs-6 fw-light d-flex me-2">Nickname : </p>
                            <?php
                              echo '<p class="text-dark">'.$row['nickname'].'</p>';
                              ?>
                          </div>
                          <div class="d-flex">
                            <p class="fs-6 fw-light d-flex me-2">Comment : </p>
                            <?php
                              echo '<p class="text-dark">'.$row['comment'].'</p>';
                              ?>
                          </div>
                          <div class="d-flex">
                            <p class="fs-6 fw-light d-flex me-2">Date Added : </p>
                            <?php
                              echo '<p class="text-dark">'.date('M d,Y', strtotime($row['date_added'])).'</p>';
                              ?>
                          </div>
                          <div class="d-flex">
                            <p class="fs-6 fw-light d-flex me-2">Updated At : </p>
                            <?php
                              echo '<p class="text-dark">'.date('M d,Y', strtotime($row['updated_at'])).'</p>';
                              ?>
                          </div>
                          
                          
                          <button type="button" id="edit_r_btn" class="btn btn-dark text-uppercase rounded-0 w-25 p-3 m-2 mb-5 ft" data-bs-toggle="modal" data-bs-target="#Edit_Modal">Edit Review</button>
                          <button type="button" id="delete_r_btn" class="btn btn-dark text-uppercase rounded-0 w-25 p-3 m-2 mb-5 ft" data-bs-toggle="modal" data-bs-target="#delete_Modal">Delete Review</button>
                          
                          
                          <div class="modal fade" id="delete_Modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                              <form action="delete_product_review.php" method="post" >
                                <div class="modal-content rounded-0">
                                  <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="exampleModalLabel">SURE ??</h1>
                                    <button type="button" class="btn-close focus-ring focus-ring-dark" data-bs-dismiss="modal" aria-label="Close"></button>
                                  </div>
                                  <div class="modal-body">
                                    Do you really want to delete this Product Review ?
                                    <?php
                                        echo '<input class="id d-none" name="id" id="id_'.$row['id'].'" value="'.$row['id'].'" hidden>';
                                        echo '<input class="product_id d-none" name="product_id" id="product_id_'.$row['id'].'" value="'.$row['product_id'].'" hidden>';
                                        ?>
                                  </div>
                                  <div class="justify-content-between d-flex p-3">
                                    <button type="button" class="btn btn-secondary rounded-0" data-bs-dismiss="modal">No</button>
                                    <button type="submit" id="delete_pro_btn" class="btn btn-dark rounded-0">Yes</button>
                                  </div>
                                </div>
                              </form>
                            </div>
                          </div>
                          
                          <div class="modal fade rounded-0" id="Edit_Modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog rounded-0">
                              <div class="modal-content rounded-0">
                                <div class="modal-header rounded-0" >
                                  <p class="h1 modal-title fs-5" id="exampleModalLabel">Edit Product Review</p>
                                  <button type="button" class="btn-close focus-ring focus-ring-dark" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                  <form method="post" action="update_product_review.php" enctype="multipart/form-data">
                                    <div class="d-flex">
                                      <p class="fs-6 fw-light d-flex me-2 text-black">Nickname</p>
                                      <div class="text-danger">*</div> 
                                    </div>
                                    <div class="mb-3">
                                      <?php
                                        echo'<input type="text" name="nickname" value="'.$row['nickname'].'" class="form-control rounded-0 p-3 focus-ring focus-ring-dark border border-dark-subtle" id="recipient-name" required>';
                                        echo '<input class="id d-none" name="id" id="id_'.$row['id'].'" value="'.$row['id'].'" hidden>';
                                        echo '<input class="product_id d-none" name="product_id" id="product_id_'.$row['id'].'" value="'.$row['product_id'].'" hidden>';
                                        ?>
                                    </div>
                                    <div class="d-flex">
                                      <p class="fs-6 fw-light d-flex me-2 text-black">Comment</p>
                                      <div class="text-danger">*</div> 
                                    </div>
                                    <div class="mb-3">
                                      <?php
                                        echo'<textarea type="text" name="comment" class="form-control rounded-0 p-3 focus-ring focus-ring-dark border border-dark-subtle" id="recipient-name" required>'.$row['comment'].'</textarea>';
                                        ?>
                                    </div>
                                    
                                    <div class="justify-content-center justify-content-between d-flex border-0">
                                    <button type="button" class="btn btn-secondary rounded-0 py-2 px-3" data-bs-dismiss="modal"><p class="p-0 m-0"> Close</p></button>
                                    <button type="submit" class="btn btn-dark rounded-0 py-2 px-4"><p class="p-0 m-0">Edit</p></button>
                                    </div>
                                  </form>
                                </div>
                                </div>
                            </div>
                            </div>
                            
                            
                            
                          </div>
                          
                          <?php

}
} 
else {
  
  ?>
                        <div class="row">
                          <p class="h5 fw-bold ">Your Rating</p>
                          <p class="text-secondary" id="stars_1">Price
                            <emp class="text-danger">*</emp>
                            <span id="price" class="text-dark price">
                              <i class="fa_1 bi bi-star px-1" data-star="1" id="1-star"></i>
                              <i class="fa_1 bi bi-star px-1" data-star="2" id="2-star"></i>
                              <i class="fa_1 bi bi-star px-1" data-star="3" id="3-star"></i>
                              <i class="fa_1 bi bi-star px-1" data-star="4" id="4-star"></i>
                              <i class="fa_1 bi bi-star px-1" data-star="5" id="5-star"></i>
                            </span>
                          </p>
                          <p class="text-secondary" id="stars_2">Value
                            <emp class="text-danger">*</emp>
                            <span id="value" class="text-dark rating_stars">
                              <i class="fa_2 bi bi-star px-1" data-star="1" id="1-star"></i>
                              <i class="fa_2 bi bi-star px-1" data-star="2" id="2-star"></i>
                              <i class="fa_2 bi bi-star px-1" data-star="3" id="3-star"></i>
                              <i class="fa_2 bi bi-star px-1" data-star="4" id="4-star"></i>
                              <i class="fa_2 bi bi-star px-1" data-star="5" id="5-star"></i>
                            </span>
                          </p>
                          <p class="text-secondary" id="stars_3">Quality
                            <emp class="text-danger">*</emp>
                            <span id="quality" class="text-dark rating_stars">
                              <i class="fa_3 bi bi-star px-1" data-star="1" id="1-star"></i>
                              <i class="fa_3 bi bi-star px-1" data-star="2" id="2-star"></i>
                              <i class="fa_3 bi bi-star px-1" data-star="3" id="3-star"></i>
                              <i class="fa_3 bi bi-star px-1" data-star="4" id="4-star"></i>
                              <i class="fa_3 bi bi-star px-1" data-star="5" id="5-star"></i>
                            </span>
                          </p>
                          <p class="h5 fw-bold pt-3">Your Comment</p>
                          <div class="d-flex">
                            <p class="fs-6 fw-light d-flex me-2">Nickname</p>
                            <div class="text-danger">*</div> 
                          </div>
                          <div class="mb-3">
                            <?php
                              
                              echo '<input type="text" class="p-3 w-100" name="nickname" value="'.$nickname.'" id="nickname" required>';
                              ?>

                          </div>
                          <div class="d-flex">
                            <p class="fs-6 fw-light d-flex me-2">Comment</p>
                            <div class="text-danger">*</div> 
                          </div>
                          <div class="mb-3">
                            <textarea type="text" class="p-3 w-100" rows="4" name="comment" id="comment" required></textarea>
                          </div>
                            <?php
                            echo'<input type="text" name="user_id" id="user_id" value="'.$_SESSION['user']['id'].'" hidden>';
                            ?>


                            <button type="button" id="r_btn" class="btn btn-dark text-uppercase rounded-0 w-25 p-3 m-2 mb-5 ft">Submit Review</button>
                            </div>

              <?php
                    
                  }
                  
                }
                elseif ($_SESSION['user']['role']==0) {
                  $sel_rev = "SELECT * FROM `product_review` WHERE `product_id`='$id'";
                  $result_2 = $conn->query($sel_rev);
                  
                  if ($result_2->num_rows > 0) {
                    echo'
                    <table class="table table-striped fnt border border-secondary-subtle w-100 border-opacity-10 ">
                    <thead>
                    <tr>
                    <th scope="col"><p class="p-0 m-0">#</p></th>
                    <th scope="col"><p class="p-0 m-0">Nickname</p></th>
                    <th scope="col"><p class="p-0 m-0">Price</p></th>
                        <th scope="col"><p class="p-0 m-0">Value</p></th>
                        <th scope="col"><p class="p-0 m-0">Quality</p></th>
                        <th scope="col"><p class="p-0 m-0">Comment</p></th>
                        <th scope="col"><p class="p-0 m-0">Delete</p></th>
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
                          <td><p class="p-0 m-0">'.$row['nickname'].'</p></td>
                          <td><p class="p-0 m-0">'.$row['price'].' (Stars)</p></td>
                          <td><p class="p-0 m-0">'.$row['value'].' (Stars)</p></td>
                          <td><p class="p-0 m-0">'.$row['quality'].' (Stars)</p></td>
                          <td><p class="p-0 m-0">'.$row['comment'].'</p></td>
                          <td><a class="action_table" data-bs-toggle="modal" data-bs-target="#'.$row['id'].'_delete_Modal"><em>Delete</em></a></td>
                          </tr>
                          
                          
                          <div class="modal fade" id="'.$row['id'].'_delete_Modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                          <div class="modal-dialog">
                          <form action="delete_product_review.php" method="post" >
                          <div class="modal-content rounded-0">
                          <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">SURE ??</h1>
                                <button type="button" class="btn-close focus-ring focus-ring-dark" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                Do you really want to delete this Product Review ?
                                <input class="id d-none" name="id" id="id_'.$row['id'].'" value="'.$row['id'].'" hidden>
                                <input class="product_id d-none" name="product_id" id="product_id_'.$row['id'].'" value="'.$row['product_id'].'" hidden>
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
                    <i class="bi bi-exclamation-triangle-fill"></i> No Reviews Added Yet.
                    </div>  
                    
                    ';
                  }

                  echo '
                  </tbody>
                </table>
                  ';
                }
                
              }else{
                echo'
                
                <a class="btn btn-dark text-uppercase rounded-0 w-25 p-3 mb-5 ft" href="login_form.php"><p class="p-0 m-0">Login To Add Reviews</p></a>


                
                ';

              }
                ?>


</div>
    

      <?php
        $sel_product_1 = "SELECT * FROM `products` WHERE `categories`='$cat'";
        $sel_product_2 = "SELECT * FROM `products` WHERE `categories`='$cat'";

        $result_1 = $conn->query($sel_product_1);
        $result_2 = $conn->query($sel_product_2);

        if ($result_1->num_rows > 0) {
        echo '
        <div class="container pb-5">
          <div class="row">
            <p class="h1 fw-bold text-start my-5">Smiliar Products</p>
          </div>
        <div class="row d-flex owl-carousel-1 owl-theme">
        ';
        // output data of each row
        
        while($row_1 = $result_1->fetch_assoc()) {
            
            echo '
            
            <div class="item best-selling-card">
              <a class="card border-0 ihov rounded-0" href="single_product.php?product_id='.$row_1['id'].'">
                <img src="images/'.$row_1['image_1'].'" class="img-hov card-img-top img-fluid rounded-0">
                <div class="card-img-overlay">';

                if(isset($_SESSION['user'])){
                  echo'
                  <div class="bg-white d-inline-block rounded-circle p-1 px-2 wish-logo-hov" ><i class="bi bi-suit-heart"></i></div>
                  ';
                }else{
                  echo'
                  <a class="bg-white d-inline-block rounded-circle p-1 px-2 wish-logo-hov action_table" href="login_form.php"><i class="bi bi-suit-heart"></i></a>
                  ';
                }
                echo'
                </div>
              </a>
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
          echo '
          <div class="container">
            <div class="row">
            <div class="alert alert-warning rounded-0 text-capitalize" role="alert">
              <i class="bi bi-exclamation-triangle-fill text-capitalize"></i> There Is No More Product Added if '.$cat.' category.  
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



        $('#url_copy').on('click',function(){
          // Get the text field
          var url = document.getElementById("url");
          // console.log(url.textContent);
          navigator.clipboard.writeText(url.textContent);
          alert("Copied the text !");
        })



        $('.fa_1').click(function() {
          var spn_1 = $('#price .fa_1');
          var ele_1 = $(this).data("star");
          for (let i = 0; i < ele_1; i++) {
            spn_1[i].classList.remove('bi-star')
            spn_1[i].classList.add('bi-star-fill')
          }
          for (let i = ele_1; i < spn_1.length; i++) {
            spn_1[i].classList.remove('bi-star-fill')
            spn_1[i].classList.add('bi-star')
          }
        })

        $('.fa_2').click(function() {
          var spn_2 = $('#value .fa_2');
          var ele_2 = $(this).data("star");
          for (let i = 0; i < ele_2; i++) {
            spn_2[i].classList.remove('bi-star')
            spn_2[i].classList.add('bi-star-fill')
          }
          for (let i = ele_2; i < spn_2.length; i++) {
            spn_2[i].classList.remove('bi-star-fill')
            spn_2[i].classList.add('bi-star')
          }
        })

        $('.fa_3').click(function() {
          var spn_3 = $('#quality .fa_3');
          var ele_3 = $(this).data("star");
          for (let i = 0; i < ele_3; i++) {
            spn_3[i].classList.remove('bi-star')
            spn_3[i].classList.add('bi-star-fill')
          }
          for (let i = ele_3; i < spn_3.length; i++) {
            spn_3[i].classList.remove('bi-star-fill')
            spn_3[i].classList.add('bi-star')
          }
        })

        $('#r_btn').click(function() {

          var nickname_val = document.getElementById('nickname'); 
          var nickname = nickname_val.value;
          // console.log(nickname);

          var comment_val = document.getElementById('comment'); 
          var comment = comment_val.value;
          // console.log(comment);

          var product_id = window.location.search;
          var urlParams = new URLSearchParams(product_id);

          var product = urlParams.get('product_id');
          // console.log(product_id);
          // console.log(product);

          var price = $('#stars_1 .bi-star-fill').length;
          var value = $('#stars_2 .bi-star-fill').length;
          var quality = $('#stars_3 .bi-star-fill').length;

          var user_id_val = document.getElementById('user_id');
          var user_id = user_id_val.value;
          

          // console.log(product);
          // console.log(user_id);
          // console.log(price);
          // console.log(value);
          // console.log(quality);
          // console.log(nickname);
          // console.log(comment);
          


          $.ajax({
            type: "POST",
            url: "insert_reviews.php",
            data: {
              'product_id': product,
              'user_id': user_id,
              'price': price,
              'value': value,
              'quality': quality,
              'nickname': nickname,
              'comment': comment
            },
            success: function(result) {
              alert("Review Added !");
              window.location.href = "single_product.php?product_id="+result;
              // console.log(result);
            }
          });

        })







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
        
        var image_1 = $('#image_1')[0];
        var image_2 = $('#image_2')[0];
        var image_3 = $('#image_3')[0];
        var image_4 = $('#image_4')[0];

        var img_1 = $('#img_1')[0];
        var img_2 = $('#img_2')[0];
        var img_3 = $('#img_3')[0];
        var img_4 = $('#img_4')[0];

        var i_1 = img_1.parentElement;
        var i_2 = img_2.parentElement;
        var i_3 = img_3.parentElement;
        var i_4 = img_4.parentElement;

        image_1.classList.remove('opacity-50');
        image_2.classList.add('opacity-50');
        image_3.classList.add('opacity-50');
        image_4.classList.add('opacity-50');

        // console.log(i_1.classList.contains('active'));
        // console.log(i_2.classList.contains('active'));
        // console.log(i_3.classList.contains('active'));
        // console.log(i_4.classList.contains('active'));


        window.addEventListener("scroll",function(){

          if(i_1.classList.contains('active')==true){
            image_1.classList.remove('opacity-50');
            image_2.classList.add('opacity-50');
            image_3.classList.add('opacity-50');
            image_4.classList.add('opacity-50');
          }

          if(i_2.classList.contains('active')==true){
            image_1.classList.add('opacity-50');
            image_2.classList.remove('opacity-50');
            image_3.classList.add('opacity-50');
            image_4.classList.add('opacity-50');
          }

          if(i_3.classList.contains('active')==true){
            image_1.classList.add('opacity-50');
            image_2.classList.add('opacity-50');
            image_3.classList.remove('opacity-50');
            image_4.classList.add('opacity-50');
          }

          if(i_4.classList.contains('active')==true){
            image_1.classList.add('opacity-50');
            image_2.classList.add('opacity-50');
            image_3.classList.add('opacity-50');
            image_4.classList.remove('opacity-50');
          }

        });

        

        $('#image_1').on('click',function(){
          image_1.classList.remove('opacity-50');
          image_2.classList.add('opacity-50');
          image_3.classList.add('opacity-50');
          image_4.classList.add('opacity-50');

          // console.log(img_1.parentElement)
          i_1.classList.add('active');
          i_2.classList.remove('active');
          i_3.classList.remove('active');
          i_4.classList.remove('active');
        })

        $('#image_2').on('click',function(){
          image_1.classList.add('opacity-50');
          image_2.classList.remove('opacity-50');
          image_3.classList.add('opacity-50');
          image_4.classList.add('opacity-50');

          // console.log(img_1.parentElement)
          i_1.classList.remove('active');
          i_2.classList.add('active');
          i_3.classList.remove('active');
          i_4.classList.remove('active');
        })

        $('#image_3').on('click',function(){
          image_1.classList.add('opacity-50');
          image_2.classList.add('opacity-50');
          image_3.classList.remove('opacity-50');
          image_4.classList.add('opacity-50');

          // console.log(img_1.parentElement)
          i_1.classList.remove('active');
          i_2.classList.remove('active');
          i_3.classList.add('active');
          i_4.classList.remove('active');
        })

        $('#image_4').on('click',function(){
          image_1.classList.add('opacity-50');
          image_2.classList.add('opacity-50');
          image_3.classList.add('opacity-50');
          image_4.classList.remove('opacity-50');

          // console.log(img_1.parentElement)
          i_1.classList.remove('active');
          i_2.classList.remove('active');
          i_3.classList.remove('active');
          i_4.classList.add('active');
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