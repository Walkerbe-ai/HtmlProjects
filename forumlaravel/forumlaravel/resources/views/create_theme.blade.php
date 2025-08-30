<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="css/registration.css">
    <link rel="stylesheet" href="css/index.css">
    <title>Create Theme</title>
</head>
<body>
    <main style="display: block">
        <form method="POST" action="/theme/create">
            @csrf
            <h2>Добавление темы</h2>
            <input type="text" placeholder="Название" name="title">
            <select name="category" style="border-radius: 10px; padding:0.5dvh 1dvh; margin: 1dvh 6dvh;">
                @foreach ($categories as $item)
                    <option value="{{$item->id}}">{{$item->title}}</option>
                @endforeach
            </select>
            <textarea type="text" placeholder="Описание" name="details" rows="3" cols="30" 
            style="border-radius: 10px; padding:0.5dvh 1dvh; margin: 1dvh 6dvh;"></textarea>
            <button class="backgrounded-button">Добавить тему</button>
        </form>
        <form action="/" style="height: 20%">
            <button class="bordered-button">На главную</button>
        </form>
    </main>
</body>
</html>