<?php
require "connect.php";
session_start();
$sql1 = mysqli_query($con, 'SELECT * FROM `Courses`');
$items = []; 
if ($sql1->num_rows > 0) 
{
    $items = $sql1->fetch_all(MYSQLI_ASSOC);  
}

        
?>