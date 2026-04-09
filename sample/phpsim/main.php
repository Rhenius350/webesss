<?php
if($_SERVER["REQUEST_METHOD"]=="POST")
    {
        $name=$_POST["name"];
        $age=$_POST["age"];
        echo "<p>". $name . "</p>";
        echo "<p>". $age . "</p>";
    }
?>