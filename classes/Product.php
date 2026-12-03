<?php
require_once "Database.php";

class Product extends Database
{
    public function getAllProducts()
    {
        $sql = "SELECT * FROM products";

        if($result = $this->conn->query($sql)){
            return $result;
        }else {
            die('Error retrieving all products: ' . $this->conn->error);
        }
    }
    
    public function displaySpecificProduct($product_id){
        $sql = "SELECT * FROM products WHERE id = '$product_id'";

        if($result = $this->conn->query($sql)){
            return $result->fetch_assoc();
        }else{
            die("Error in retrieving product: ".$this->conn->error);
        }
    }

    public function editProduct($product_id, $product_name, $price, $quantity){
        $sql = "UPDATE `Products` SET `product_name`='$product_name',`price`='$price',`quantity`='$quantity' WHERE id = $product_id";
        if($this->conn->query($sql)){
            header("location: ../views/dashboard.php");
            exit;
        }else{
            die("Error in editing product: ".$this->conn->error);
        }
    }

    public function deleteProduct($product_id){
        $sql = "DELETE FROM products WHERE id = '$product_id'";

            if($this->conn->query($sql)){
            header("location: ../views/dashboard.php");
            exit;
        }else{
            die("Error in deleting product: ".$this->conn->error);
        }
    }
    

    

    public function addProduct($request)
    {
        $product_name = $request['product_name'];
        $price = $request['price'];
        $quantity = $request['quantity'];

        $sql = "INSERT INTO `Products`(`product_name`, `price`, `quantity`) VALUES ('$product_name','$price','$quantity')";

        if($this->conn->query($sql)){
             header('location: ../views/dashboard.php');
            exit;
        }else {
            die('Error adding product: ' . $this->conn->error);
        }
    }

    public function adjustStock($product_id, $buy_quantity){
        $sql = "UPDATE products
        SET quantity = quantity - '$buy_quantity'
        WHERE id = '$product_id'";
    if($this->conn->query($sql)){
    header("location: ../views/dashboard.php");
    exit;
    }else{
        die("Error in adjusting stock: ".$this->conn->error);
    }
    }
}