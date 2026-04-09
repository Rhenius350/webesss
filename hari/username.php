<?php
session_start();
if(isset($_POST['start'])){
    $_SESSION['username'] = $_POST['username'];
    $_SESSION['score'] = 0;
    $_SESSION['current'] = 0;
    $_SESSION['answers'] = [];
    header("Location: quiz.php");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Aptitude Quiz</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h1>Placement Training Aptitude Quiz</h1>
<form method="post">
<input type="text" name="username" placeholder="Enter your name" required>
<button name="start">Start Quiz</button>
</form>
</div>
</body>
</html>