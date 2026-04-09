<?php
session_start();

if(!isset($_SESSION['user'])){
header("Location: login.php");
exit();
}

$questions = [
1 => ["Which language is used for web apps?", ["PHP","Python","C++"], "PHP"],
2 => ["Which is a frontend language?", ["HTML","Java","C"], "HTML"],
3 => ["Which tag creates a link in HTML?", ["a","link","href"], "a"],
4 => ["Which CSS property controls text size?", ["font-size","text-style","size"], "font-size"],
5 => ["Which symbol is used for class selector?", [".","#","*"], "."],
6 => ["Which method sends data securely?", ["POST","GET","PUT"], "POST"],
7 => ["Which is a JavaScript framework?", ["React","Laravel","Django"], "React"],
8 => ["Which database is used with PHP?", ["MySQL","MongoDB","Oracle"], "MySQL"],
9 => ["Which HTML tag is used for images?", ["img","src","image"], "img"],
10 => ["Which protocol is used for websites?", ["HTTP","FTP","SMTP"], "HTTP"]
];
if(isset($_POST['submit'])){
$score = 0;
$userAnswers = [];

foreach($questions as $num => $q){

$userAnswer = $_POST["q$num"] ?? "";
$userAnswers[$num] = $userAnswer;

if($userAnswer == $q[2]){
$score++;
}
}

$_SESSION['score'] = $score;
$_SESSION['correct_answers'] = $questions;
$_SESSION['user_answers'] = $userAnswers;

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

<h2>Answer All Questions</h2>

<form method="post">

<?php foreach($questions as $num => $q){ ?>

<div class="question-box">

<div class="question-title">
Q<?php echo $num; ?>. <?php echo $q[0]; ?>
</div>

<div class="options">
<?php foreach($q[1] as $opt){ ?>
<label>
<input type="radio" name="q<?php echo $num; ?>" value="<?php echo $opt; ?>" required>
<?php echo $opt; ?>
</label>
<?php } ?>
</div>

</div>

<?php } ?>

<div style="text-align:center;">
<button type="submit" name="submit">Submit Quiz</button>
</div>

</form>

</div>

</body>
</html>