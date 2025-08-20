
<?php
session_start();


if($_SESSION['user']){
  ?>
  
  
  
  
  
  <!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>All Vendors</title>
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
    <?php include 'connection.php' ?>
    <div class="mt-5 pt-5 container">
        <div class="row">
        </div>
        <div class="row py-3">
            <p class="h1 fw-bold text-uppercase">All Vendors</p>
            <nav  style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a class="text-black text-decoration-none" href="homepage.php">Home</a></li>
              <li class="breadcrumb-item"><a class="text-black text-decoration-none" href="my_account.php">My Account</a></li>
              <li class="breadcrumb-item active" aria-current="page">All Vendors</li>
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
            <p class="h4 fw-bold text-uppercase py-4 px-0" id="my_product_list">All Vendors</p>

            <form method="post" class="d-flex mb-3 w-100 m-0 p-0">
              <input type="text" id="filter" class="me-3  form-control border-2 focus-ring focus-ring-dark border-secondary rounded-0" placeholder="Search Username">
              <button class="btn btn-outline-dark rounded-0" type="button">Search</button>
            </form>

            <div id="table" class="m-0 p-0">      
          
            <?php
                $vender_id = $_SESSION['user']['id'];
                $sel = "SELECT * FROM `venders` ";

                $result = $conn->query($sel);

                if ($result->num_rows > 0) {
                // output data of each row
                $i = 1;
                echo'
                <table class="table table-striped fnt border border-secondary-subtle w-100 border-opacity-10" id="products_table">
                <thead>
                  <tr>
                    <th scope="col"><p class="p-0 m-0">#</p></th>
                    <th scope="col"><p class="p-0 m-0">Name</p></th>
                    <th scope="col"><p class="p-0 m-0">Email</p></th>
                    <th scope="col"><p class="p-0 m-0">Products</p></th>
                    <th scope="col"><p class="p-0 m-0">Remove</p></th>
                  </tr>
                </thead>
                <tbody>
                
                ';



                while($row = $result->fetch_assoc()) {
                    
                    echo '<tr>
                    <th scope="row"><p class="p-0 m-0">'.$i.'</p></th>
                    <td><p class="p-0 m-0">'.$row['username'].'</p></td>
                    <td><p class="p-0 m-0">'.$row['email'].'</p></td>
                    <td><a class="action_table" href="all_products_admin.php?vendor_id='.$row['id'].'"><em>View</em></a></td>
                    <td><a class="action_table" data-bs-toggle="modal" data-bs-target="#'.$row['id'].'_delete_Modal"><em>Delete</em></a></td>
                    
                    </tr>

                    

                    
                    <div class="modal fade" id="'.$row['id'].'_delete_Modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                    <form action="delete_product.php" method="post" >
                        <div class="modal-content rounded-0">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">SURE ??</h1>
                            <button type="button" class="btn-close focus-ring focus-ring-dark" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            Do you really want to delete this Product ?
                            <input class="product_id d-none" name="product_id" id="product_id_'.$row['id'].'" value="'.$row['id'].'" hidden>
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
                    <i class="bi bi-exclamation-triangle-fill"></i> No Vender Found.
                    </div>  
                    ';
                }
                echo '
                </tbody>
              </table>
                ';

            
            ?>
            </div>
            
          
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


            $('#filter').on('keyup', function() {
              console.log("Rocky");
              var search = $(this)[0].value;
              console.log(search);


              $.ajax({
                type: "POST",
                url: "venders_by_search.php",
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
  header("location: login_admin");
}
?>
















