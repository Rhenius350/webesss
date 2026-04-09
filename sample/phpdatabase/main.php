<?php
include "config.php";
?>
<html>
    <head><title>DATABASE</title></head>
<body>
    <table border="2px">
        <tr>
            <th>ID</th>
            <th>NAME</th>
            <th>AGE</th>
            <th>ACTION</th>
        </tr>
    <?php
    $res=$con->query("select * from stu;");
    $id=0;
    while($row=$res->fetch_assoc()){
        echo "<tr>";
        echo "<td>".++$id."</td>";
        echo "<td>".$row['name']."</td>";
        echo "<td>".$row['age']. "</td>";
        echo "<td><a href='delete.php?name={$row['name']}'><button>DELETE</button></a></td>";
        echo "</tr>";
    }
?>
</table>
</body>
</html>