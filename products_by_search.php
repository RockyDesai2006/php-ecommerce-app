<?php 

include "connection.php";

session_start();

$search = $_POST['search'];

$vender_id = $_SESSION['user']['id'];
$sel = "SELECT * FROM `products` WHERE `vender_id` = '$vender_id' AND `name` LIKE '%{$search}%'";

$result = $conn->query($sel);

if ($result->num_rows > 0) {
// output data of each row
$i = 1;
echo'
<table class="table table-striped fnt border border-secondary-subtle w-100 border-opacity-10" id="products_table">
<thead>
  <tr>
    <th scope="col"><p class="p-0 m-0">#</p></th>
    <th scope="col"><p class="p-0 m-0">Name</p></th>
    <th scope="col"><p class="p-0 m-0">Discription</p></th>
    <th scope="col"><p class="p-0 m-0">Catagory</p></th>
    <th scope="col"><p class="p-0 m-0">Stocks</p></th>
    <th scope="col"><p class="p-0 m-0">Price</p></th>
    <th scope="col"><p class="p-0 m-0">Edit</p></th>
    <th scope="col"><p class="p-0 m-0">Delete</p></th>
    <th scope="col"><p class="p-0 m-0">Reviews</p></th>
  </tr>
</thead>
<tbody>

';
while($row = $result->fetch_assoc()) {
    
    echo '<tr>
    <th scope="row"><p class="p-0 m-0">'.$i.'</p></th>
    <td><p class="p-0 m-0">'.$row['name'].'</p></td>
    <td><p class="p-0 m-0">'.$row['discription'].'</p></td>
    <td><p class="p-0 m-0 text-capitalize">'.$row['categories'].'</p></td>
    <td><p class="p-0 m-0 ">'.$row['stocks'].'</p></td>
    <td><p class="p-0 m-0">'.$row['price'].'$</p></td>
    <td>
        <a class="action_table" data-bs-toggle="modal" data-bs-target="#'.$row['id'].'_Modal"><em>Edit</em></a>
    </td>
    <td><a class="action_table" data-bs-toggle="modal" data-bs-target="#'.$row['id'].'_delete_Modal"><em>Delete</em></a></td>
    <td><a class="action_table view_review" href="product_reviews.php?product_id='.$row['id'].'" data-id="'.$row['id'].'"><em>View</em></a></td>
    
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


    <div class="modal fade rounded-0" id="'.$row['id'].'_Modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog rounded-0">
        <div class="modal-content rounded-0">
        <div class="modal-header rounded-0" >
            <p class="h1 modal-title fs-5" id="exampleModalLabel">Edit Product Data</p>
            <button type="button" class="btn-close focus-ring focus-ring-dark" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <form method="post" action="update_product.php" enctype="multipart/form-data">
            <div class="d-flex">
                <p class="fs-6 fw-light d-flex me-2 text-black">Name</p>
                <div class="text-danger">*</div> 
            </div>
            <div class="mb-3">
                <input type="text" name="pro_name" value="'.$row['name'].'" class="form-control rounded-0 p-3 focus-ring focus-ring-dark border border-dark-subtle" id="recipient-name" required>
            </div>
            <div class="d-flex">
                <p class="fs-6 fw-light d-flex me-2 text-black">Discription</p>
                <div class="text-danger">*</div> 
            </div>
            <div class="mb-3">
                <textarea type="text" name="discription" class="form-control rounded-0 p-3 focus-ring focus-ring-dark border border-dark-subtle" id="recipient-name" required>'.$row['discription'].'</textarea>
            </div>
            
            <div class="d-flex">
                <p class="fs-6 fw-light d-flex me-2 text-black">Stock</p>
                <div class="text-danger">*</div> 
            </div>
            <div class="mb-3">
                <input type="number" name="stock" value="'.$row['stocks'].'" class="form-control rounded-0 p-3 focus-ring focus-ring-dark border border-dark-subtle" id="recipient-name" required>
            </div>
            <div class="d-flex">
                <p class="fs-6 fw-light d-flex me-2 text-black">Price</p>
                <div class="text-danger">*</div> 
            </div>
            <div class="mb-3">
                <input type="number" name="price" value="'.$row['price'].'" placeholder="in dollars ($)" class="form-control rounded-0 p-3 focus-ring focus-ring-dark border border-dark-subtle" id="recipient-name" required>
                <input class="product_id" name="product_id" id="product_id_'.$row['id'].'" value="'.$row['id'].'" hidden>
            </div>

            <div class="d-flex">
              <p class="fs-6 fw-light d-flex me-2">Image 1</p>
            </div>
            <div class="mb-3">
              <div class="input-group mb-3 rounded-0 ">
                <input type="file" class="form-control rounded-0 focus-ring focus-ring-dark py-3 px-4 border border-secondary" value="'.$row['image_1'].'" id="image_1" name="image_1">
              </div> 
            </div>

            <div class="d-flex">
              <p class="fs-6 fw-light d-flex me-2">Image 2</p>
            </div>
            <div class="mb-3">
              <div class="input-group mb-3 rounded-0 ">
                <input type="file" class="form-control rounded-0 focus-ring focus-ring-dark py-3 px-4 border border-secondary " value="'.$row['image_2'].'" id="image_2" name="image_2">
              </div> 
            </div>

            <div class="d-flex">
              <p class="fs-6 fw-light d-flex me-2">Image 3</p>
            </div>
            <div class="mb-3">
              <div class="input-group mb-3 rounded-0 ">
                <input type="file" class="form-control rounded-0 focus-ring focus-ring-dark py-3 px-4 border border-secondary " value="'.$row['image_3'].'" id="image_3" name="image_3">
              </div> 
            </div>

            <div class="d-flex">
              <p class="fs-6 fw-light d-flex me-2">Image 4</p>
            </div>
            <div class="mb-3">
              <div class="input-group mb-3 rounded-0 ">
                <input type="file" class="form-control rounded-0 focus-ring focus-ring-dark py-3 px-4 border border-secondary " value="'.$row['image_4'].'" id="image_4" name="image_4">
              </div> 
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
} else {
  echo '
  <div class="alert alert-warning rounded-0 " role="alert">
  <i class="bi bi-exclamation-triangle-fill"></i> No Products Added by You.
  </div>  
  
  ';
}

echo '
</tbody>
</table>
';

?>

