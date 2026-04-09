<?php
session_start();
if(!isset($_SESSION['user'])){
header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Quiz Details</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h2>Welcome <?php echo $_SESSION['user']; ?></h2>

<div class="card">
<h3>Quiz Information</h3>
<p>Total Questions: 10</p>
<p>Each question carries 1 mark</p>
<p>No negative marks</p>

<a href="quiz.php" class="btn">Start Quiz</a>
</div>

</div>

</body>
</html>