<?php
session_start();

if(isset($_POST['login'])){
$username = $_POST['username'];
$password = $_POST['password'];

if($username == "admin" && $password == "1234"){
$_SESSION['user'] = $username;
header("Location: quiz_details.php");
exit();
}
else{
$error = "Invalid Username or Password";
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Quiz Login</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>Quiz Application</h2>

<form method="post">
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit" name="login">Login</button>
</form>

<?php if(isset($error)){ ?>
<p class="error"><?php echo $error; ?></p>
<?php } ?>

</div>

</body>
</html>