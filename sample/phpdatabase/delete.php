<?php
 include "config.php";
 $name=$_GET["name"];
 $con->query("delete from stu where name='$name';");
 header("Location:main.php");
 ?>