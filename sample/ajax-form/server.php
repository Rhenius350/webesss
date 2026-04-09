<?php

$name = $_POST['name'] ?? "";
$email = $_POST['email'] ?? "";
$password = $_POST['password'] ?? "";
$phone = $_POST['phone'] ?? "";
$gender = $_POST['gender'] ?? "";

// 🔴 Check empty
if(empty($name) || empty($email) || empty($password) || empty($phone) || empty($gender)){
    echo "❌ All fields are required!";
    exit();
}

// 🔴 Email validation
if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
    echo "❌ Invalid email format!";
    exit();
}

// 🔴 Password validation
if(strlen($password) < 6){
    echo "❌ Password must be at least 6 characters!";
    exit();
}

// 🔴 Phone validation
if(!preg_match("/^[0-9]{10}$/", $phone)){
    echo "❌ Invalid phone number!";
    exit();
}

// ✅ SUCCESS
echo "✅ Registration Successful for " . htmlspecialchars($name);

?>