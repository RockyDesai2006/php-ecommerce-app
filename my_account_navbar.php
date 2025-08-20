<?php
    $url_name = explode('/',$_SERVER['REQUEST_URI'])[3];
    $url_self = explode('/',$_SERVER['PHP_SELF'])[3];
?>

<nav class="navbar navbar-expand-lg bg-transparent nav-underline">
  <div class="container-fluid">
      <ul class="navbar-nav w-100 mb-2 mb-lg-0 justify-content-between d-block">
        <?php
            if($_SESSION['user']['role']==0){
              if($url_name=="admin"){
                echo '<li class="nav-item">
                        <a class="nav-link active text-uppercase" href="admin">Admin Home</a>
                    </li>';
              }else{
                echo '<li class="nav-item">
                        <a class="nav-link text-uppercase" href="admin">Admin Home</a>
                    </li>';
              }
            }
            

            if($url_name=="account"){
                echo '<li class="nav-item">
                        <a class="nav-link active text-uppercase" href="account">My Account</a>
                    </li>';
            }else{
                echo '<li class="nav-item">
                        <a class="nav-link text-uppercase" href="account">My Account</a>
                    </li>';
            }

            if($_SESSION['user']['role']!=0){
              if($url_name=="orders"){
                echo '<li class="nav-item">
                        <a class="nav-link active text-uppercase" href="orders">My Orders</a>
                      </li>';
              }else{
                echo '<li class="nav-item">
                        <a class="nav-link text-uppercase" href="orders">My Orders</a>
                      </li>';
              }
            }else{
              if($url_name=="orders"){
                echo '<li class="nav-item">
                        <a class="nav-link active text-uppercase" href="orders">All Orders</a>
                      </li>';
              }else{
                echo '<li class="nav-item">
                        <a class="nav-link text-uppercase" href="orders">All Orders</a>
                      </li>';
              }

            }

            if($_SESSION['user']['role']==0){
              if($url_name=="users"){
                echo '<li class="nav-item">
                        <a class="nav-link active text-uppercase" href="users">All Users</a>
                      </li>';
              }else{
                echo '<li class="nav-item">
                        <a class="nav-link text-uppercase" href="users">All Users</a>
                      </li>';
              }

              if($url_name=="vendors"){
                echo '<li class="nav-item">
                        <a class="nav-link active text-uppercase" href="vendors">All Vendors</a>
                      </li>';
              }else{
                echo '<li class="nav-item">
                        <a class="nav-link text-uppercase" href="vendors">All Vendors</a>
                      </li>';
              }

            }

            

            if($_SESSION['user']['role']==1){
              if($url_name=="add_products"){
                echo '<li class="nav-item">
                        <a class="nav-link active text-uppercase" href="add_products">Add Products</a>
                      </li>';
              }else{
                echo '<li class="nav-item">
                        <a class="nav-link text-uppercase" href="add_products">Add Products</a>
                      </li>';
              }

              if($url_name=="my_products" || $url_self=="product_reviews"){
                echo '<li class="nav-item">
                        <a class="nav-link active text-uppercase" href="my_products">Products Table</a>
                      </li>';
              }else{
                echo '<li class="nav-item">
                        <a class="nav-link text-uppercase" href="my_products">Products Table</a>
                      </li>';
              }

            }
            



            if($url_name=="account_info"){
              echo '<li class="nav-item">
                      <a class="nav-link active text-uppercase" href="account_info">Account Information</a>
                    </li>';
            }else{
              echo '<li class="nav-item">
                      <a class="nav-link text-uppercase" href="account_info">Account Information</a>
                    </li>';
            }

            if($url_name=="payment_methods"){
              echo '<li class="nav-item">
                      <a class="nav-link active text-uppercase" href="payment_methods">stored payment methods</a>
                    </li>';
            }else{
              echo '<li class="nav-item">
                      <a class="nav-link text-uppercase" href="payment_methods">stored payment methods</a>
                    </li>';
            }

            if($_SESSION['user']['role']==2){
              if($url_name=="my_reviews"){
                echo '<li class="nav-item">
                        <a class="nav-link active text-uppercase" href="my_reviews">my reviews</a>
                      </li>';
              }else{
                echo '<li class="nav-item">
                        <a class="nav-link text-uppercase" href="my_reviews">my reviews</a>
                      </li>';
              }

              if($url_name=="wishlist"){
                echo '<li class="nav-item">
                        <a class="nav-link active text-uppercase" href="wishlist">My wishlist</a>
                      </li>';
              }else{
                echo '<li class="nav-item">
                        <a class="nav-link text-uppercase" href="wishlist">my wishlist</a>
                      </li>';
              }

              if($url_name=="cart"){
                echo '<li class="nav-item">
                        <a class="nav-link active text-uppercase" href="cart">My Cart</a>
                      </li>';
              }else{
                echo '<li class="nav-item">
                        <a class="nav-link text-uppercase" href="cart">my Cart</a>
                      </li>';
              }

            }
            

            if($url_name=="newsletter_subscriptions"){
              echo '<li class="nav-item">
              <a class="nav-link active text-uppercase" href="newsletter_subscriptions">newsletter subscriptions</a>
            </li>';
            }else{
              echo '<li class="nav-item">
              <a class="nav-link text-uppercase" href="newsletter_subscriptions">newsletter subscriptions</a>
            </li>';
            } 
        ?>
        
        
        <li class="nav-item">
          <a class="nav-link text-uppercase" href="logout.php">logout</a>
        </li>
      </ul>
  </div>
</nav>