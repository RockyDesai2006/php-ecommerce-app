<?php
include 'connection.php';

$email = $_POST['email'];
$pass = $_POST['password'];
$role = $_POST['radio_r'];

// echo 'Jo input mai tha vo => email = '.$email.' password = '.$pass.' role = '.$role. '<br>';


if($role == "0"){
  $sel_admin = "SELECT * FROM `admins`";
  $result = $conn->query($sel_admin);

  if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        // echo 'Jo database se aa raha hai vo => '.$row["id"].'<br>'.$row["username"].'<br>'.$row["email"].'<br>'.$row["password"];
        if($row['email'] == $email && $row['password'] == $pass){
            session_start();
            $_SESSION["user"] = ['id' => $row['id'], 'role' => $role];
            // header('Location: home');
            ?>
            <script>
              alert('Admin Identification done successfully !')
              window.location.href = "admin";
            </script>
            <?php
        }else{
          ?>
            <script>
              alert('Incorrect Email or Password')
              window.location.href = "login_admin";
            </script>
            <?php
        }
    }
  } else{
    ?>
      <script>
        alert('Incorrect Email or Password')
        window.location.href = "login";
      </script>
      <?php
  }



}


if($role == "1"){

    $sel_vender = "SELECT * FROM `venders` WHERE `email` = '$email' ";
    $result = $conn->query($sel_vender);

    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            // echo 'Jo database se aa raha hai vo => '.$row["id"].'<br>'.$row["username"].'<br>'.$row["email"].'<br>'.$row["password"];
            if($row['email'] == $email && $row['password'] == $pass){
                session_start();
                $_SESSION["user"] = ['id' => $row['id'], 'role' => $role];
                // header('Location: home');
                ?>
                <script>
                  alert('Login Completed As Vender')
                  window.location.href = "home";
                </script>
                <?php
            }else{
              ?>
                <script>
                  alert('Incorrect Email or Password')
                  window.location.href = "login";
                </script>
                <?php
            }
        }
      } else{
        ?>
          <script>
            alert('Incorrect Email or Password')
            window.location.href = "login";
          </script>
          <?php
      }
}



elseif($role == "2"){

  $sel_user = "SELECT * FROM `users` WHERE `email` = '$email' ";
    $result = $conn->query($sel_user);

    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            // echo 'Jo database se aa raha hai vo => '.$row["id"].'<br>'.$row["username"].'<br>'.$row["email"].'<br>'.$row["password"];
            if($row['email'] == $email && $row['password'] == $pass){
                session_start();
                $_SESSION["user"] = ['id' => $row['id'], 'role' => $role];
                // header('Location: home');
                ?>
                <script>
                  alert('Login Completed As User')
                  window.location.href = "home";
                </script>
                <?php
            }else{
              ?>
                <script>
                  alert('Incorrect Email or Password')
                  window.location.href = "login";
                </script>
                <?php
            }
        }
      } else{
        ?>
          <script>
            alert('Incorrect Email or Password')
            window.location.href = "login";
          </script>
          <?php
      }
}


?>