
<?php
session_start();
include "connection.php";
$id = $_GET['product_id'];

if($_SESSION['user']){
  $sel_product = "SELECT * FROM `products` WHERE `id`='$id'";
      $result = $conn->query($sel_product);

                if ($result->num_rows > 0) {
                
                while($row = $result->fetch_assoc()) {
                    $name = $row['name'];

                    
                }
                } else {
                echo "0 results";
                }

                ?>
                
                

                <!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php
        echo '<title>'.$name.'</title>';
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

    </style>
  </head>
  <body>
    <?php include 'navbar.php' ?>
    
    <div class="mt-5 pt-5 container">
        <div class="row">
        </div>
        <div class="row py-3">
            <p class="h1 fw-bold text-uppercase">My Products Table</p>
            <nav  style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a class="text-black text-decoration-none" href="homepage.php">Home</a></li>
              <li class="breadcrumb-item"><a class="text-black text-decoration-none" href="my_account.php">My Account</a></li>
              <li class="breadcrumb-item"><a class="text-black text-decoration-none" href="products_table.php">My Products Table</a></li>
              <?php
                echo '<li class="breadcrumb-item active" aria-current="page">'.$name.'</li>';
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
          <div class="row" id="main_row">

          

                <?php
                  $sel_rev = "SELECT * FROM `product_review` WHERE `product_id`='$id'";
                  $result_2 = $conn->query($sel_rev);

                  if ($result_2->num_rows > 0) {

                    echo'
                    <p class="h4 fw-bold text-uppercase py-4 px-0">'.$name.'</p>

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
                
                
                ?>
            

            
            
            
          
        </tbody>
      </table>
            </div>
          </div>
        </div>

    </div>

    <?php
    
    // include "footer.php";
    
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
  header("Location: login");
}





?>
















