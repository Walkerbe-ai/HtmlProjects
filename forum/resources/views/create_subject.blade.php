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
    <form action="/subject/valid" method="post">
      @csrf
        <div>
            <h1>Создание темы</h1>
            <label>Название:</label><br>
            <input type="text" id="login" name="title" required><br><br>
        </div>
        <div class="div_center">
            <input type="submit" id="btn2" style="width:50%;" value="Создать">
        </div>
    </form>
</section>
    <x-footer />
</body>
</html>