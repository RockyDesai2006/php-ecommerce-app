<?php
include "connection.php";



$max_val = $_POST['max_val'];
$min_val = $_POST['min_val'];




if(isset($_POST['cat'])){

  $cat = $_POST['cat'];
  $insert_data = implode("','", $cat);
  $ins_data = implode(", ", $cat);

  // print_r($cat);  
  // echo "<br>".$insert_data;  

                $sel_product_1 = "SELECT * FROM `products` WHERE `price` BETWEEN '$min_val' AND '$max_val' AND `categories` IN ('".$insert_data."') ";
                $sel_product_2 = "SELECT * FROM `products` WHERE `price` BETWEEN '$min_val' AND '$max_val' AND `categories` IN ('".$insert_data."') ";

                $result_1 = $conn->query($sel_product_1);
                $result_2 = $conn->query($sel_product_2);

                if ($result_1->num_rows > 0) {
                echo '
                <div class="container">
                  <div class="row">
                    <p class="h1 fw-bold text-center my-5">ALL PRODUCTS</p>
                  </div>
                <div class="row d-flex">
                ';
                // output data of each row
                
                while($row_1 = $result_1->fetch_assoc()) {
                    
                    echo '
                    
                    <div class="col-4 item best-selling-card rounded-4">
                      <div class="card ihov border-0 rounded-4">
                        <img src="images/'.$row_1['image_1'].'" class="card-img-top img-hov img-fluid rounded-4" style="height: 360.75px; width: 298px;">
                        <div class="card-img-overlay rounded-4">';

                        if(isset($_SESSION['user'])){
                          echo'
                          <div class="bg-white d-inline-block rounded-circle p-1 px-2 wish-logo-hov"><i class="bi bi-suit-heart"></i></div>
                          ';
                        }else{
                          echo'
                          <a class="bg-white d-inline-block rounded-circle p-1 px-2 wish-logo-hov action_table" href="login"><i class="bi bi-suit-heart"></i></a>
                          ';
                        }
                        echo'
                        </div>
                      </div>
                      <div class="card-btns" >';
                      if(isset($_SESSION['user'])){
                        if($_SESSION['user']['role']==2){
                          echo'
                          <a type="button" class="btn btn-dark rounded-start-4 rounded-0 m-0 w-50 text-uppercase" href="add_to_cart.php?stock=1&product_id_cart='.$row_1['id'].'"><p class="p-0 m-0">Add to Cart</p></a>
                          ';
                        }
                        else {
                          echo'
                          <a type="button" class="btn btn-dark rounded-start-4 rounded-0 m-0 w-50 text-uppercase"><p class="p-0 m-0">Add to Cart</p></a>
                          ';
                        }
                      }else{
                        echo'
                        <a class="btn btn-dark rounded-start-4 rounded-0 m-0 w-50 text-uppercase" href="login"><p class="p-0 m-0">Add to Cart</p></a>
                        ';
                      }
                      echo'
                          
                      <a type="button" class="btn btn-dark rounded-end-4 rounded-0 m-0 w-50 text-uppercase" data-bs-toggle="modal" data-bs-target="#'.$row_1['id'].'_Modal"><p class="p-0 m-0">quick view</p></a>

                      </div>
                      <div class="h5">
                        <p class="badge bg-white p-0 m-0 text-danger text-capitalize">'.$row_1['categories'].'</p>
                        <a class="text-black d-block" href="single_product.php?product_id='.$row_1['id'].'">'.$row_1['name'].'</a>
                        <p class="text-secondary d-inline-block">$</p>
                        <p class="text-secondary d-inline-block">'.$row_1['price'].'</p>
                        <input class="text-secondary price_ele d-inline-block d-none" value="'.$row_1['price'].'">
                      </div>
                    </div>
                    
                    ';
                    
                }
                echo '
                  </div>
                </div>
                ';
                } else {



                    echo '
                    <div class="alert alert-warning rounded-0 " role="alert">
                    <i class="bi bi-exclamation-triangle-fill"></i> <p class="d-inline-block text-capitalize p-0 m-0"> No Product Found Of '.$ins_data.' Category. </p>
                    </div>
                    ';
                }



                

                if ($result_2->num_rows > 0) {
                
                while($row_2 = $result_2->fetch_assoc()) {
                    
                    echo '
                    
                  <div class="modal fade rounded-0 " id="'.$row_2['id'].'_Modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog rounded-0 modal-dialog-centered modal-lg">
                      <div class="modal-content rounded-0">
                        <div class="modal-header rounded-0" >
                          <p class="h1 modal-title fs-5" id="exampleModalLabel">'.$row_2['name'].'</p>
                          <button type="button" class="btn-close focus-ring focus-ring-dark" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-0">
                          <div class="row m-0">
                            <div class="col-5 m-0 p-0">

                              <div id="carouselExample_'.$row_2['id'].'" class="carousel slide m-0">
                              <div class="carousel-inner m-0">
                                <div class="carousel-item active">
                                  <img src="images/'.$row_2['image_1'].'" class="d-block img-fluid">
                                </div>
                                <div class="carousel-item">
                                  <img src="images/'.$row_2['image_2'].'" class="d-block img-fluid">
                                </div>
                                <div class="carousel-item">
                                  <img src="images/'.$row_2['image_3'].'" class="d-block img-fluid">
                                </div>
                                <div class="carousel-item">
                                  <img src="images/'.$row_2['image_4'].'" class="d-block img-fluid">
                                </div>
                              </div>
                              <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample_'.$row_2['id'].'" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                              </button>
                              <button class="carousel-control-next" type="button" data-bs-target="#carouselExample_'.$row_2['id'].'" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                              </button>
                              </div>


                            </div>

                            <div class="col-7 p-3">

                              <p class="h1 text-dark text-capitalize p-0 m-0">'.$row_2['name'].'</p>
                              <p class="h4 text-dark p-0 m-0">$'.$row_2['price'].'</p>
                              <p class="text-secondary p-0 m-0">'.$row_2['discription'].'</p>

                              <div class="my-3 d-flex">
                                <input type="number" name="stock" min="1" max="'.$row_2["stocks"].'" value="1" class="form-control focus-ring focus-ring-dark w-25 rounded-0 p-3 border border-dark-subtle" id="recipient-name" required>';
                                if(isset($_SESSION['user'])){
                                  echo'<button type="submit" id="button" class="btn btn-dark-1 rounded-0 w-75 p-3 mx-3 ft">ADD TO CART</button>';
                                }else{
                                  echo'<a class="btn btn-dark-1 rounded-0 w-75 p-3 mx-3 ft" href="login_form.php">LOGIN TO ADD TO CART</a>';
                                }
                                echo'
                            </div>

                            <div class="d-block pb-4">
                              <p class="text-capitalize text-secondary p-0 m-0">availability: <emp class="text-black">'.$row_2['stocks'].' (stocks)</emp></p>
                              <p class="text-capitalize text-secondary p-0 m-0">categories: <emp class="text-black">'.$row_2['categories'].'</emp></p>
                            </div>

                            
                              

                              
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                    
                    ';
                    
                }
                }

}else{

                $sel_product_1 = "SELECT * FROM `products` WHERE `price` BETWEEN '$min_val' AND '$max_val' ";
                $sel_product_2 = "SELECT * FROM `products` WHERE `price` BETWEEN '$min_val' AND '$max_val' ";

                $result_1 = $conn->query($sel_product_1);
                $result_2 = $conn->query($sel_product_2);

                if ($result_1->num_rows > 0) {
                echo '
                <div class="container">
                  <div class="row">
                    <p class="h1 fw-bold text-center my-5">ALL PRODUCTS</p>
                  </div>
                <div class="row d-flex">
                ';
                // output data of each row
                
                while($row_1 = $result_1->fetch_assoc()) {
                    
                    echo '
                    
                    <div class="col-4 item best-selling-card rounded-4">
                      <div class="card border-0 rounded-4">
                        <img src="images/'.$row_1['image_1'].'" class="card-img-top img-fluid rounded-4" style="height: 360.75px; width: 298px;">
                        <div class="card-img-overlay rounded-4">';

                        if(isset($_SESSION['user'])){
                          echo'
                          <div class="bg-white d-inline-block rounded-circle p-1 px-2 wish-logo-hov"><i class="bi bi-suit-heart"></i></div>
                          ';
                        }else{
                          echo'
                          <a class="bg-white d-inline-block rounded-circle p-1 px-2 wish-logo-hov action_table" href="login"><i class="bi bi-suit-heart"></i></a>
                          ';
                        }
                        echo'
                        </div>
                      </div>
                      <div class="card-btns" >';
                      if(isset($_SESSION['user'])){
                        if($_SESSION['user']['role']==2){
                          echo'
                          <a type="button" class="btn btn-dark rounded-start-4 rounded-0 m-0 w-50 text-uppercase" href="add_to_cart.php?stock=1&product_id_cart='.$row_1['id'].'"><p class="p-0 m-0">Add to Cart</p></a>
                          ';
                        }
                        else {
                          echo'
                          <a type="button" class="btn btn-dark rounded-start-4 rounded-0 m-0 w-50 text-uppercase"><p class="p-0 m-0">Add to Cart</p></a>
                          ';
                        }
                      }else{
                        echo'
                        <a class="btn btn-dark rounded-start-4 rounded-0 m-0 w-50 text-uppercase" href="login"><p class="p-0 m-0">Add to Cart</p></a>
                        ';
                      }
                      echo'
                          
                      <a type="button" class="btn btn-dark rounded-end-4 rounded-0 m-0 w-50 text-uppercase" data-bs-toggle="modal" data-bs-target="#'.$row_1['id'].'_Modal"><p class="p-0 m-0">quick view</p></a>

                      </div>
                      <div class="h5">
                        <p class="badge bg-white p-0 m-0 text-danger text-capitalize">'.$row_1['categories'].'</p>
                        <a class="text-black d-block" href="single_product.php?product_id='.$row_1['id'].'">'.$row_1['name'].'</a>
                        <p class="text-secondary d-inline-block">$</p>
                        <p class="text-secondary d-inline-block">'.$row_1['price'].'</p>
                        <input class="text-secondary price_ele d-inline-block d-none" value="'.$row_1['price'].'">
                      </div>
                    </div>
                    
                    ';
                    
                }
                echo '
                  </div>
                </div>
                ';
                } else {
                    echo '
                    <div class="alert alert-warning rounded-0 " role="alert">
                    <i class="bi bi-exclamation-triangle-fill"></i> <p class="d-inline-block text-capitalize p-0 m-0"> No Product Found. </p>
                    </div>
                    ';
                }



                

                if ($result_2->num_rows > 0) {
                
                while($row_2 = $result_2->fetch_assoc()) {
                    
                    echo '
                    
                  <div class="modal fade rounded-0 " id="'.$row_2['id'].'_Modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog rounded-0 modal-dialog-centered modal-lg">
                      <div class="modal-content rounded-0">
                        <div class="modal-header rounded-0" >
                          <p class="h1 modal-title fs-5" id="exampleModalLabel">'.$row_2['name'].'</p>
                          <button type="button" class="btn-close focus-ring focus-ring-dark" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-0">
                          <div class="row m-0">
                            <div class="col-5 m-0 p-0">

                              <div id="carouselExample" class="carousel slide m-0">
                              <div class="carousel-inner m-0">
                                <div class="carousel-item active">
                                  <img src="images/'.$row_2['image_1'].'" class="d-block img-fluid">
                                </div>
                                <div class="carousel-item">
                                  <img src="images/'.$row_2['image_2'].'" class="d-block img-fluid">
                                </div>
                                <div class="carousel-item">
                                  <img src="images/'.$row_2['image_3'].'" class="d-block img-fluid">
                                </div>
                                <div class="carousel-item">
                                  <img src="images/'.$row_2['image_4'].'" class="d-block img-fluid">
                                </div>
                              </div>
                              <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                              </button>
                              <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                              </button>
                              </div>


                            </div>

                            <div class="col-7 p-3">

                              <p class="h1 text-dark text-capitalize p-0 m-0">'.$row_2['name'].'</p>
                              <p class="h4 text-dark p-0 m-0">$'.$row_2['price'].'</p>
                              <p class="text-secondary p-0 m-0">'.$row_2['discription'].'</p>

                              <div class="my-3 d-flex">
                                <input type="number" name="stock" min="1" max="'.$row_2["stocks"].'" value="1" class="form-control focus-ring focus-ring-dark w-25 rounded-0 p-3 border border-dark-subtle" id="recipient-name" required>';
                                if(isset($_SESSION['user'])){
                                  if($_SESSION['user']['role']==2){
                                    echo '<button type="submit" id="button" class="btn btn-dark-1 rounded-0 w-75 p-3 mx-3 ft">ADD TO CART</button>';
                                  }
                                  else {
                                    echo '<a class="btn btn-dark-1 rounded-0 w-75 p-3 mx-3 ft">ADD TO CART</a>';
                                  }
                                }else{
                                  echo'<a class="btn btn-dark-1 rounded-0 w-75 p-3 mx-3 ft" href="login_form.php">LOGIN TO ADD TO CART</a>';
                                }
                                echo'
                            </div>

                            <div class="d-block pb-4">
                              <p class="text-capitalize text-secondary p-0 m-0">availability: <emp class="text-black">'.$row_2['stocks'].' (stocks)</emp></p>
                              <p class="text-capitalize text-secondary p-0 m-0">categories: <emp class="text-black">'.$row_2['categories'].'</emp></p>
                            </div>

                            
                              

                              
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                    
                    ';
                    
                }
                }
}


                  
                  
                  
                  ?>