
<?php
session_start();
if($_SESSION['user']){
    ?>





<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Account Information</title>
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

        .form-check-input:checked {
            background-color: #212529;
            border-color: #212529;
        }
    </style>
  </head>
  <body>
    <?php include 'navbar.php' ?>
    <div class="mt-5 pt-5 container">
        <div class="row">
        </div>
        <div class="row py-3">
            <p class="h1 fw-bold text-uppercase">edit Account Information</p>
            <nav  style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a class="text-black text-decoration-none" href="homepage.php">Home</a></li>
              <li class="breadcrumb-item"><a class="text-black text-decoration-none" href="my_account.php">My Account</a></li>
              <li class="breadcrumb-item active" aria-current="page">Account Information</li>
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
            <p class="h4">Account Information</p>
            <form action="update_user_data.php" method="post">
                <?php
                    include'connection.php';
                    if($_SESSION['user']['role']==0){
                        $id = $_SESSION['user']['id'];
                        $sel_1 = "SELECT `username`, `email`,`password` FROM `admins`  WHERE id = $id ";
                        $result = $conn->query($sel_1);
    
                        if ($result->num_rows > 0) {
                            $row = $result->fetch_assoc();
                            $username = $row['username'];
                            $email = $row['email'];
                            $password = $row['password'];
                        } else {
                        echo "0 results";
                        }
                    }
                    
                    if($_SESSION['user']['role']==1){
                        $id = $_SESSION['user']['id'];
                        $sel_1 = "SELECT `username`, `email`,`password` FROM `venders`  WHERE id = $id ";
                        $result = $conn->query($sel_1);
    
                        if ($result->num_rows > 0) {
                            $row = $result->fetch_assoc();
                            $username = $row['username'];
                            $email = $row['email'];
                            $password = $row['password'];
                        } else {
                        echo "0 results";
                        }
                    }
                    elseif($_SESSION['user']['role']==2){
                        $id = $_SESSION['user']['id'];
                        $sel_1 = "SELECT `username`, `email`,`password`,`address` FROM `users`  WHERE id = $id ";
                        $result = $conn->query($sel_1);
    
                        if ($result->num_rows > 0) {
                            $row = $result->fetch_assoc();
                            $username = $row['username'];
                            $email = $row['email'];
                            $password = $row['password'];
                            $address = $row['address'];
                        } else {
                        echo "0 results";
                        }
                    }
                ?>
                <?php
                    echo '<input type="text" value="'.$password.'" id="original_pass" hidden>'; 
                ?>
                <div class="d-flex">
                    <p class="fs-6 fw-light d-flex me-2">First And Last Name </p>
                    <div class="text-danger">*</div> 
                </div>
                <div class="mb-3">
                    <?php
                        echo '<input type="text" class="p-3 w-100" id="username" value="'.$username.'" name="username" required>';
                    ?>
                </div>
                <?php
                if($_SESSION['user']['role']==2){
                    ?>
                    <div class="d-flex">
                        <p class="fs-6 fw-light d-flex me-2">Address </p>
                        <div class="text-danger">*</div> 
                    </div>
                    <div class="mb-3">
                        <?php
                            echo '<input type="text" class="p-3 w-100" id="address" value="'.$address.'" name="address" required>';
                        ?>
                    </div>
                    
                    <?php
                }
                
                ?>
                

                <div class="form-check pt-3">
                    <input class="form-check-input focus-ring border-dark rounded-0 focus-ring-dark" type="checkbox" value="" id="change_email" >
                    <p class="form-check-label text-dark" for="flexCheckDefault">Change Email</p>
                </div>
                <div class="form-check pb-3">
                    <input class="form-check-input focus-ring border-dark rounded-0 focus-ring-dark" type="checkbox" value="" id="change_password">
                    <p class="form-check-label text-dark" for="flexCheckChecked">Change Password</p>
                </div>

                <div class="d-flex email-input d-none">
                    <p class="fs-6 fw-light d-flex me-2">Email</p>
                    <div class="text-danger">*</div> 
                </div>
                <div class="mb-3 email-input d-none">
                    <?php
                        echo '<input type="email" class="p-3 w-100" name="email" value="'.$email.'" id="email">';
                    ?>
                </div>

                <div class="d-flex password-input d-none">
                    <p class="fs-6 fw-light d-flex me-2">Old Password</p>
                    <div class="text-danger">*</div> 
                </div>
                <div class="mb-3 password-input d-none">
                    <input type="password" class="p-3 w-100" name="old_password" id="old_password">
                </div>

                <p class="text-danger d-none" id="wrong_password">This password is wrong*</p>

                <div class="d-flex password-input d-none">
                    <p class="fs-6 fw-light d-flex me-2">New Password</p>
                    <div class="text-danger">*</div>
                </div>
                <div class="mb-3 password-input d-none">
                    <input type="password" class="p-3 w-100" name="new_password" id="new_password">
                </div>

                <p class="text-danger d-none" id="empty_password">New Password should not be empty*</p>

                <button type="submit" id="update_button" class="btn btn-dark rounded-0 py-3 px-5 mt-3 ft">SAVE</button>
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

            checkBox = document.getElementById('change_email').addEventListener('click', event => {
                if(event.target.checked) {
                    var e_inp = document.getElementsByClassName('email-input');
                    for (let i = 0; i < e_inp.length; i++) {
                        e_inp[i].classList.remove("d-none")
                    }
                }else{
                    var e_inp = document.getElementsByClassName('email-input');
                    for (let i = 0; i < e_inp.length; i++) {
                        e_inp[i].classList.add("d-none")
                    }
                }
            });

            checkBox = document.getElementById('change_password').addEventListener('click', event => {
                if(event.target.checked) {
                    var p_inp = document.getElementsByClassName('password-input');
                    for (let i = 0; i < p_inp.length; i++) {
                        p_inp[i].classList.remove("d-none")
                    }
                    var update_button = document.getElementById('update_button');
                    update_button.classList.add("disabled");
                    var original_pass = document.getElementById('original_pass');
                    var old_password = document.getElementById('old_password');
                    var new_password = document.getElementById('new_password');
                    var wrong_password = document.getElementById('wrong_password');
                    var empty_password = document.getElementById('empty_password');
                    $('#old_password').on('keyup',function(){
                        // console.log(original_pass.value);
                        // console.log(old_password.value);

                        if(original_pass.value == old_password.value){
                            wrong_password.classList.add("d-none");
                        }else{
                            wrong_password.classList.remove("d-none");
                            empty_password.classList.remove("d-none");
                        }

                        if(original_pass.value == old_password.value && num_val.length!=0){
                            update_button.classList.remove("disabled");
                        }else{
                            update_button.classList.add("disabled");
                            var num_val = new_password.value
                            if(num_val.length==0){
                                empty_password.classList.remove("d-none");
                            }else{
                                empty_password.classList.add("d-none");
                            }
                        }

                    })

                    $('#new_password').on('keyup',function(){
                        // console.log(original_pass.value);
                        // console.log(old_password.value);
                        var num_val = new_password.value 
                        // console.log(num_val.length)
                        if(num_val.length==0){
                            empty_password.classList.remove("d-none");
                        }else{
                            empty_password.classList.add("d-none");
                        }

                        if(original_pass.value == old_password.value && num_val.length!=0){
                            update_button.classList.remove("disabled");
                        }else{
                            update_button.classList.add("disabled");
                        }

                        // console.log(original_pass.value);
                        // console.log(old_password.value);

                    })
                    

                }else{
                    var p_inp = document.getElementsByClassName('password-input');
                    for (let i = 0; i < p_inp.length; i++) {
                        p_inp[i].classList.add("d-none")
                    }
                    var update_button = document.getElementById('update_button');
                    update_button.classList.remove("disabled")
                    var wrong_password = document.getElementById('wrong_password');
                    var empty_password = document.getElementById('empty_password');
                    wrong_password.classList.add("d-none");
                    empty_password.classList.add("d-none");
                }
            });


      })

    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe" crossorigin="anonymous"></script>
  </body>
</html>



    
    
    
    
    
    
    
    <?php
}else{
    header('location: login');
}
?>



