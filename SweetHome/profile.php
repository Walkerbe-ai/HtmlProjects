<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет</title>
    <script src="script.js" async defer></script>
    <link rel="stylesheet" href="style.css">
</head>
<body>

  <header>
    <div class="privet">
      <p>Онлайн пользователей: 450</p>
      <p>Новых заказов: 5</p>
    </div>
      <div id="div_column">
        <div id="div_row2">
          <a href="index.html">SweetHome</a>
        </div>
        <div class="d1">
          <form class="search">
          <input type="text" placeholder="Искать здесь...">
          <button type="submit"></button>
          </form>
        </div>
          

          <div id="div_row">
              <input type="button" value="Войти" onclick="location.href='authorization.php'">
              <input type="button" value="Зарегистрироваться" onclick="location.href='registration.html'">
          </div>
      </div>
  </header>
  <section>
    <ul class="nav">
        <li><a  href="аренда.html">Аренда</a></li>
        <li><a href="продажа.html">Продажа</a></li>
        <li><a href="новостройки.html">Новостройки</a></li>
        <li><a href="ипотека.html">Ипотека</a></li>
      </ul>
</section>

  <form action="prof.php" method="get" >
    <div class="reg">
      <div class="xz" >
        <h1>Профиль пользователя</h1>
        <img src="image/Шамиль.jpg" alt="[ФИО]"><br><br>
        <label>ФИО:</label>
        <span name="fullname" ><?php echo $fullname; ?></span><br><br>
        <label>Дата регистрации:</label>
        <span>26.05.2023</span><br><br>
        <label>Номер телефона:</label>
        <span>+7 961 040 6788</span><br><br>
        <label>Email:</label>
        <span name="email">nudanavernoevot@gmail.com</span><br><br>
        <div class="div_row">
          <button id="btn3">Изменить</button>
          <button style="margin-left: 5px;" id="btn3">Выйти</button>
        </div>
       
      </div>
    </div>
  </form>
    
    <br>
    
    
    
    <div class="reg">
    <div>
      <h1>Мои объявления</h1>
      <br>
      <table>
        <thead>
          <tr>
            <th>Тип объявления</th>
            <th>Тип недвижимости</th>
            <th>Дата подачи</th>
            <th>Количество просмотров</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>Продать</td>
            <td>[Тип недвижимости]</td>
            <td>[Дата подачи]</td>
            <td>[Количество просмотров]</td>
            <td><button id="btn">Изменить</button></td>
          </tr>
          <tr>
            <td>Сдать</td>
            <td>[Тип недвижимости]</td>
            <td>[Дата подачи]</td>
            <td>[Количество просмотров]</td>
            <td><button id="btn">Изменить</button></td>
          </tr>
        </tbody>
      </table>
    </div>
      
      
    </div>
    <div class="reg">
    <div>
      <h2>Избранное</h2>
      <br>
      <div class="favorites">
        <div>
          <img src="[путь_к_изображению_недвижимости]" alt="[Описание недвижимости]">
          <h3>[Описание недвижимости]</h3>
          <span>Тип объявления: [Тип объявления]</span>
          <button id="btn4">Перейти к объявлению</button>
        </div>
      </div>
    </div>
      
    </div>
    
    
    <footer class="footer" style="margin-top: 20%;">
      <div class="waves">
        <div class="wave" id="wave1"></div>
        <div class="wave" id="wave2"></div>
        <div class="wave" id="wave3"></div>
        <div class="wave" id="wave4"></div>
      </div>
      <ul class="social-icon">
        <li class="social-icon__item"><a class="social-icon__link" href="#">
            <ion-icon name="logo-facebook"></ion-icon>
          </a></li>
        <li class="social-icon__item"><a class="social-icon__link" href="#">
            <ion-icon name="logo-twitter"></ion-icon>
          </a></li>
        <li class="social-icon__item"><a class="social-icon__link" href="#">
            <ion-icon name="logo-linkedin"></ion-icon>
          </a></li>
        <li class="social-icon__item"><a class="social-icon__link" href="#">
            <ion-icon name="logo-instagram"></ion-icon>
          </a></li>
      </ul>
      <ul class="menu">
        <li class="menu__item"><a class="menu__link" href="#">О нас</a></li>
        <li class="menu__item"><a class="menu__link" href="#">Контакты</a></li>
        <li class="menu__item"><a class="menu__link" href="#">Партнерская программа</a></li>
        <li class="menu__item"><a class="menu__link" href="#">Вопрос-ответ</a></li>  
      </ul>
      <p>&copy;2023 SweetHome | Email: info@company.com | Phone: +8 999 162 1557</p>
      <div class="social-links">
        <ul class="social">
          <li><a href="#"><img src="image/premium-icon-facebook-4494475.png" class="fa fa-facebook"></i></a></li>
          <li><a href="#"><img src="image/premium-icon-telegram-4401433.png" class="fa fa-twitter"></i></a></li>
          <li><a href="#"><img src="image/free-icon-instagram-2111463.png" class="fa fa-instagram"></i></a></li>
          <li><a href="#"><img src="image/premium-icon-vkontakte-4494517.png" class="fa fa-vk"></i></a></li>
        </ul>
      </div>
      <div class="app-download">
        <a href="#"><img src="image/app-store.png"></a>
        <a href="#"><img src="image/google-play.png"></a>
      </div>
    </footer>
</body>
</html>