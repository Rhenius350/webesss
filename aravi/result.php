<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: username.php");
    exit;
}
include 'db.php';

$questions = [
    ["question"=>"Which language is primarily used for backend development?","answer"=>"PHP"],
    ["question"=>"Which framework is commonly used with JavaScript for frontend?","answer"=>"React"],
    ["question"=>"What does SQL stand for?","answer"=>"Structured Query Language"],
    ["question"=>"Which of the following is a NoSQL database?","answer"=>"MongoDB"],
    ["question"=>"Which HTTP method is used to update a resource?","answer"=>"PUT"],
    ["question"=>"Which CSS property is used for flex layouts?","answer"=>"display: flex"],
    ["question"=>"Which of these is a server-side JavaScript environment?","answer"=>"Node.js"],
    ["question"=>"Which tool is used for version control?","answer"=>"Git"],
    ["question"=>"Which protocol is used for secure communication over the web?","answer"=>"HTTPS"],
    ["question"=>"Which of these is NOT part of the MERN stack?","answer"=>"Ruby on Rails"]
];

$user = $_SESSION['username'];
$score = $_SESSION['score'];
$answers = $_SESSION['answers'];

// Save user score to database
$stmt = $conn->prepare("INSERT INTO users_scores (username, score) VALUES (?, ?)");
$stmt->bind_param("si", $user, $score);
$stmt->execute();
$stmt->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Quiz Result</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Quiz Completed!</h1>
    <h2><?php echo $user; ?>, Your Score: <?php echo $score; ?> / <?php echo count($questions); ?></h2>

    <h3>Answer Review:</h3>
    <ol>
        <?php foreach($questions as $i => $q): 
            $user_answer = isset($answers[$i]) ? $answers[$i] : "Not Answered";
            $color = ($user_answer == $q['answer']) ? "green" : "red";
        ?>
            <li>
                <strong><?php echo $q['question']; ?></strong><br>
                Your answer: <span style="color:<?php echo $color; ?>"><?php echo $user_answer; ?></span><br>
                Correct answer: <?php echo $q['answer']; ?>
            </li><br>
        <?php endforeach; ?>
    </ol>

    <button onclick="document.getElementById('allResults').style.display='block'; this.style.display='none';">View All Users Scores</button>

    <div id="allResults" style="display:none;">
        <h3>All Users Scores:</h3>
        <table border="1" cellpadding="10">
            <tr><th>Username</th><th>Score</th><th>Time</th></tr>
            <?php
            $res = $conn->query("SELECT username, score, submitted_at FROM users_scores ORDER BY submitted_at DESC");
            while($row = $res->fetch_assoc()){
                echo "<tr><td>{$row['username']}</td><td>{$row['score']}</td><td>{$row['submitted_at']}</td></tr>";
            }
            ?>
        </table>
    </div>

    <a href="username.php"><button>Retry Quiz</button></a>
</div>

<?php
session_destroy();
$conn->close();
?>
</body>
</html>