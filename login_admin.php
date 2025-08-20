<?php 
session_start(); 

if(isset($_SESSION['user'])){
  header("Location: account");
}else{
  ?>
  
  




  <!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Ysabeau:wght@300;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <script src="jq.js"></script>
    <style>
        a,p,.ft{
            font-family: 'Ysabeau', sans-serif;
            text-decoration: none;
        }

        .bg-tp{
            background-color: transparent; 
            color: black;
            transition: 0.4s all ease-in-out;
        }

        .bi{
          transition: 0.4s;
        }

        .custom-tooltip {
          --bs-tooltip-bg: var(--bs-primary);
        }

        .form-check-input:checked {
            background-color: #212529;
            border-color: #212529;
        }

    </style>

  </head>
  <body>
    <?php include 'navbar.php' ?>
    <div class="mt-5 pt-5 container"></div>
    <div class="container">
      
      <p class="h1 fw-bold text-center">ADMIN IDENTIFICATION</p>
      <nav  style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
      <ol class="breadcrumb justify-content-center d-flex">
        <li class="breadcrumb-item"><a class="text-black" href="home">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Admin Identification</li>
      </ol>
      </nav>
      

      <div class="row">
        <div class="pt-5 w-100 d-flex justify-content-center">
        <form action="login_insert.php" method="post">
          <p class="fw-bold text-center" >REGISTERED ADMIN</p>
          <p class="fs-6 fw-light text-center">Just Enter Admin Password To Verify That You Are Admin.</p>
          <div class="d-flex justify-content-center">
            <p class="fs-6 fw-light d-flex me-2">E-mail</p>
            <div class="text-danger">*</div> 
          </div>
          <div class="mb-3 d-flex justify-content-center">
            <input type="email" class="p-3 w-100" name="email" id="email" required>
          </div>
          <div class="d-flex justify-content-center">
            <p class="fs-6 fw-light d-flex me-2">Password</p>
            <div class="text-danger">*</div> 
          </div>
          <div class="mb-3 d-flex justify-content-center">
            <input type="password" class="p-3 w-100" name="password" id="password" required>
          </div>
          <div class="form-check">
            <input class="form-check-input show_password focus-ring focus-ring-dark border-dark rounded-0 border-1" type="checkbox" value="" id="flexCheckDefault">
            <p class="p-0 m-0 form-check-label" for="flexCheckDefault">
                Show Password
            </p>
          </div>
        <input type="text" value="0" name="radio_r" id="radio_r" class="d-none">
          <button type="submit" id="button" class="btn w-100 btn-dark rounded-0 p-3 mt-3 ft">LOGIN</button>
          </form>
        </div>

        

      </div>

    </div>
        
    <script>
      $(document).ready(function(){
        $(window).bind('scroll',function(){
          var gap = 50;
          if($(window).scrollTop() > gap){
            $('header').addClass('bg-white');
          }else{
            $('header').removeClass('bg-white');
          }
        })


        $('.show_password').on('click', function(){
            var check = $(this)[0].checked;
            // console.log(check);
            var pass = document.getElementById("password");
            if(check == true){
                document.getElementById("password").type='text';
            }else{
                document.getElementById("password").type='password';
            }
        })




      })



    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe" crossorigin="anonymous"></script>
  </body>
</html>





  
  
  
  
  
  
  
  
  
  <?php
}
?>
 
