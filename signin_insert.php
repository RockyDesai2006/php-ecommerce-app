<?php
include 'connection.php';

$first_name = $_POST['firstname'];
$second_name = $_POST['secname'];
$email = $_POST['email'];
$password = $_POST['password'];
$role = $_POST['radio_r'];

// echo $first_name . "<br>";
// echo $second_name . "<br>";
// echo $email . "<br>";
// echo $password . "<br>";
// echo $role . "<br>";

// echo ($first_name.' '. $second_name);

if($role == 1){
    $ins_vender = "INSERT INTO `venders`(`username`, `email`, `password`) VALUES ('$first_name $second_name','$email','$password')";

    if ($conn->query($ins_vender) === TRUE) {
      ?>
      <script>
        alert("Sign In Completed As Vender");
        window.location.href = "login_form.php";
      </script>
      <?php
    } else {
      echo "Error: " . $ins_vender . "<br>" . $conn->error;
    }
}
elseif($role == 2){
    $ins_user = "INSERT INTO `users`(`username`, `email`, `password`) VALUES ('$first_name $second_name','$email','$password')";

    if ($conn->query($ins_user) === TRUE) {
        ?>
      <script>
        alert("Sign In Completed As User");
        window.location.href = "login_form.php";
      </script>
      <?php
    } else {
        echo "Error: " . $ins_user . "<br>" . $conn->error;
    }
}

?>