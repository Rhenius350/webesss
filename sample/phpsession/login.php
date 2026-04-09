<?php
 session_start();
 $username=$_POST["name"];
 $password=$_POST["password"];
 if($username=="aravi" && $password=123){
    $_SESSION["username"]=$username;
    setcookie("sessionid",session_id(),time()+3600);
    header("Location:main.php");
 }
 ?>