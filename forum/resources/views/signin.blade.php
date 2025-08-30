<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Авторизация</title>
    <link rel="stylesheet" href="{{ URL::asset('style.css')}}">   
</head>
<body>
  <x-header />
  <section class="reg">
    <form action="/signin/valid" method="post">
      @csrf
        <div>
            <h1>Вход в личный кабинет</h1>
            <label>Логин:</label><br>
            <input type="email" id="login" name="email" required><br><br>
            <label>Пароль:</label><br>
            <input type="password" id="password" name="password" required><br><br>
        </div>
        <div class="div_center">
            <input type="submit" id="btn2" style="width:50%;" value="Войти">
        </div>
    </form>
</section>
    <x-footer />
</body>
</html>