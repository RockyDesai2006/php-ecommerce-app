<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign In form</title>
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
      <p class="h1 fw-bold text-center">CREATE NEW CUSTOMER ACCOUNT</p>
      <nav  style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
      <ol class="breadcrumb justify-content-center d-flex">
        <li class="breadcrumb-item"><a class="text-black" href="homepage.php">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Create New Customer Account</li>
      </ol>
    </nav>

      <div class="row w-75 m-auto ">
        <form action="signin_insert.php" class="d-flex" method="post">
        <div class="col-sm-6 pt-5">
          <p class="fw-bold" >PERSONAL INFORMATION</p>
          <div class="d-flex">
            <p class="fs-6 fw-light d-flex me-2">First Name</p>
            <div class="text-danger">*</div> 
          </div>
          <div class="mb-3">
            <input type="text" class="p-3 w-75" id="firstname" name="firstname" required>
          </div>
          <div class="d-flex">
            <p class="fs-6 fw-light d-flex me-2">Last Name</p>
            <div class="text-danger">*</div> 
          </div>
          <div class="mb-3">
            <input type="text" class="p-3 w-75" name="secname" id="secname" required>
          </div>
          <div class="form-check rd-black">
            <input class="form-check-input focus-ring border-dark focus-ring-dark" type="radio" name="radio_r" value="2" id="flexRadioDefault1" checked>
            <label class="form-check-label " for="flexRadioDefault1">Sign In As User</label>
            </div>
            <div class="form-check">
            <input class="form-check-input focus-ring border-dark focus-ring-dark" type="radio" name="radio_r" value="1" id="flexRadioDefault2" >
            <label class="form-check-label" for="flexRadioDefault2">Sign In As Vender</label>
          </div>
        </div>

        <div class="col-sm-6 pt-5 ">
        <p class="fw-bold" >SIGN-IN INFORMATION</p>
          <div class="d-flex">
            <p class="fs-6 fw-light d-flex me-2">Email</p>
            <div class="text-danger">*</div> 
          </div>
          <div class="mb-3">
            <input type="email" class="p-3 w-75" id="email" name="email" required>
          </div>
          <div class="d-flex">
            <p class="fs-6 fw-light d-flex me-2">Password</p>
            <div class="text-danger">*</div> 
          </div>
          <div class="mb-3">
            <input type="password" class="p-3 w-75" name="password" id="password" required>
          </div>
          <div class="d-flex">
            <p class="fs-6 fw-light d-flex me-2">Confirm Password</p>
            <div class="text-danger">*</div> 
          </div>
          <div class="mb-3">
            <input type="password" class="p-3 w-75" name="password" id="c-password" required>
          </div>
          <p class="fs-6 fw-light text-danger d-none" id="samepass" >Enter same password here *</p>

          <div class="form-check">
            <input class="form-check-input show_password focus-ring focus-ring-dark border-dark rounded-0 border-1" type="checkbox" value="" id="flexCheckDefault">
            <p class="p-0 m-0 form-check-label" for="flexCheckDefault">
                Show Password
            </p>
          </div>

          <button type="submit" id="button" class="btn btn-dark rounded-0 p-3 mt-3 ft disabled">CREATE AN ACCOUNT</button>
          
        </div>
        </form>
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
    })



    $('#c-password').on('keyup',function(){ 
        var pass = document.getElementById('password');
        var c_pass = document.getElementById('c-password');
        // console.log(pass.value)
        // console.log(c_pass.value)

        var valpass = pass.value
        var val_c_pass = c_pass.value
            
        if(valpass == val_c_pass){
            var samepass = document.getElementById('samepass');
            samepass.classList.add('d-none');
            var but = document.getElementById('button');
            but.classList.remove('disabled')
        }else{
            var samepass = document.getElementById('samepass');
            samepass.classList.remove('d-none');
            var but = document.getElementById('button');
            but.classList.add('disabled')
        }
    })

    $('.show_password').on('click', function(){
            var check = $(this)[0].checked;
            // console.log(check);
            var pass = document.getElementById("password");
            var c_pass = document.getElementById('c-password');
            if(check == true){
                document.getElementById("password").type='text';
                document.getElementById("c-password").type='text';
            }else{
                document.getElementById("password").type='password';
                document.getElementById("c-password").type='password';
            }
      })



    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe" crossorigin="anonymous"></script>
  </body>
</html>