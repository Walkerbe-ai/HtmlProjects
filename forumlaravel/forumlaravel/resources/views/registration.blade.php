<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="css/registration.css">
    <link rel="stylesheet" href="css/index.css">
    <title>Registration</title>
</head>
<body>
    <main style="display: block">
        <form method="POST" action="/signup/valid">
            @csrf
            <h2>Регистрация</h2>
            <input type="email" placeholder="Email" name="email">
            <input type="text" placeholder="Nickname" name="nickname">
            <input type="password" placeholder="Password" name="password">
            <input type="password" placeholder="Repeat password" name="repeat_password">
            <button class="backgrounded-button">Зарегестрироваться</button>
        </form>
        <form action="/" style="height: 20%">
            <button class="bordered-button">На главную</button>
        </form>
    </main>
</body>
</html>