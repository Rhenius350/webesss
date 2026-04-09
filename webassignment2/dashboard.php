<?php
session_start();
if(!isset($_SESSION['user'])){
header("Location: login.php");
}

$score = $_SESSION['score'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h2>Quiz Result</h2>
<h3>Your Score: <?php echo $score; ?> / 10</h3>

<a href="answers.php" class="btn">View Answers</a>
<a href="logout.php" class="logout">Logout</a>

</div>

</body>
</html>