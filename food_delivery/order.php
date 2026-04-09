<?php
session_start();

// DATABASE CONNECTION
$conn = mysqli_connect("localhost","root","","food_db");

if(!$conn){
    die("Database Connection Failed");
}

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$price = [
    "Pizza" => 200,
    "Burger" => 120,
    "Pasta" => 180
];

if(isset($_POST['order'])){
    $food = $_POST['food'];
    $qty = $_POST['qty'];
    $total = $price[$food] * $qty;
    $username = $_SESSION['user'];

    $_SESSION['order'] = [
        "food" => $food,
        "qty" => $qty,
        "total" => $total
    ];

    setcookie("food", $food, time()+3600);
    setcookie("qty", $qty, time()+3600);
    setcookie("total", $total, time()+3600);

    // INSERT INTO DATABASE
    $sql = "INSERT INTO orders(username,food_name,quantity,total_price)
            VALUES('$username','$food','$qty','$total')";
    mysqli_query($conn,$sql);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Food Order</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h2>Welcome <?php echo $_SESSION['user']; ?></h2>

<h3>Order Food</h3>

<form method="POST">
<select name="food">
<option value="Pizza">Pizza (₹200)</option>
<option value="Burger">Burger (₹120)</option>
<option value="Pasta">Pasta (₹180)</option>
</select>

<input type="number" name="qty" placeholder="Quantity" required>

<button name="order">Order Now</button>
</form>

<div class="details">

<?php
if(isset($_SESSION['order'])){
    echo "<b>Order Details (Session)</b><br>";
    echo "Food: ".$_SESSION['order']['food']."<br>";
    echo "Quantity: ".$_SESSION['order']['qty']."<br>";
    echo "Total: ₹".$_SESSION['order']['total']."<br>";
}

if(isset($_COOKIE['food'])){
    echo "<br><b>Cookie Data</b><br>";
    echo "Food: ".$_COOKIE['food']."<br>";
    echo "Quantity: ".$_COOKIE['qty']."<br>";
    echo "Total: ₹".$_COOKIE['total']."<br>";
}
?>

</div>

<br>
<a href="logout.php">Logout</a>

</div>

</body>
</html>