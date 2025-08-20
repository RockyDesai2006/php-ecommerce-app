<?php

function rout($url,$filepath){
    $base = "/rocky/e-commerce";
    $request = $_SERVER['REQUEST_URI'];
    
      if($request == $base.'/'.$url || $request == $base.'/'.$url.'/'){ 
            require __DIR__ .'/'.$filepath.'.php';
      }
    
}

rout('','homepage');
rout('home','homepage');
rout('login','login_form');
rout('login_admin','login_admin');
rout('sign_in','sign_in');
rout('admin','admin_panal');
rout('users','all_users');
rout('vendors','all_venders');
rout('order_items','order_items');

rout('account','my_account');
rout('orders','my_orders');
rout('add_products','add_products');
rout('my_products','products_table');
rout('account_info','account_information');
rout('my_reviews','my_product_reviews');
rout('newsletter_subscriptions','newsletter_subscriptions');
rout('payment_methods','stored_payment_methods');
rout('wishlist','my_wishlist');
rout('cart','my_cart');
rout('products','all_products');






?>