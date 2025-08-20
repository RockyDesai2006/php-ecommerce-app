<?php
include "connection.php";
session_start();
$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['new_password'];
$address = $_POST['address'];
$id = $_SESSION['user']['id'];
$role = $_SESSION['user']['role'];


// echo $username . "---" . $email . "---" . $password . "---" . $id . "---" . $role;


if ($_SESSION['user']['role'] == 0) {
    if($password==NULL){
        $updt =" UPDATE `admins` SET `username`='$username',`email`='$email' WHERE `id`='$id' ";
    }else{
        $updt =" UPDATE `admins` SET `username`='$username',`email`='$email',`password`='$password' WHERE `id`='$id' ";
    }
    
    if ($conn->query($updt) === TRUE) {
        // echo "Record updated successfully";
?>
<script>
    alert("Saved Data as Admin!");
    window.location.href = "account_information.php";
</script>
<?php
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
if ($_SESSION['user']['role'] == 1) {
    if($password==NULL){
        $updt =" UPDATE `venders` SET `username`='$username',`email`='$email' WHERE `id`='$id' ";
    }else{
        $updt =" UPDATE `venders` SET `username`='$username',`email`='$email',`password`='$password' WHERE `id`='$id' ";
    }
    
    if ($conn->query($updt) === TRUE) {
        // echo "Record updated successfully";
?>
<script>
    alert("Saved Data as Vender!");
    window.location.href = "account_information.php";
</script>
<?php
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
if ($_SESSION['user']['role'] == 2) {
    if($password==NULL){
        $updt = " UPDATE `users` SET `username`='$username',`email`='$email',`address`='$address' WHERE `id` = '$id' ";
    }else{
        $updt = " UPDATE `users` SET `username`='$username',`email`='$email',`password`='$password',`address`='$address' WHERE `id` = '$id' ";
    }

    if ($conn->query($updt) === TRUE) {
        // echo "Record updated successfully";
    ?>
        <script>
            alert("Saved Data as User!");
            window.location.href = "account_information.php";
        </script>
<?php
    } else {
        echo "Error updating record: " . $conn->error;
    }
}






?>