<?php
session_start();
include "db.php";
$user = $_SESSION['username'];
$score = $_SESSION['score'];
$answers = $_SESSION['answers'];
$stmt = $conn->prepare("INSERT INTO  aptitude_quiz_result (username, score) VALUES (?, ?)");
$stmt->bind_param("si", $user, $score);
$stmt->execute();
$stmt->close();
?>
<!DOCTYPE html>
<html>
<head>
<title>Result</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h1>Quiz Completed</h1>
<h2><?php echo $user; ?> Score: <?php echo $score; ?>/10</h2>
<button onclick="document.getElementById('users').style.display='block'">
View All Users Result
</button>
<div id="users" style="display:none">
<h3>All Users Scores</h3>
<table>
<tr>
<th>Name</th>
<th>Score</th>
<th>Date</th>
</tr>
<?php
$result = $conn->query("SELECT * FROM  aptitude_quiz_result ORDER BY id DESC");
while($row = $result->fetch_assoc()){
echo "<tr>
<td>{$row['username']}</td>
<td>{$row['score']}</td>
<td>{$row['submitted_at']}</td>
</tr>";
}
?>
</table>
</div>
<br>
<a href="username.php"><button>Restart Quiz</button></a>
</div>
</body>
</html>