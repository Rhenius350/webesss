<?php
 include "config.php";
 $name=$_POST["name"];
 $age=$_POST["age"];
 $con->query("Insert into stu values('$name',$age);");
 header("Location:index.html");
 ?>