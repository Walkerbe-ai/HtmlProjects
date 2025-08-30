<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ URL::asset('css/index.css')}}">
    <link rel="stylesheet" href="{{ URL::asset('css/themes.css')}}">
    <title>Themes</title>
</head>
<body>
    @guest
    <x-header :nickname="$guest"/>
    @else
    <x-header :nickname="$user->nickname"/>
    @endguest
    <h2>Все темы</h2>
    <form method="GET" action="/themes/sort">
        <label>Элемент сортировки:</label>
        <select name="sort_element">
            <option value="title">Тема</option>
            <option value="created_at">Дата создания</option>
        </select>
        <label>Сортировка:</label>
        <select name="sort_method">
            <option value="desc">По убыванию</option>
            <option value="asc">По возрастанию</option>
        </select>
        <label>Фильтр по категории:</label>
        <select name="category">
            <option value="0">Любая</option>
            @foreach ($categories as $item)
                    <option value="{{$item->id}}">{{$item->title}}</option>
                @endforeach
        </select>
        <button class="backgrounded-button">Применить</button>
    </form>
    @guest
    @else
    <a href="/createtheme" style="margin: 0 45%"><button class="backgrounded-button">Добавить тему</button></a>
    @endguest
    @foreach ($themes as $item)
    <div class="theme-block">
        <div>
            <a href="/theme/{{$item['id']}}"><h3>{{$item['title']}}</h3></a>
            <p>Категории: {{$categories->find($item['category_id'])['title']}}</p>
            <p>Автор: {{$users->find($item['user_id'])['nickname']}}</p>
            <p>Создана: {{$item['created_at']}}</p>
        </div>
        <p>Комментариев: {{count($comments->where('theme_id', $item['id']))}}</p>
    </div>
    @endforeach
    <x-footer/>
</body>
</html>