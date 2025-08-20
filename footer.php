
<?php
    include "connection.php";
    $url_name = explode('/',$_SERVER['REQUEST_URI'])[3];
    $url_self = explode('/',$_SERVER['PHP_SELF'])[3];
?>

    
        <div style="background-color: #222222;">
    <div class="container p-5 text-white">
        <p class="h3 text-center fw-bold">GET 10% OFF</p>
        <p class="text-center">Be the first to get the latest news about trends, promotions, and much more!</p>
        <div class="d-flex justify-content-center">
            <input type="email" class="form-control rounded-0 py-3 px-3 w-50 action_table_white border-0 footer-input focus-ring focus-ring-dark" id="exampleFormControlInput1" placeholder="Your email address" style="background-color: #353535;">
            <button class="btn btn-grey ms-3 rounded-0 p-3 px-5">JOIN</button>
        </div>
        <div class="row my-5">
            <div class="col-sm-4">
                <a class="h2 action_table_white" href="homepage.php">E-commerce</a>
                <p class="my-3">1418 River Drive, Suite 35 Cottonhall, CA 9622 United States</p>
                <p>sale@ecommerce.com</p>
                <p>+91 9876543210</p>
                <p>
                    <a href="" class="action_table_white mx-2"><i class="bi bi-facebook"></i></a>
                    <a href="" class="action_table_white mx-2"><i class="bi bi-twitter"></i></a>
                    <a href="" class="action_table_white mx-2"><i class="bi bi-instagram"></i></a>
                    <a href="" class="action_table_white mx-2"><i class="bi bi-youtube"></i></a>
                    <a href="" class="action_table_white mx-2"><i class="bi bi-linkedin"></i></a>
                </p>
            </div>
            <div class="col-sm-3">
                <p class="h5">COMPANY</p>
                <ul class="p-0 m-0">
                    <li class="list-group-item p-0 m-0 my-2"><a href="" class="action_table_white">About us</a></li>
                    <li class="list-group-item p-0 m-0 my-2"><a href="" class="action_table_white">Careers</a></li>
                    <li class="list-group-item p-0 m-0 my-2"><a href="" class="action_table_white">Affiliates</a></li>
                    <li class="list-group-item p-0 m-0 my-2"><a href="" class="action_table_white">Blog</a></li>
                    <li class="list-group-item p-0 m-0 my-2"><a href="" class="action_table_white">Contact Us</a></li>
                </ul>
            </div>
            <div class="col-sm-3">
                <p class="h5">SHOP</p>
                <ul class="p-0 m-0">
                    <li class="list-group-item p-0 m-0 my-2"><a href="" class="action_table_white">Accessories</a></li>
                    <li class="list-group-item p-0 m-0 my-2"><a href="" class="action_table_white">Men</a></li>
                    <li class="list-group-item p-0 m-0 my-2"><a href="" class="action_table_white">Dresses</a></li>
                    <li class="list-group-item p-0 m-0 my-2"><a href="" class="action_table_white">Women</a></li>
                    <li class="list-group-item p-0 m-0 my-2"><a href="" class="action_table_white">Shop All</a></li>
                </ul>
            </div>
            <div class="col-sm-2">
                <p class="h5">HELP</p>
                <ul class="p-0 m-0">
                    <li class="list-group-item p-0 m-0 my-2"><a href="" class="action_table_white">Customer Service</a></li>
                    <li class="list-group-item p-0 m-0 my-2"><a href="" class="action_table_white">My account</a></li>
                    <li class="list-group-item p-0 m-0 my-2"><a href="" class="action_table_white">Find a Store</a></li>
                    <li class="list-group-item p-0 m-0 my-2"><a href="" class="action_table_white">Legal & Privacy</a></li>
                    <li class="list-group-item p-0 m-0 my-2"><a href="" class="action_table_white">Contact</a></li>
                </ul>
            </div>
        </div>
        <hr class="w-100">
        <div class="row pt-5">
            <p class="text-center">@2023 copyright</p>
        </div>
    </div>
</div>
        
        
        
        <?php
    




