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
    <form action="/post/valid" method="post">
      @csrf
        <div>
            <h1>Создание поста</h1>
            <label>Название:</label><br>
            <input type="text" id="login" name="title" required><br><br>
            <label>Текст поста:</label><br>
            <textarea type="text" id="login" name="text" required></textarea><br><br>
            <label>Тема:</label><br>
            <select name="post_id" id="operation" style="width: 100px">
                @foreach($posts as $item)
                <option value="{{$item['id']}}" >{{$item['title']}}</option>
                @endforeach
            </select><br><br>
        </div>
        <div class="div_center">
            <input type="submit" id="btn2" style="width:50%;" value="Создать">
        </div>
    </form>
</section>
    <x-footer />
</body>
</html>