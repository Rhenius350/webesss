<?php
session_start();

$questions = [
1 => ["Which language is used for web apps?", ["PHP","Python","Java"], "PHP"],
2 => ["What does HTTP stand for?", ["HyperText Transfer Protocol","High Transfer Text Protocol","Hyper Tool Transfer Protocol"], "HyperText Transfer Protocol"],
3 => ["Which is a frontend language?", ["HTML","PHP","MySQL"], "HTML"],
4 => ["Which database is commonly used with PHP?", ["MySQL","Oracle","MongoDB"], "MySQL"],
5 => ["Which symbol is used for comments in PHP?", ["//","#","Both"], "Both"],
6 => ["Which tag is used for headings?", ["h1","p","span"], "h1"],
7 => ["CSS stands for?", ["Cascading Style Sheets","Color Style Sheets","Computer Style Sheets"], "Cascading Style Sheets"],
8 => ["Which superglobal holds form data in PHP?", ["$_POST","$_GET","$_REQUEST"], "$_POST"],
9 => ["Which company developed PHP?", ["Zend","Microsoft","Google"], "Zend"],
10 => ["Which is not a programming language?", ["HTML","Java","Python"], "HTML"]
];

if(isset($_POST['submit'])){
$score = 0;

foreach($questions as $num => $q){
if(isset($_POST["q$num"]) && $_POST["q$num"] == $q[2]){
$score++;
}
}

$_SESSION['score'] = $score;
$_SESSION['answers'] = $questions;

header("Location: dashboard.php");
exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Quiz</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>Quiz Questions</h2>

<form method="post">

<?php foreach($questions as $num => $q){ ?>
<div class="question-box">
<p><b>Q<?php echo $num; ?>:</b> <?php echo $q[0]; ?></p>

<?php foreach($q[1] as $opt){ ?>
<label>
<input type="radio" name="q<?php echo $num; ?>" value="<?php echo $opt; ?>" required>
<?php echo $opt; ?>
</label><br>
<?php } ?>

</div>
<?php } ?>

<button type="submit" name="submit" class="btn">Submit Quiz</button>

</form>
</div>

</body>
</html>