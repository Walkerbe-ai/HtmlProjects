<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="css/index.css">
    <link rel="stylesheet" href="css/info.css">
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
        <div class="main-info-block">
            <h2>Информация о форуме</h2>
            <p>Этот форум предназначен для обсуждений на самые разные темы. 
            Здесь вы можете задать любой интересующий вас вопрос, не факт, что вам ответят, но можете попытаться. 
            Этот форум объединяет пользователей таких форумов, как: woman.ru, Ответы Mail.ru и т.д.</p>
            <h2>Анекдот #1</h2>
            <p>Еврея, который любил БДСМ и зоофилию, задушила жаба.</p>
            <h2>Анекдот #2</h2>
            <p>С небоскреба падают негр и цыган, кто упадет первым?<br/>-Уровень преступности</p>
            <h2>Анекдот #3</h2>
            <p>Участковый приходит в квартиру и говорит хозяину: <br/>
                - Соседи на вас жалуются, утверждают, что из вашей квартиры вечно какими-то тряпками жжеными воняет и смех странный доносится. 
                Что вы тут, черт возьми, делаете? <br/>
                Ответ: <br/>
                - Тряпки жжем. Смеемся.</p>
        </div>
    </main>
    <x-footer/>
</body>
</html>