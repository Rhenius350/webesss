<?php
header("Content-Type: text/html; charset=UTF-8");

$customer = $_POST['customer'];
$movie = $_POST['movie'];
$seat = $_POST['seat_type'];
$tickets = $_POST['tickets'];

if($customer == "" || $tickets == "")
{
    echo "All fields are required!";
    exit();
}

$price = 0;

if($seat == "Silver")
    $price = 150;
elseif($seat == "Gold")
    $price = 250;
elseif($seat == "Platinum")
    $price = 350;

$total = $price * $tickets;

echo "Booking Successful! 🎉<br>
Customer: $customer <br>
Movie: $movie <br>
Seat Type: $seat <br>
Tickets: $tickets <br>
Total Amount: ₹$total";
?>