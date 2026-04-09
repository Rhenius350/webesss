<?php
session_start();

// DATABASE CONNECTION
$host = "localhost";
$user = "root";
$password = "";
$database = "theatre_db";

$conn = mysqli_connect($host, $user, $password, $database);

if(!$conn){
    die("Database Connection Failed: " . mysqli_connect_error());
}

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$price = [
    "Premium" => 250,
    "Gold" => 200,
    "Silver" => 150
];

if(isset($_POST['book'])){
    $type = $_POST['seatType'];
    $count = $_POST['seats'];
    $total = $price[$type] * $count;
    $username = $_SESSION['user'];

    // SESSION STORE
    $_SESSION['booking'] = [
        "type" => $type,
        "count" => $count,
        "total" => $total
    ];

    // COOKIE STORE
    setcookie("seatType", $type, time()+3600);
    setcookie("seats", $count, time()+3600);
    setcookie("total", $total, time()+3600);

    // DATABASE INSERT
    $sql = "INSERT INTO bookings(username, seat_type, seat_count, total_amount)
            VALUES('$username','$type','$count','$total')";

    mysqli_query($conn, $sql);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Seat Booking</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h2>Welcome <?php echo $_SESSION['user']; ?></h2>

<h3>Book Your Seats</h3>

<form method="POST">
<select name="seatType">
<option value="Premium">Premium (₹250)</option>
<option value="Gold">Gold (₹200)</option>
<option value="Silver">Silver (₹150)</option>
</select><br>

<input type="number" name="seats" placeholder="Number of Seats" required><br>

<button type="submit" name="book">Book Now</button>
</form>

<div class="details">

<?php
if(isset($_SESSION['booking'])){
    echo "<b>Session Booking</b><br>";
    echo "Seat Type: ".$_SESSION['booking']['type']."<br>";
    echo "Seats: ".$_SESSION['booking']['count']."<br>";
    echo "Total: ₹".$_SESSION['booking']['total']."<br>";
}

if(isset($_COOKIE['seatType'])){
    echo "<br><b>Cookie Data</b><br>";
    echo "Seat Type: ".$_COOKIE['seatType']."<br>";
    echo "Seats: ".$_COOKIE['seats']."<br>";
    echo "Total: ₹".$_COOKIE['total']."<br>";
}
?>

</div>

<br>
<a href="logout.php">Logout</a>

</div>

</body>
</html>