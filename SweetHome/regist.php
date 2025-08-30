<!-- 
<form method="GET">
    a: <input type="text" name="a">
    b: <input type="text" name="b">
    <input type="submit">
</form> -->
<?php

require "connect.php";
// session_start();



$user_fullname = $_POST['full_name'];
$user_login = $_POST['email'];
$user_password = $_POST['password'];
$user_file= !empty($_FILES['photo']["tmp_name"]) ? $_FILES['photo']["tmp_name"] :false;

$file_name = $user_file?$_FILES['photo']["name"]:'default.png';

if(!empty($user_fullname) && !empty($user_login) && !empty($user_password))
{   
    echo "123";
    $name_arr = explode(' ', $user_fullname);
    $query = mysqli_query(
    $con, 
    "INSERT INTO Users (`IdUser`, `Surname`, `Name`, `Patronymic`, `Login`, `Password`, `Photo`) 
    VALUES (null,'$name_arr[0]','$name_arr[1]','$name_arr[2]','$user_login','$user_password', '$file_name')");
}
// else{
//     $_SESSION['errors'] = 'Одно из полей пустое!';
//     echo "<script>location.href = '/authorizatipn.php'</script>";
// }
if($query){
    echo "User created!";
    if($user_file) move_uploaded_file($user_file,"image/".$file_name);
}
else{echo mysqli_error($con);}

?>

