<?php
 session_start();
 if(isset($_SESSION["username"])){
    echo "<p> USERNAME:" .$_SESSION["username"]. "</p>";
 }
 else{
    header("Location:index.html");
 }
 if(isset($_COOKIE["sessionid"])){
echo "<p> SESSIONID:".$_COOKIE["sessionid"]. "</p>";
 }
 else{
    header("Location:index.html");
 }
 echo "<a href='logout.php'>Logout</a>";
 ?>