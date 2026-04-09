<?php

$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];

if($username == "" || $email == "" || $password == "")
{
    echo "All fields required!";
}
else
{
    echo "Registration Successful!";
}

?>