<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="css/registration.css">
    <link rel="stylesheet" href="css/index.css">
    <title>Authorisation</title>
</head>
<body>
    <main style="height: 40dvh; display: block">
        <form action="/signin/valid" method="POST">
            @csrf
            <h2>Вход</h2>
            <input type="email" placeholder="Email" name="email">
            <input type="password" placeholder="Password" name="password">
            <button class="backgrounded-button">Войти</button>
        </form>
        <form action="/" style="height: 20%">
            <button class="bordered-button">На главную</button>
        </form>
    </main>
</body>
</html>