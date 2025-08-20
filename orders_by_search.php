<?php

include "connection.php";
session_start();


$search = $_POST['search'];

$sel_user = "SELECT `id` FROM `users` WHERE `username` LIKE '%{$search}%'";

$result_55 = $conn->query($sel_user);

if ($result_55->num_rows > 0) {
  // output data of each row
  $row_55 = $result_55->fetch_all(MYSQLI_NUM);
  $ary=[];
  foreach($row_55 as $sing){
    $ary[]=$sing[0];
  }
  
  $insert_data = implode("','", $ary);

  if($_SESSION['user']['role']==0){
    $sel_rev = "SELECT * FROM `orders` WHERE `user_id` IN ('".$insert_data."') ";
  }else{
    $vender_id = $_SESSION['user']['id'];
    $sel_rev = "SELECT * FROM `orders` WHERE `vender_id` = '$vender_id' AND `user_id` IN ('".$insert_data."') ";
  }


  $result = $conn->query($sel_rev);

              if ($result->num_rows > 0) {
                echo'
                <div id="table" class="m-0 p-0">

                <table class="table table-striped fnt border border-secondary-subtle w-100 border-opacity-10 ">
                    <thead>
                    <tr>
                    <th scope="col"><p class="p-0 m-0">#</p></th>
                    <th scope="col"><p class="p-0 m-0">User</p></th>
                    <th scope="col"><p class="p-0 m-0">Sub-Total</p></th>
                    <th scope="col"><p class="p-0 m-0">Total</p></th>
                    <th scope="col"><p class="p-0 m-0">Order Date</p></th>
                    <th scope="col"><p class="p-0 m-0">Payment Status</p></th>
                    <th scope="col"><p class="p-0 m-0">Order Status</p></th>
                    <th scope="col"><p class="p-0 m-0">Order</p></th>
                    <th scope="col"><p class="p-0 m-0">Products</p></th>
                    </tr>
                    </thead>
                    <tbody>
                    ';
                    // output data of each row
                    $i = 1;
                    while($row = $result->fetch_assoc()) {
                      $user_id = $row['user_id'];
                      // echo $user_id;

                      $username = "SELECT * FROM `users` WHERE `id`='$user_id'";
                      $result_3 = $conn->query($username);

                      if ($result_3->num_rows > 0) {
                        // output data of each row
                        while($row_3 = $result_3->fetch_assoc()) {
                          // echo "username: ".$row_3["username"]. "<br>";
                          $username = $row_3["username"];
                        }
                      } else {
                        echo "0 results";
                      }



                      echo '
                      
                      <tr>
                      <th scope="row"><p class="p-0 m-0">'.$i.'</p></th>
                      <td><p class="p-0 m-0">'.$username.'</p></td>
                      <td><p class="p-0 m-0">'.$row['sub_total'].'$</p></td>
                      <td><p class="p-0 m-0">'.$row['total'].'$</p></td>
                      <td><p class="p-0 m-0">'.date('M d,Y', strtotime($row['order_date'])).'</p></td>
                      <td><p class="p-0 m-0">'.$row['payment_status'].'</p></td>
                      <td><p class="p-0 m-0">'.$row['order_status'].'</p></td>
                      <td>
                          <a type="submit" class="action_table border-0"><em>Delete</em></a>
                      </td>
                      <td>
                        <form action="order_items" method="post">
                          <input type="text" class="d-none" name="order_id" value="'.$row["id"].'">
                          <a type="submit" class="action_table border-0"><em>View</em></a>
                        </form>
                      </td>
                      </tr>';
                      $i++;
                    }
                    echo'
                    </tbody>
                    </table>

                    </div>
                    ';


                  
              }else{
                echo '
                    <div class="alert alert-warning rounded-0 " role="alert">
                    <i class="bi bi-exclamation-triangle-fill"></i> There is no order of This User name.
                    </div>  
                    
                    ';

              }

}
else {

  echo '
                    <div class="alert alert-warning rounded-0 " role="alert">
                    <i class="bi bi-exclamation-triangle-fill"></i> There is no order of This User name.
                    </div>  
                    
                    ';
}














?>