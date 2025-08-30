<div>
    <header>
        <a href="/" class="main-header-link"><h1 class="main-header">Ответы Gmail.com</h1></a>

        <nav class="main-nav">
            <a href="/"><h3>Главная</h3></a>
            <a href="/themes"><h3>Темы</h3></a>
            <a href="/info"><h3>Информация</h3></a>
        </nav>
        @guest
        <a href="/registration" class="button-link"><button class="bordered-button">Зарегестрироваться</button></a>
        <a href="/auth" class="button-link" style="margin-right: 3dvh;"><button class="backgrounded-button">Войти</button></a>
        @else
        <p style="margin: auto 0; font-size: 16pt">{{$nickname}}</p>
        <a href="/signout" class="button-link" style="margin-right: 3dvh;"><button class="bordered-button">Выйти</button></a>
        @endguest
    </header>
</div>