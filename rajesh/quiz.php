<?php
session_start();
include "db.php";
if(!isset($_SESSION['username'])){
    header("Location: username.php");
}
$questions = [
["question"=>"Which protocol is used to send emails?",
"options"=>["HTTP","SMTP","FTP","TCP"],
"answer"=>"SMTP"],
["question"=>"Which layer of OSI model handles routing?",
"options"=>["Transport","Network","Session","Data Link"],
"answer"=>"Network"],
["question"=>"What does IP stand for?",
"options"=>["Internet Process","Internet Protocol","Internal Protocol","Interconnect Process"],
"answer"=>"Internet Protocol"],
["question"=>"Which scheduling algorithm uses time slices?",
"options"=>["FCFS","Round Robin","Priority","SJF"],
"answer"=>"Round Robin"],
["question"=>"Which device connects different networks?",
"options"=>["Switch","Router","Hub","Repeater"],
"answer"=>"Router"],
["question"=>"Which OS manages hardware and software?",
"options"=>["Compiler","Operating System","Application","Database"],
"answer"=>"Operating System"],
["question"=>"Which port number is used by HTTP?",
"options"=>["21","25","80","443"],
"answer"=>"80"],
["question"=>"Which OS concept prevents deadlock?",
"options"=>["Mutual Exclusion","Banker's Algorithm","Paging","Segmentation"],
"answer"=>"Banker's Algorithm"],
["question"=>"Which protocol is secure version of HTTP?",
"options"=>["FTP","HTTPS","SMTP","TCP"],
"answer"=>"HTTPS"],
["question"=>"Which memory is fastest?",
"options"=>["RAM","Cache","Hard Disk","ROM"],
"answer"=>"Cache"]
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
<link rel="stylesheet" href="style.css">
<title>Quiz</title>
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