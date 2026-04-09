<?php
session_start();

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    if($username == "admin" && $password == "123"){
        $_SESSION['user'] = $username;
        header("Location: booking.php");
        exit();
    } else {
        $error = "Invalid Login!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Theatre Login</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>Royal Star Theatre</h2>

<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

<form method="POST">
<input type="text" name="username" placeholder="Enter Username" required><br>
<input type="password" name="password" placeholder="Enter Password" required><br>
<button type="submit" name="login">Login</button>
</form>
</div>

</body>
</html>