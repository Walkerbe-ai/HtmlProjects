<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Авторизация</title>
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
    
    
    <section class="reg">
        <form action="auth.php" method="post">
            <div>
                <h1>Вход в личный кабинет</h1>
                <label>Логин:</label><br>
                <input type="email" id="login" name="email" 
                  <?php if(isset($_SESSION['old'])){
                     echo "value='".$_SESSION['old']['login']."'";
                    }
                  ?>
                ><br><br>
                <label>Пароль:</label><br>
                <input type="password" id="password" name="password"><br><br>
                <?php if(isset($_SESSION['errors'])){
                echo "<p style='color:red'>".$_SESSION['errors']."</p>";}?>
                <input type="checkbox" id="remember_me" name="remember_me">
                <label for="remember_me">Запомнить меня</label><br><br>
                
            </div>
            <div>
                <input type="submit" id="btn1" style="margin: 0;" value="Войти">
            </div>
            <div class="social-links1">
                <p>Другие способы входа:</p>
                <ul class="social">
                  <li><a href="#"><img src="image/premium-icon-facebook-4494475.png" class="fa fa-facebook"></i></a></li>
                  <li><a href="#"><img src="image/premium-icon-telegram-4401433.png" class="fa fa-twitter"></i></a></li>
                  <li><a href="#"><img src="image/free-icon-instagram-2111463.png" class="fa fa-instagram"></i></a></li>
                  <li><a href="#"><img src="image/premium-icon-vkontakte-4494517.png" class="fa fa-vk"></i></a></li>
                </ul>
            </div>
        </form>
    </section>
    
    
    <br>
    
    <section>
        
    </section>
    
    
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