<?php
session_start();
session_destroy();

setcookie("seatType", "", time()-3600);
setcookie("seats", "", time()-3600);
setcookie("total", "", time()-3600);

header("Location: login.php");
exit();
?>
