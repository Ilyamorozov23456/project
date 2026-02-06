<?php
session_start(); //старт сессии 
if ($_SESSION['user']) { //если мы получили данные из переменной user(условие)
  header('Location: profile.php'); //ридирект на страницу профиля пользователя
}
?>

<!doctype html>
<html lang="ru">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="shortcut icon" href="img/icon/Logo.svg" type="image/x-icon">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-+0n0xVW2eSR5OomGNYDnhzAbDsOXxcvSN1TPprVMTNDbiYZCxYbOOl7+AMvyTG2x" crossorigin="anonymous">
  <link rel="stylesheet" href="css/style.css">
  <title>Регистрация</title>
</head>

<body>
  <header class="bg1">
    <div class="container">
      <div class="row align-items-center">
        <nav class="navbar navbar-expand-lg navbar-bg1 bg-bg1 ">
          <div class="container-fluid">
            <a class="navbar-brand justify-content-center" href="index.php"><img src="img/icon/Logo.svg" class="img-fluid" alt=""></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
              <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
              <div class="navbar-nav">
                <a class="nav-link color2" aria-current="page" href="brand.php">Бренды</a>
                <a class="nav-link color2" href="payment.php">Оплата</a>
                <a class="nav-link color2" href="catalog.php">Каталог</a>
                <a class="nav-link color2" href="contact.php">Контакты</a>
                <a class="nav-link color2" href="login.php" tabindex="-1" aria-disabled="true">Войти</a>
              </div>
            </div>
          </div>
        </nav>
      </div>
    </div>
  </header>
  <section class="contact">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <h1 class="text-center">Регистрация</h1>
        </div>
        <div class="col-12 d-flex justify-content-center">
          <form class="justify-content-center" action="vendor/singup.php" method="post">
            <div class=" mb-3 mt-5">
              <label class="mb-2">ФИО</label>
              <input type="text" style=" border: none;border-radius: 0; border-bottom: 1px solid black;" class="form-control" name="full_name" placeholder="Введите свое полное имя">
            </div>
            <div class=" mb-3">
              <label class="mb-2">Логин</label>
              <input type="text" style=" border: none;border-radius: 0; border-bottom: 1px solid black;" class="form-control" name="login" placeholder="Введите свой логин">
            </div>
            <div class=" mb-3">
              <label class="mb-2">Почта</label>
              <input type="email" style=" border: none;border-radius: 0; border-bottom: 1px solid black;" class="form-control" name="email" placeholder="Введите адрес своей почты">
            </div>
            <div class=" mb-3">
              <label class="mb-2">Файл</label>
              <input type="file" style="border-radius: 0; border: 1px solid black;" class="form-control" name="avatar">
            </div>
            <div class="mb-3">
              <label class="mb-2">Пароль</label>
              <input type="password" style=" border: none;border-radius: 0; border-bottom: 1px solid black;" class="form-control" name="password" placeholder="Введите пароль">
            </div>
            <div class="mb-3">
              <label class="mb-2">Подтверждение пароля</label>
              <input type="password" style=" border: none;border-radius: 0; border-bottom: 1px solid black;" class="form-control" name="password_confirm" placeholder="Подтвердите пароль">
            </div>
            <div class="mb-3">
              <button type="submit" class="col-12 btn btn-ctg btn-outline-dark bg2 color1 d-flex justify-content-center align-items-center text-uppercase" style="height: 40px; margin: 0 auto;">Зарегистрироваться</button>
            </div>
            <div class="mb-3">
              <p class="p_login">
                У вас есть аккаунт? - <a href="login.php" class="login_link text-decoration-none color1">авторизуйтесь</a>!
              </p>
            </div>
            <?php
            if ($_SESSION['message']) { //в условие мы передаем ошибку из страниц где происходит обработка, на данной страницу обработчик signup.php т.е ошибку мы получаем оттуда
              echo '<p class="msg"> ' . $_SESSION['message'] . ' </p>'; //вывод ошибки
            }
            unset($_SESSION['message']); //удаление ошибки для дальнейшего заполнения формы, грубо говоря просто перезграузка
            ?>
          </form>
        </div>
      </div>
    </div>
  </section>
  <footer class="bg1">
    <div class="container">
      <div class="row align-items-center">
        <nav class="navbar navbar-expand-lg navbar-bg1 bg-bg1">
          <div class="container-fluid">
            <a class="navbar-brand justify-content-center" href="index.php"><img src="img/icon/Logo.svg" class="img-fluid" alt=""></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
              <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
              <div class="navbar-nav">
                <a class="nav-link color2" aria-current="page" href="brand.php">Бренды</a>
                <a class="nav-link color2" href="payment.php">Оплата</a>
                <a class="nav-link color2" href="catalog.php">Каталог</a>
                <a class="nav-link color2" href="contact.php">Контакты</a>
                <a class="nav-link color2" href="login.php" tabindex="-1" aria-disabled="true">Войти</a>
              </div>
            </div>
          </div>
        </nav>
      </div>
    </div>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-gtEjrD/SeCtmISkJkNUaaKMoLD0//ElJ19smozuHV6z3Iehds+3Ulb9Bn9Plx0x4" crossorigin="anonymous"></script>
</body>

</html>