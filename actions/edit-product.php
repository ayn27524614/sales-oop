<?php
include "../classes/Product.php";

//Create an obj
$product = new Product;

//Call the method
$product_id = $_GET['product_id'];
$product_name = $_POST['product_name'];
$price = $_POST['price'];
$quantity = $_POST['quantity'];
$product->editProduct($product_id, $product_name, $price, $quantity);
?>

