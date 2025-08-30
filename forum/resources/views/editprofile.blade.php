<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Редактирование профиля</title>
    <link rel="stylesheet" href="{{ URL::asset('style.css')}}">   
</head>
<body>
    <x-header />
    <section class="reg">
        <form action="/editprofile/valid" method="post" >
          @csrf
          <div>
            <h1>Редактирование профиля</h1>
            <label>Электронная почта:</label><br>
            <input type="email" name="email" value="{{Auth::user()['email']}}" required><br><br>
            <label>Имя:</label><br>
            <input type="text" name="name" value="{{Auth::user()['name']}}" required><br><br>
            <label>Придумайте пароль:</label><br>
            <input type="password" name="password" required><br><br>
            <label>Повторите пароль:</label><br>
            <input type="password" name="re_password" required><br><br>
            <p name="error_pass" style="color:red;margin:0;"></p>
          </div>
            <div class="div_center">
              <input type="submit" id="btn2" value="Сохранить" >
            </div>
        </form>
      </section>  
    <x-footer />
</body>
</html>