<?php

include("db.php");

$result = mysqli_query($conn,"SELECT * FROM admin");

while($row = mysqli_fetch_assoc($result)){

    echo $row['username']."<br>";

}
?>