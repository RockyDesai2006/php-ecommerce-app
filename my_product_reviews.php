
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
    <title>My Reviews</title>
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
            <p class="h1 fw-bold text-uppercase">My Reviews</p>
            <nav  style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a class="text-black text-decoration-none" href="homepage.php">Home</a></li>
              <li class="breadcrumb-item"><a class="text-black text-decoration-none" href="my_account.php">My Account</a></li>
              <li class="breadcrumb-item active" aria-current="page">My Reviews</li>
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
            <div class="row">

            <?php
                  $user_id = $_SESSION['user']['id'];
                  if(isset($_GET['user_id'])){
                    $user_id_2 = $_GET['user_id'];
                    // echo $user_id_2;
                  }
                  if($_SESSION['user']['role']==0){
                    $sel_rev = "SELECT * FROM `product_review` WHERE `user_id`='$user_id_2'";
                  }else{
                    $sel_rev = "SELECT * FROM `product_review` WHERE `user_id`='$user_id'";
                  }
                  
                  $result_2 = $conn->query($sel_rev);

                  if ($result_2->num_rows > 0) {
                    echo'
                    <p class="h4 fw-bold text-uppercase py-4 px-0" id="my_product_list">My Reviews</p>

                    <table class="table table-striped fnt border border-secondary-subtle w-100 border-opacity-10 ">
                    <thead>
                      <tr>
                        <th scope="col"><p class="p-0 m-0">#</p></th>
                        <th scope="col"><p class="p-0 m-0">Nickname</p></th>
                        <th scope="col"><p class="p-0 m-0">Price</p></th>
                        <th scope="col"><p class="p-0 m-0">Value</p></th>
                        <th scope="col"><p class="p-0 m-0">Quality</p></th>
                        <th scope="col"><p class="p-0 m-0">Comment</p></th>
                        <th scope="col"><p class="p-0 m-0">Edit</p></th>
                        <th scope="col"><p class="p-0 m-0">Delete</p></th>
                        <th scope="col"><p class="p-0 m-0">Product</p></th>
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
                        <td><a class="action_table" data-bs-toggle="modal" data-bs-target="#'.$row['id'].'_edit_Modal"><em>Edit</em></a></td>
                        <td><a class="action_table" data-bs-toggle="modal" data-bs-target="#'.$row['id'].'_delete_Modal"><em>Delete</em></a></td>
                        <td><a class="action_table" href="single_product.php?product_id='.$row['product_id'].'"><em>View</em></a></td>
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
                                <input class="product_id d-none" name="product_id" id="product_id_'.$row['product_id'].'" value="'.$row['product_id'].'" hidden>
                            </div>
                            <div class="justify-content-between d-flex p-3">
                                <button type="button" class="btn btn-secondary rounded-0" data-bs-dismiss="modal">No</button>
                                <button type="submit" id="delete_pro_btn" class="btn btn-dark rounded-0">Yes</button>
                            </div>
                            </div>
                        </form>
                        </div>
                      </div>

                      <div class="modal fade rounded-0" id="'.$row['id'].'_edit_Modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                                        <input type="text" name="nickname" value="'.$row['nickname'].'" class="form-control rounded-0 p-3 focus-ring focus-ring-dark border border-dark-subtle" id="recipient-name" required>
                                        <input class="id d-none" name="id" id="id_'.$row['id'].'" value="'.$row['id'].'" hidden>
                                        <input class="product_id d-none" name="product_id" id="product_id_'.$row['id'].'" value="'.$row['product_id'].'" hidden>
                                    </div>
                                    <div class="d-flex">
                                        <p class="fs-6 fw-light d-flex me-2 text-black">Comment</p>
                                        <div class="text-danger">*</div> 
                                    </div>
                                    <div class="mb-3">
                                      <textarea type="text" name="comment" class="form-control rounded-0 p-3 focus-ring focus-ring-dark border border-dark-subtle" id="recipient-name" required>'.$row['comment'].'</textarea>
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
                    echo'
                    </tbody>
                    </table>
                    
                    ';
                  }
                  else {
                    echo '
                    <div class="alert alert-warning rounded-0 " role="alert">
                      <i class="bi bi-exclamation-triangle-fill"></i> Submitted no reviews.
                    </div>  
                    
                    ';
                  }
                
                
                ?>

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
















