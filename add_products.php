
<?php
session_start();

if($_SESSION['user']){
  ?>

  <!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add Product</title>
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
    </style>
  </head>
  <body>
    <?php include 'navbar.php' ?>
    <div class="mt-5 pt-5 container">
        <div class="row">
        </div>
        <div class="row py-3">
            <p class="h1 fw-bold text-uppercase">Add Product</p>
            <nav  style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a class="text-black text-decoration-none" href="homepage.php">Home</a></li>
              <li class="breadcrumb-item"><a class="text-black text-decoration-none" href="my_account.php">My Account</a></li>
              <li class="breadcrumb-item active" aria-current="page">Add Product</li>
            </ol>
            </nav>
        </div>
      </div>

      <div class="py-5 container">
        <div class="row">
          <div class="col-sm-3">
            <?php
              include'my_account_navbar.php';
              include'connection.php';
            ?>
          </div>
          <div class="col-sm-8">
            <div class="row">
            <p class=" h4 fw-bold" >Add Products</p>
            <form action="product_insert.php" class="d-flex" method="post" enctype="multipart/form-data">
        <div class="col-sm-6 pt-5">
          
          <div class="d-flex">
            <p class="fs-6 fw-light d-flex me-2">Product Name</p>
            <div class="text-danger">*</div> 
          </div>
          <div class="mb-3">
            <input type="text" class="p-3 w-75" id="pro_name" name="pro_name" required>
          </div>
          <div class="d-flex">
            <p class="fs-6 fw-light d-flex me-2">Catagory</p>
            <div class="text-danger">*</div> 
          </div>
          <div class="mb-3">
            <!-- <input type="select" class="p-3 w-75" name="catagory" id="catagory" required> -->
              <select name="catagory" id="catagory" class="text-capitalize p-3 w-75">
                <?php
                  $sel_cat = "SELECT `category_name` FROM `product_category`";
                  $result = $conn->query($sel_cat);

                  if ($result->num_rows > 0) {
                    // output data of each row
                    while($row = $result->fetch_assoc()) {
                      echo "<option class='text-capitalize'>".$row['category_name']."</option>";
                    }
                  } else {
                    echo "0 results";
                  }
                
                ?>
              </select>

          </div>
          <div class="d-flex">
            <p class="fs-6 fw-light d-flex me-2">Price</p>
            <div class="text-danger">*</div> 
          </div>
          <div class="mb-3">
            <input type="number" placeholder="in dollars ($)" class="p-3 w-75" id="price" name="price" required>
          </div>
          <div class="d-flex">
            <p class="fs-6 fw-light d-flex me-2">Image</p>
            <div class="text-danger">*</div> 
          </div>
          <div class="mb-3">
            <div class="input-group mb-3 rounded-0 w-75">
              <input type="file" class="form-control rounded-0 focus-ring focus-ring-dark py-3 px-4 border border-secondary " id="image_1" name="image_1" required>
            </div> 
          </div>
          <div class="d-flex">
            <p class="fs-6 fw-light d-flex me-2">Image</p>
            <div class="text-danger">(optional)</div> 
          </div>
          <div class="mb-3">
            <div class="input-group mb-3 rounded-0 w-75">
              <input type="file" class="form-control rounded-0 focus-ring focus-ring-dark py-3 px-4 border border-secondary " id="image_2" name="image_2">
            </div> 
          </div>
          <button type="submit" id="button" class="btn btn-dark rounded-0 p-3 mt-3 ft">ADD PRODUCT</button>

        </div>
        

        <div class="col-sm-6 pt-5 ">
          <div class="d-flex">
            <p class="fs-6 fw-light d-flex me-2">Stock</p>
            <div class="text-danger">*</div> 
          </div>
          <div class="mb-3">
            <input type="number" class="p-3 w-100" min="0" name="stock" id="stock" required>
          </div>
          <div class="d-flex">
            <p class="fs-6 fw-light d-flex me-2">Description</p>
            <div class="text-danger">*</div> 
          </div>
          <div class="mb-3">
            <textarea type="text" class="p-3 w-100" id="description" rows="6" name="description" required></textarea>
          </div>
          <div class="d-flex">
            <p class="fs-6 fw-light d-flex me-2">Image</p>
            <div class="text-danger">(optional)</div> 
          </div>
          <div class="mb-3">
            <div class="input-group mb-3 rounded-0 ">
              <input type="file" class="form-control rounded-0 focus-ring focus-ring-dark py-3 px-4 border border-secondary " id="image_3" name="image_3">
            </div> 
          </div>
          <div class="d-flex">
            <p class="fs-6 fw-light d-flex me-2">Image</p>
            <div class="text-danger">(optional)</div> 
          </div>
          <div class="mb-3">
            <div class="input-group mb-3 rounded-0 ">
              <input type="file" class="form-control rounded-0 focus-ring focus-ring-dark py-3 px-4 border border-secondary " id="image_4" name="image_4">
            </div> 
          </div>
          
          
        </div>
        </form>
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
















