
<?php

require "connect.php";
session_start();

$sql = mysqli_query($con, 'SELECT * FROM `Courses`');
$row = mysqli_fetch_assoc($sql);
$row2 = mysqli_fetch_assoc($sql);
$row3 = mysqli_fetch_assoc($sql);

$sql1 = mysqli_query($con, 'SELECT * FROM `Courses`');

$list_courses = []; 
if ($sql1->num_rows > 0) 
{
    $list_courses = $sql1->fetch_all(MYSQLI_ASSOC); 
        // fetch all data from db into array 
         
}   
foreach($list_courses as $item){
echo "<option value='$item[Name]'>$item[Name]</option>";}    
    

?>

