
<?php

require "connect.php";
session_start();

$sql = mysqli_query($con, 'SELECT * FROM `Courses`');
$row = mysqli_fetch_assoc($sql);
$row2 = mysqli_fetch_assoc($sql);
$row3 = mysqli_fetch_assoc($sql);



?>

