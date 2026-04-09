<?php
 $con=new mysqli("localhost","root","","aravi");
 if($con->connect_error){
    die("Coneectin failed".$con->connect_error);
 }
 ?>