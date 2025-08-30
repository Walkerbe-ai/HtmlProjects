<?php 
require "connect.php";
$user_surname = $_POST['surname'];
$user_name = $_POST['name'];
$user_patronymic = $_POST['patronymic'];
$user_email= $_POST['email'];
$user_course= $_POST['id_course'];
switch ($user_course) {
    case "Python":
        $user_course = "1";
        break;
    case "C#":
        $user_course = "2";
        break;
    default:
        $user_course = "3";
}

if(!empty($user_surname) && !empty($user_name) && !empty($user_patronymic) && !empty($user_email))
{   
    $query = mysqli_query(
    $con, 
    "INSERT INTO `Application`(`IdUser`, `Surname`, `Name`, `Patronymic`, `Email`, `IdCourse`)
    VALUES (null,'$user_surname','$user_name','$user_patronymic','$user_email','$user_course')");
    echo "<script>location.href = '/index.php'</script>";
}
else{
    $_SESSION['errors'] = 'Одно из полей пустое!';
    echo "<script>location.href = '/applications.php'</script>";
}

?>