<?php

    include "connection.php";
    $url_name = explode('/',$_SERVER['REQUEST_URI'])[3];
    $url_self = explode('/',$_SERVER['PHP_SELF'])[3];

?>

<nav class="navbar navbar-expand-lg bg-tp nav-underline fixed-top" id="nav_bar">
  <div class="mx-5 container-fluid ">
    <a class="navbar-brand fw-bold pe-5" href="home">E-Commerce</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0 ">
        <?php
        
          if($url_name=='home' || $url_name==''){
            echo '<li class="nav-item">
                  <a class="nav-link mx-2 active" aria-current="page" href="home">Home</a>
                  </li>';
          }else{
            echo '<li class="nav-item">
                  <a class="nav-link mx-2" aria-current="page" href="home">Home</a>
                  </li>';
          }
        
        ?>
        <li class="nav-item">
          <a class="nav-link mx-2" href="">About Us</a>
        </li>
        <li class="nav-item">
          <a class="nav-link mx-2" href="">Services</a>
        </li>

        <?php
          if($url_name=='products'){
            echo '<li class="nav-item">
            <a class="nav-link mx-2 active" href="products">Products</a>
          </li>';
          }else{
            echo '<li class="nav-item">
            <a class="nav-link mx-2" href="products">Products</a>
          </li>';
          }
        
        ?>
        
      </ul>
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0 ">

        <?php

        if(isset($_SESSION['user'])){

          
          ?>
            <li class="nav-item dropdown h4">
            <a class="nav-link icon-link icon-link-hover" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="--bs-icon-link-transform: translate3d(0, -.150rem, 0);">
            <i class="bi bi-person-check "></i>
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="account">My Account</a></li>
              <?php
              if($_SESSION['user']['role']==1){
                echo '<li><a class="dropdown-item" href="">Wallet</a></li>';
              }
              ?>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="logout.php">Logout</a></li>
            </ul>
          </li>
            <?php
            if($_SESSION['user']['role']==2){
              $user_id = $_SESSION['user']['id'];
              $sel_wish = "SELECT * FROM `wishlist` WHERE `user_id` = '$user_id'";
              $result_1 = $conn->query($sel_wish);

              if ($result_1->num_rows > 0) {
                $pro = 0;
                while($row = $result_1->fetch_assoc()) {
                  $pro++;
                }
              } else {
                $pro = 0;
              }


              if($url_name == "wishlist"){
                echo'<li class="h4 text-black" ><a class="nav-link icon-link icon-link-hover active" style="--bs-icon-link-transform: translate3d(0, -.150rem, 0);" href="wishlist"><i class="bi bi-suit-heart-fill"><span class="position-absolute translate-middle badge rounded-circle bg-dark" style="font-size: 10px;">'.$pro.'<span class="visually-hidden">unread messages</span></i></a></li>';
              }else{
                echo'
                  <li class="h4 text-black" ><a class="nav-link icon-link icon-link-hover" style="--bs-icon-link-transform: translate3d(0, -.150rem, 0);" href="wishlist"><i class="bi bi-suit-heart"><span class="position-absolute translate-middle badge rounded-circle bg-dark" style="font-size: 10px;">'.$pro.'<span class="visually-hidden">unread messages</span></i></a></li>
                ';
              }

              $sel_cart = "SELECT * FROM `cart` WHERE `user_id` = '$user_id'";
              $result_2 = $conn->query($sel_cart);

              if ($result_2->num_rows > 0) {
                $ca = 0;
                while($row = $result_2->fetch_assoc()) {
                  $ca++;
                }
              } else {
                $ca = 0;
              }



              if($url_name == "cart"){
                echo'
                  <li class="h4 text-black" ><a class="nav-link icon-link icon-link-hover active" style="--bs-icon-link-transform: translate3d(0, -.150rem, 0);" href="cart"><i class="bi bi-cart4"> <span class="position-absolute translate-middle badge rounded-circle bg-dark" style="font-size: 10px;">'.$ca.'<span class="visually-hidden">unread messages</span></i></a></li>
                ';
              }else{
                echo'
                  <li class="h4 text-black" ><a class="nav-link icon-link icon-link-hover" style="--bs-icon-link-transform: translate3d(0, -.150rem, 0);" href="cart"><i class="bi bi-cart4"> <span class="position-absolute translate-middle badge rounded-circle bg-dark" style="font-size: 10px;">'.$ca.'<span class="visually-hidden">unread messages</span></i></a></li>
                ';
              }
            }
            else{
              if($url_name == "wishlist"){
                echo'
                  <li class="h4 text-black" ><a class="nav-link icon-link icon-link-hover active" style="--bs-icon-link-transform: translate3d(0, -.150rem, 0);" ><i class="bi bi-suit-heart-fill"><span class="position-absolute translate-middle badge rounded-circle bg-dark" style="font-size: 10px;">0<span class="visually-hidden">unread messages</span></i></a></li>
                ';
              }else{
                echo'
                  <li class="h4 text-black" ><a class="nav-link icon-link icon-link-hover" style="--bs-icon-link-transform: translate3d(0, -.150rem, 0);" ><i class="bi bi-suit-heart"><span class="position-absolute translate-middle badge rounded-circle bg-dark" style="font-size: 10px;">0<span class="visually-hidden">unread messages</span></i></a></li>
                ';
              }

              if($url_name == "cart"){
                echo'
                  <li class="h4 text-black" ><a class="nav-link icon-link icon-link-hover active" style="--bs-icon-link-transform: translate3d(0, -.150rem, 0);" ><i class="bi bi-cart4"> <span class="position-absolute translate-middle badge rounded-circle bg-dark" style="font-size: 10px;">0<span class="visually-hidden">unread messages</span></i></a></li>
                ';
              }else{
                echo'
                  <li class="h4 text-black" ><a class="nav-link icon-link icon-link-hover" style="--bs-icon-link-transform: translate3d(0, -.150rem, 0);" ><i class="bi bi-cart4"> <span class="position-absolute translate-middle badge rounded-circle bg-dark" style="font-size: 10px;">0<span class="visually-hidden">unread messages</span></i></a></li>
                ';
              }
            }
              
            ?>
          <?php
        }else{
          if($url_name=='login' || $url_name=='sign_in' ){
            echo '<li class="h4 text-black" ><a class="nav-link icon-link icon-link-hover active" style="--bs-icon-link-transform: translate3d(0, -.150rem, 0);" href="login"><i class="bi bi-person-fill"></i></a></li>
                  <li class="h4 text-black" ><a class="nav-link icon-link icon-link-hover" style="--bs-icon-link-transform: translate3d(0, -.150rem, 0);" href="login"><i class="bi bi-suit-heart"></i></a></li>
                  <li class="h4 text-black" ><a class="nav-link icon-link icon-link-hover" style="--bs-icon-link-transform: translate3d(0, -.150rem, 0);" href="login"><i class="bi bi-cart4"></i></a></li>
                  ';
            
          }else{
            echo '<li class="h4 text-black" ><a class="nav-link icon-link icon-link-hover" style="--bs-icon-link-transform: translate3d(0, -.150rem, 0);" href="login"><i class="bi bi-person" ></i></a></li>
                  <li class="h4 text-black" ><a class="nav-link icon-link icon-link-hover" style="--bs-icon-link-transform: translate3d(0, -.150rem, 0);" href="login"><i class="bi bi-suit-heart"></i></a></li>
                  <li class="h4 text-black" ><a class="nav-link icon-link icon-link-hover" style="--bs-icon-link-transform: translate3d(0, -.150rem, 0);" href="login"><i class="bi bi-cart4"></i></a></li>
                  ';
          }
        }
      ?>
      </ul>
    </div>
  </div>
</nav>