<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация</title>
    <link rel="stylesheet" href="{{ URL::asset('style.css')}}">   
</head>
<body>
  <x-header />
  <section class="reg">
    <form action="/signup/valid" method="post" >
      @csrf
      <div>
        <h1>Регистрация</h1>
        <label>Электронная почта:</label><br>
        <input type="email" name="email" required><br><br>
        <label>Имя:</label><br>
        <input type="text" name="name" required><br><br>
        <label>Придумайте пароль:</label><br>
        <input type="password" name="password" required><br><br>
      </div>
        <div class="div_center">
          <input type="submit" id="btn2" value="Зарегистрироваться" >
        </div>
    </form>
  </section>  
    <x-footer />
    
</body>
</html>