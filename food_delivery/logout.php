<?php
session_start();
session_destroy();

setcookie("food","",time()-3600);
setcookie("qty","",time()-3600);
setcookie("total","",time()-3600);

header("Location: login.php");
exit();
?>