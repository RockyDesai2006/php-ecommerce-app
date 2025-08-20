
<?php
session_start();


if($_SESSION['user']){
  ?>
  
  
  
  
  
  <!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Products Table</title>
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
            <p class="h1 fw-bold text-uppercase">My Products Table</p>
            <nav  style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a class="text-black text-decoration-none" href="homepage.php">Home</a></li>
              <li class="breadcrumb-item"><a class="text-black text-decoration-none" href="my_account.php">My Account</a></li>
              <li class="breadcrumb-item active" aria-current="page">My Products Table</li>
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
            <p class="h4 fw-bold text-uppercase py-4 px-0" id="my_product_list">My Products List</p>

            <form method="post" class="d-flex mb-3 w-100 m-0 p-0">
              <input type="text" id="filter" class="me-3  form-control border-2 focus-ring focus-ring-dark border-secondary rounded-0" placeholder="Search Username">
              <button class="btn btn-outline-dark rounded-0" type="button">Search</button>
            </form>

            <div id="table" class="m-0 p-0">
      
          
            <?php
                $vender_id = $_SESSION['user']['id'];
                $sel = "SELECT * FROM `products` WHERE `vender_id` = '$vender_id'";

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
                    <th scope="col"><p class="p-0 m-0">Discription</p></th>
                    <th scope="col"><p class="p-0 m-0">Catagory</p></th>
                    <th scope="col"><p class="p-0 m-0">Stocks</p></th>
                    <th scope="col"><p class="p-0 m-0">Price</p></th>
                    <th scope="col"><p class="p-0 m-0">Edit</p></th>
                    <th scope="col"><p class="p-0 m-0">Delete</p></th>
                    <th scope="col"><p class="p-0 m-0">Reviews</p></th>
                  </tr>
                </thead>
                <tbody>
                
                ';
                while($row = $result->fetch_assoc()) {
                    
                    echo '<tr>
                    <th scope="row"><p class="p-0 m-0">'.$i.'</p></th>
                    <td><p class="p-0 m-0">'.$row['name'].'</p></td>
                    <td><p class="p-0 m-0">'.$row['discription'].'</p></td>
                    <td><p class="p-0 m-0 text-capitalize">'.$row['categories'].'</p></td>
                    <td><p class="p-0 m-0 ">'.$row['stocks'].'</p></td>
                    <td><p class="p-0 m-0">'.$row['price'].'$</p></td>
                    <td>
                        <a class="action_table" data-bs-toggle="modal" data-bs-target="#'.$row['id'].'_Modal"><em>Edit</em></a>
                    </td>
                    <td><a class="action_table" data-bs-toggle="modal" data-bs-target="#'.$row['id'].'_delete_Modal"><em>Delete</em></a></td>
                    <td><a class="action_table view_review" href="product_reviews.php?product_id='.$row['id'].'" data-id="'.$row['id'].'"><em>View</em></a></td>
                    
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


                    <div class="modal fade rounded-0" id="'.$row['id'].'_Modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog rounded-0">
                        <div class="modal-content rounded-0">
                        <div class="modal-header rounded-0" >
                            <p class="h1 modal-title fs-5" id="exampleModalLabel">Edit Product Data</p>
                            <button type="button" class="btn-close focus-ring focus-ring-dark" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form method="post" action="update_product.php" enctype="multipart/form-data">
                            <div class="d-flex">
                                <p class="fs-6 fw-light d-flex me-2 text-black">Name</p>
                                <div class="text-danger">*</div> 
                            </div>
                            <div class="mb-3">
                                <input type="text" name="pro_name" value="'.$row['name'].'" class="form-control rounded-0 p-3 focus-ring focus-ring-dark border border-dark-subtle" id="recipient-name" required>
                            </div>
                            <div class="d-flex">
                                <p class="fs-6 fw-light d-flex me-2 text-black">Discription</p>
                                <div class="text-danger">*</div> 
                            </div>
                            <div class="mb-3">
                                <textarea type="text" name="discription" class="form-control rounded-0 p-3 focus-ring focus-ring-dark border border-dark-subtle" id="recipient-name" required>'.$row['discription'].'</textarea>
                            </div>
                            
                            <div class="d-flex">
                                <p class="fs-6 fw-light d-flex me-2 text-black">Stock</p>
                                <div class="text-danger">*</div> 
                            </div>
                            <div class="mb-3">
                                <input type="number" name="stock" value="'.$row['stocks'].'" class="form-control rounded-0 p-3 focus-ring focus-ring-dark border border-dark-subtle" id="recipient-name" required>
                            </div>
                            <div class="d-flex">
                                <p class="fs-6 fw-light d-flex me-2 text-black">Price</p>
                                <div class="text-danger">*</div> 
                            </div>
                            <div class="mb-3">
                                <input type="number" name="price" value="'.$row['price'].'" placeholder="in dollars ($)" class="form-control rounded-0 p-3 focus-ring focus-ring-dark border border-dark-subtle" id="recipient-name" required>
                                <input class="product_id" name="product_id" id="product_id_'.$row['id'].'" value="'.$row['id'].'" hidden>
                            </div>

                            <div class="d-flex">
                              <p class="fs-6 fw-light d-flex me-2">Image 1</p>
                            </div>
                            <div class="mb-3">
                              <div class="input-group mb-3 rounded-0 ">
                                <input type="file" class="form-control rounded-0 focus-ring focus-ring-dark py-3 px-4 border border-secondary" value="'.$row['image_1'].'" id="image_1" name="image_1">
                              </div> 
                            </div>

                            <div class="d-flex">
                              <p class="fs-6 fw-light d-flex me-2">Image 2</p>
                            </div>
                            <div class="mb-3">
                              <div class="input-group mb-3 rounded-0 ">
                                <input type="file" class="form-control rounded-0 focus-ring focus-ring-dark py-3 px-4 border border-secondary " value="'.$row['image_2'].'" id="image_2" name="image_2">
                              </div> 
                            </div>

                            <div class="d-flex">
                              <p class="fs-6 fw-light d-flex me-2">Image 3</p>
                            </div>
                            <div class="mb-3">
                              <div class="input-group mb-3 rounded-0 ">
                                <input type="file" class="form-control rounded-0 focus-ring focus-ring-dark py-3 px-4 border border-secondary " value="'.$row['image_3'].'" id="image_3" name="image_3">
                              </div> 
                            </div>

                            <div class="d-flex">
                              <p class="fs-6 fw-light d-flex me-2">Image 4</p>
                            </div>
                            <div class="mb-3">
                              <div class="input-group mb-3 rounded-0 ">
                                <input type="file" class="form-control rounded-0 focus-ring focus-ring-dark py-3 px-4 border border-secondary " value="'.$row['image_4'].'" id="image_4" name="image_4">
                              </div> 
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

                    
                    ';
                    $i++;
                }
                } else {
                  echo '
                  <div class="alert alert-warning rounded-0 " role="alert">
                  <i class="bi bi-exclamation-triangle-fill"></i> No Products Added by You.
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
              // console.log("Rocky");
              var search = $(this)[0].value;
              console.log(search);


              $.ajax({
                type: "POST",
                url: "products_by_search.php",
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
















