<header>
    <div id="div_column">
          <div id="div_row2">
            <a href="/">Форумник</a>
          </div>
          <!-- <div class="d1">
            <form class="search">
            <input type="text" placeholder="Искать здесь..."> поиск
            <button type="submit"></button>
            </form>
          </div>  -->
        
    </div>
    <div>
    @guest
    <ul class="nav">
        <li><a href="/signin">Авторизация</a></li>
        <li><a href="/signup">Регистрация</a></li>
    </ul>
    @else 
    @if (Auth::user()['role'])
      <ul class="nav">
        <li><a href="/editprofile">Профиль</a></li>
        <li><a href="/subject_user">Темы</a></li>
        <li><a href="/create_subject">Создать тему</a></li>
        <li><a href="/create_post">Создать пост</a></li>
        <li><a href="/signout">Выход</a></li>
      </ul> 
    @else
      <ul class="nav">
        <li><a href="/signout">Выход</a></li>
      </ul> 
    @endif
       
    @endguest  
    </div>
</header>
