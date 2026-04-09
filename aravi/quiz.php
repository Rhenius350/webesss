<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: username.php");
    exit;
}
include 'db.php';

// Full Stack Quiz Questions
$questions = [
    ["question"=>"Which language is primarily used for backend development?",
     "options"=>["HTML","CSS","JavaScript","PHP"], "answer"=>"PHP"],
    ["question"=>"Which framework is commonly used with JavaScript for frontend?",
     "options"=>["React","Django","Flask","Laravel"], "answer"=>"React"],
    ["question"=>"What does SQL stand for?",
     "options"=>["Structured Query Language","Simple Query Language","Sequential Query List","Standard Query Link"], "answer"=>"Structured Query Language"],
    ["question"=>"Which of the following is a NoSQL database?",
     "options"=>["MySQL","MongoDB","PostgreSQL","Oracle"], "answer"=>"MongoDB"],
    ["question"=>"Which HTTP method is used to update a resource?",
     "options"=>["GET","POST","PUT","DELETE"], "answer"=>"PUT"],
    ["question"=>"Which CSS property is used for flex layouts?",
     "options"=>["display: flex","position: flex","float: flex","align: flex"], "answer"=>"display: flex"],
    ["question"=>"Which of these is a server-side JavaScript environment?",
     "options"=>["Node.js","React.js","Vue.js","Angular.js"], "answer"=>"Node.js"],
    ["question"=>"Which tool is used for version control?",
     "options"=>["Git","Docker","Jenkins","Webpack"], "answer"=>"Git"],
    ["question"=>"Which protocol is used for secure communication over the web?",
     "options"=>["HTTP","FTP","SMTP","HTTPS"], "answer"=>"HTTPS"],
    ["question"=>"Which of these is NOT part of the MERN stack?",
     "options"=>["MongoDB","Express","Ruby on Rails","Node.js"], "answer"=>"Ruby on Rails"]
];

$current = $_SESSION['current'];
$total = count($questions);

if(isset($_POST['submit'])){
    $selected = $_POST['option'];
    $_SESSION['answers'][$current] = $selected;

    if($selected == $questions[$current]['answer']){
        $_SESSION['score'] += 1;
    }
    $_SESSION['current'] += 1;

    if($_SESSION['current'] < $total){
        header("Location: quiz.php");
    } else {
        header("Location: result.php");
    }
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Full Stack Quiz</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Hello, <?php echo $_SESSION['username']; ?>! Question <?php echo $current + 1; ?> of <?php echo $total; ?></h2>
    <form method="post" action="">
        <div class="quiz-question"><?php echo $questions[$current]['question']; ?></div>
        <div class="quiz-options">
            <?php foreach($questions[$current]['options'] as $option){ ?>
                <label>
                    <input type="radio" name="option" value="<?php echo $option; ?>" required> <?php echo $option; ?>
                </label>
            <?php } ?>
        </div>
        <button type="submit" name="submit">Next</button>
    </form>
</div>
</body>
</html>