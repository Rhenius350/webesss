<?php
session_start();

// Ensure username was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['username'])) {
    $_SESSION['username'] = $_POST['username'];
} elseif (!isset($_SESSION['username'])) {
    // If not submitted and no session exists, redirect
    header("Location: user.html");
    exit();
}

// Database Connection
$host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "quiz";

$conn = new mysqli($host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Database Connection failed: " . $conn->connect_error);
}

// Fetch all questions from the database
$sql = "SELECT * FROM questions ORDER BY RAND() LIMIT 10"; // Get 10 random questions
$result = $conn->query($sql);
$questions = [];

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $questions[] = $row;
    }
}
$conn->close();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Take Quiz - Web Technology</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .username-badge {
            background-color: #2563eb;
            color: #fff;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
                <h2>Web Technology Quiz</h2>
                <span class="username-badge">Playing as: <?php echo htmlspecialchars($_SESSION['username']); ?></span>
            </div>

            <?php if (count($questions) == 0): ?>
                <div style="text-align: center; padding: 40px;">
                    <p style="color: var(--danger);">No questions found in the database. Please ensure you have imported database.sql via phpMyAdmin.</p>
                </div>
            <?php else: ?>
                <!-- NOTE: Adjust the action URL to point to your Tomcat Servlet path -->
                <form action="http://localhost:8080/quizApp/evaluate" method="POST">
                    
                    <!-- We pass the username silently to the Java Servlet -->
                    <input type="hidden" name="username" value="<?php echo htmlspecialchars($_SESSION['username']); ?>">
                    
                    <?php foreach ($questions as $index => $q): ?>
                        <div class="question-block">
                            <h3><?php echo ($index + 1) . ". " . htmlspecialchars($q['question']); ?></h3>
                            
                            <div class="option-group">
                                <label>
                                    <input type="radio" name="q_<?php echo $q['id']; ?>" value="A" required>
                                    <?php echo htmlspecialchars($q['option_a']); ?>
                                </label>
                            </div>
                            <div class="option-group">
                                <label>
                                    <input type="radio" name="q_<?php echo $q['id']; ?>" value="B" required>
                                    <?php echo htmlspecialchars($q['option_b']); ?>
                                </label>
                            </div>
                            <div class="option-group">
                                <label>
                                    <input type="radio" name="q_<?php echo $q['id']; ?>" value="C" required>
                                    <?php echo htmlspecialchars($q['option_c']); ?>
                                </label>
                            </div>
                            <div class="option-group">
                                <label>
                                    <input type="radio" name="q_<?php echo $q['id']; ?>" value="D" required>
                                    <?php echo htmlspecialchars($q['option_d']); ?>
                                </label>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <button type="submit" class="btn" style="width: 100%; font-size: 1.1rem; padding: 15px;">Submit and Get Score</button>
                    
                </form>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
