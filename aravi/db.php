<?php
$host = "localhost";
$user = "root";  // default XAMPP MySQL user
$password = "";  // default password is empty
$database = "quiz_db";

$conn = new mysqli($host, $user, $password, $database);

if($conn->connect_error){
    die("Connection failed: " . $conn->connect_error);
}
?>