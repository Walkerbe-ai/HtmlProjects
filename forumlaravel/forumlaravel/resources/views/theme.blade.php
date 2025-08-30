<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ URL::asset('css/index.css')}}">
    <link rel="stylesheet" href="{{ URL::asset('css/themes.css')}}">
    <title>Theme</title>
</head>
<body>
    @guest
    <x-header :nickname="$guest"/>
    @else
    <x-header :nickname="$user->nickname"/>
    @endguest
    <main style="display: block; box-sizing: border-box; min-height: 100%;">
        <div class="top-div">
            <h2>{{$theme['title']}}</h2>
            <p style="margin: auto 0">Категория: {{$category['title']}}</p>
        </div>
        <h3 style="margin: 5dvh 0">{{$theme['details']}}</h3>
        <div class="top-div">
            <p>Автор: {{$users->find($theme['user_id'])['nickname']}}</p>
            <p style="margin: auto 0">Создана: {{$theme['created_at']}}</p>
        </div>
        <hr>
        @guest
        <h2 style="text-align:left">Комментариев: {{count($comments)}}</h2>
        @else
        <h2 style="text-align:left">Комментариев: {{count($comments)}}</h2>
        <form style="margin: 5dvh 0" action="/theme/{{$theme->id}}/comment">
            <input name="text" placeholder="Комментарий (до 90 символов)" style="width: 70dvh; margin: 0">
            <button class="backgrounded-button">Отправить</button>
        </form>
        <hr>
        @endguest
        
        @foreach ($comments as $item)
        <div class="comment-block">
            <div>
                <h3>{{$users->find($item->user_id)['nickname']}}</h3>
                <p>{{$item['text']}}</p>
            </div>
            <p class="created-time">{{$item['created_at']}}</p>
        </div>
        @endforeach
    </main>
    <x-footer/>
</body>
</html>