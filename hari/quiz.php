<?php
session_start();
include "db.php";
if(!isset($_SESSION['username'])){
    header("Location: username.php");
}
$questions = [
["question"=>"What is 15 + 27?",
"options"=>["40","42","45","47"],
"answer"=>"42"],
["question"=>"If a train travels 60 km in 1 hour, what is its speed?",
"options"=>["50 km/h","60 km/h","70 km/h","80 km/h"],
"answer"=>"60 km/h"],
["question"=>"What is the square of 12?",
"options"=>["124","144","154","164"],
"answer"=>"144"],
["question"=>"Average of 10, 20, 30?",
"options"=>["20","25","30","15"],
"answer"=>"20"],
["question"=>"Find the next number: 2, 4, 8, 16, ?",
"options"=>["18","20","32","24"],
"answer"=>"32"],
["question"=>"If 5 workers complete work in 10 days, how many days for 1 worker?",
"options"=>["50","40","20","10"],
"answer"=>"50"],
["question"=>"What is 25% of 200?",
"options"=>["25","50","75","100"],
"answer"=>"50"],
["question"=>"Simplify: 9 × 8",
"options"=>["72","81","64","69"],
"answer"=>"72"],
["question"=>"Find missing number: 3, 6, 9, 12, ?",
"options"=>["14","15","16","18"],
"answer"=>"15"],
["question"=>"What is 100 ÷ 5?",
"options"=>["15","20","25","30"],
"answer"=>"20"]
];
$current = $_SESSION['current'];
$total = count($questions);
if(isset($_POST['next'])){
$selected = $_POST['option'];
$_SESSION['answers'][$current] = $selected;
if($selected == $questions[$current]['answer']){
$_SESSION['score']++;
}
$_SESSION['current']++;
if($_SESSION['current'] < $total){
header("Location: quiz.php");
}
else{
header("Location: result.php");
}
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
<h2>Question <?php echo $current+1; ?> / <?php echo $total; ?></h2>
<form method="post">
<p><?php echo $questions[$current]['question']; ?></p>
<?php
foreach($questions[$current]['options'] as $option){
echo "<label><input type='radio' name='option' value='$option' required> $option</label><br>";
}
?>
<br>
<button name="next">Next</button>
</form>
</div>
</body>
</html>