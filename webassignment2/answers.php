<?php
session_start();
$answers = $_SESSION['answers'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Correct Answers</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>Correct Answers</h2>

<?php foreach($answers as $num => $q){ ?>
<div class="answer-box">
<p><b>Q<?php echo $num; ?>:</b> <?php echo $q[0]; ?></p>
<p class="correct">Answer: <?php echo $q[2]; ?></p>
</div>
<?php } ?>

<a href="dashboard.php" class="btn">Back</a>

</div>

</body>
</html>