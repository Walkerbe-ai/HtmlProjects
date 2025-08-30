<?php

require "connect.php";
session_start();
$_SESSION['check'] = false;

$user_email = $_POST['email'];
$user_password = $_POST['password'];

if($user_email && $user_password){
$user_check = mysqli_query(
$con, 
"SELECT * FROM Users where login = '$user_email' and password = '$user_password'");

$user = mysqli_fetch_assoc($user_check);

// var_dump($user);

if(!empty($user)){
    $_SESSION['user'] = $user;
    $_SESSION['check'] = true;
    
    echo "<script>location.href='profile.php'</script>";
}
else{
    $_SESSION['errors'] = 'Неверный логин или пароль!';
    $_SESSION['old'] = ['login' => $user_email];
echo "<script>location.href = '/authorization.php'</script>";
}


}