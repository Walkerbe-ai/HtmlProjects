<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="css/index.css">
    <title>Landing</title>
</head>
<body>
    @guest
    <x-header :nickname="$guest"/>
    @else
    <x-header :nickname="$user->nickname"/>
    @endguest
    {{-- <header>
        <a href="#" class="main-header-link"><h1 class="main-header">Ответы Gmail.com</h1></a>

        <nav class="main-nav">
            <a href="/"><h3>Главная</h3></a>
            <a href="#"><h3>Темы</h3></a>
            <a href="/info"><h3>Информация</h3></a>
        </nav>
            <a href="/registration" class="button-link"><button class="bordered-button">Зарегестрироваться</button></a>
            <a href="/auth" class="button-link" style="margin-right: 3dvh;"><button class="backgrounded-button">Войти</button></a>
    </header> --}}

    <main>
        <div class="users-active">
            <h3>Активные пользователи</h3>

            @foreach (array_keys($themes_counts->slice(0,3)->toArray()) as $item)
            <div class="active-user-block">
                <p>{{$users->find($item)['nickname']}}</p>
                <p>{{$themes_counts[$item]}} тем(-ы)</p>
            </div>
            @endforeach

        </div>
        <div class="main-theme-block">
            <h2 class="sub-header">Последние темы</h2>
            @foreach ($themes->slice(0,5)->sortByDesc('created_at') as $item)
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
            
            <a href="/themes">Больше тем...</a>
        </div>
        

        <div class="users-active">
            <h3>Популярные категории</h3>

            @foreach (array_keys($categories_counts->slice(0,3)->toArray()) as $item)
            <div class="active-user-block">
                <p>{{$categories->find($item)['title']}}</p>
                <p>{{$categories_counts[$item]}} тем(-ы)</p>
            </div>
            @endforeach
        </div>
    </main>
    <x-footer/>
</body>
</html>