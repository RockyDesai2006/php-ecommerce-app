<?php
    include "connection.php";



    $search = $_POST['search'];
    // echo $search;
?>




          
            <?php
                
                $sel = "SELECT * FROM `users` WHERE `username` LIKE '%{$search}%'";

                $result = $conn->query($sel);

                if ($result->num_rows > 0) {
                // output data of each row
                $i = 1;

                echo '
                <table class="table table-striped fnt border border-secondary-subtle w-100 border-opacity-10" id="products_table">
        <thead>
          <tr>
            <th scope="col"><p class="p-0 m-0">#</p></th>
            <th scope="col"><p class="p-0 m-0">Name</p></th>
            <th scope="col"><p class="p-0 m-0">Email</p></th>
            <th scope="col"><p class="p-0 m-0">Reviews</p></th>
            <th scope="col"><p class="p-0 m-0">Orders</p></th>
            <th scope="col"><p class="p-0 m-0">Remove</p></th>
          </tr>
        </thead>
        <tbody>
                
                
                
                ';
                while($row = $result->fetch_assoc()) {
                    
                    echo '<tr>
                    <th scope="row"><p class="p-0 m-0">'.$i.'</p></th>
                    <td><p class="p-0 m-0">'.$row['username'].'</p></td>
                    <td><p class="p-0 m-0">'.$row['email'].'</p></td>
                    <td><a class="action_table view_review" href="my_product_reviews.php?user_id='.$row['id'].'" data-id="'.$row['id'].'"><em>View</em></a></td>
                    <td><a class="action_table" ><em>View</em></a></td>
                    <td><a class="action_table" data-bs-toggle="modal" data-bs-target="#'.$row['id'].'_delete_Modal"><em>Delete</em></a></td>
                    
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


                    

                    
                    ';
                    $i++;
                }
                } else {
                // echo "0 results";
                echo '
                    <div class="alert alert-warning rounded-0 " role="alert">
                    <i class="bi bi-exclamation-triangle-fill"></i> No User Found.
                    </div>  
                    
                    ';
                }

            
            ?>
            
          
        </tbody>
      </table>
