<?php
// Simple hardcoded login validation
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['admin_user'];
    $pass = $_POST['admin_pass'];
    if ($user == 'admin' && $pass == 'admin') {
        $_SESSION['admin_logged_in'] = true;
    } else {
        echo "<script>alert('Invalid Credentials! Use admin / admin'); window.location.href='admin.html';</script>";
        exit();
    }
}

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin.html");
    exit();
}

// Connect to Database to fetch results
$host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "quiz";

$conn = new mysqli($host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    // Basic failover message
    $error_msg = "Database connection failed: " . $conn->connect_error;
} else {
    $sql = "SELECT * FROM results ORDER BY date_taken DESC";
    $result = $conn->query($sql);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h2>Admin Dashboard - User Results</h2>
                <a href="index.html" class="btn btn-secondary" onclick="<?php session_destroy(); ?>">Logout</a>
            </div>
            
            <?php if (isset($error_msg)): ?>
                <p style="color: var(--danger);"><?php echo $error_msg; ?></p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Attempt ID</th>
                            <th>Username</th>
                            <th>Score</th>
                            <th>Total Questions</th>
                            <th>Date Taken</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && $result->num_rows > 0): ?>
                            <?php while($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['id']); ?></td>
                                    <td><strong><?php echo htmlspecialchars($row['username']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($row['score']); ?></td>
                                    <td><?php echo htmlspecialchars($row['total']); ?></td>
                                    <td><?php echo htmlspecialchars($row['date_taken']); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="text-align: center; color: var(--text-muted);">No results found in the database. When users take the quiz, their scores will appear here.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            <?php endif; ?>
            
            <?php if(isset($conn)) $conn->close(); ?>
        </div>
    </div>
</body>
</html>
