<?php
session_start();
if(isset($_POST['submit'])){
    $username = trim($_POST['username']);
    if(!empty($username)){
        $_SESSION['username'] = $username;
        $_SESSION['score'] = 0;
        $_SESSION['current'] = 0;
        $_SESSION['answers'] = []; // store selected answers
        header("Location: quiz.php");
        exit;
    } else {
        $error = "Please enter your name";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Quiz - Enter Username</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Welcome to Full Stack Quiz</h1>
    <form method="post" action="">
        <input type="text" name="username" placeholder="Enter your name">
        <button type="submit" name="submit">Start Quiz</button>
        <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
    </form>
</div>
</body>
</html>