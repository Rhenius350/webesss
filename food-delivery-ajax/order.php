<?php
header("Content-Type: text/html; charset=UTF-8");
$customer = $_POST['customer'];
$food = $_POST['food'];
$quantity = $_POST['quantity'];

if($customer == "" || $quantity == "")
{
    echo "All fields are required!";
    exit();
}

$price = 0;

if($food == "Pizza")
    $price = 200;
elseif($food == "Burger")
    $price = 120;
elseif($food == "Pasta")
    $price = 150;
elseif($food == "Sandwich")
    $price = 100;

$total = $price * $quantity;

echo "Order Successful! <br>
Customer: $customer <br>
Food Item: $food <br>
Quantity: $quantity <br>
Total Amount: ₹$total";

?>