<?php
session_start(); //старт сессии 
if (!$_SESSION['user']) { //если мы получили данные из переменной user(условие)
  header('Location: /'); //ридирект на страницу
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
  <title>Профиль</title>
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
                <a class="nav-link color2" href="vendor/logout.php" tabindex="-1" aria-disabled="true">Выйти из аккаунта</a>
                <a class="nav-link color3">Добро пожаловать: <?= $_SESSION['user']['full_name'] ?></a>
              </div>
            </div>
          </div>
        </nav>
      </div>
    </div>
  </header>
  <section class="main_screen bg3">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <h1 class="color1 text-wrap mb-4">БОЛЬШОЙ ВЫБОР СПОРТИВНОГО ПИТАНИЯ</h1>
          <p>Добро пожаловать в наш интернет-магазин спортивного питания! Среди большинства людей
            бытует заблуждение, что спортивное питание – это исключительно анаболики, которые крайне
            опасны для здоровья человека. Но это абсолютно неверное предубеждение!</p>
          <p class="mb-5">В нашем интернет-
            магазине вы можете купить спортивное  добавки для занятий бодибилдингом, фитнесом и других
            активных видов спорта: протеин, креатин, глютамин, BCAA, гейнеры, витамины, жиросжигатели, L-
            карнитин, аргинин от лучших мировых производителей - Optimum Nutrition, BSN, Ultimate Nutrition,
            Mutant и других, вся продукция характеризуется высочайшим качеством и сертификацией!</p>
          <a class="btn btn-ctg btn-outline-dark color1 d-flex justify-content-center text-uppercase" style="width:200px; height: 40px; margin: 0 auto;" href="catalog.php" role="button">Каталог</a>
        </div>
      </div>
    </div>
  </section>
  <section>
    <div class="container">
      <div class="row">
        <div class="col-12">
          <h2 class="color1 text-center mb-5">Хиты продаж</h2>
        </div>
      </div>
      <div class="row mt-3 g-4">
        <div class="col col-12 col-xl-4 col-lg-4 col-md-12 col-sm-12">
          <div class="card text-center h-100">
            <img src="img/cart/iron1.jpg" class="card-img-top mt-2 img-fluid" alt="...">
            <div class="card-body">
              <h5 class="card-title">Железо SNT Iron </h5>
              <h6 class="card-subtitle mb-2 text-muted color3">990₽</h6>
              <p class="card-text">Lorem ipsum dolor sit amet consectetur adipisicing elit. Sed quaerat soluta
                necessitatibus modi officiis, nesciunt maiores iste sapiente tempora voluptate!</p>
              <a class="btn btn-ctg btn-outline-dark text-uppercase" href="#" role="button">В Корзину</a>
            </div>
          </div>
        </div>
        <div class="col col-12 col-xl-4 col-lg-4 col-md-12 col-sm-12">
          <div class="card text-center h-100">
            <img src="img/cart/vitamin.jpg" class="card-img-top mt-2 img-fluid" alt="...">
            <div class="card-body">
              <h5 class="card-title">Vitamin D3</h5>
              <h6 class="card-subtitle mb-2 text-muted color3">1090₽</h6>
              <p class="card-text">Lorem ipsum dolor sit amet consectetur adipisicing elit. Sed quaerat soluta
                necessitatibus modi officiis, nesciunt maiores iste sapiente tempora voluptate!</p>
              <a class="btn btn-ctg btn-outline-dark text-uppercase" href="#" role="button">В Корзину</a>
            </div>
          </div>
        </div>
        <div class="col col-12 col-xl-4 col-lg-4 col-md-12 col-sm-12">
          <div class="card text-center h-100">
            <img src="img/cart/softgeles.jpg" class="card-img-top mt-2 img-fluid" alt="...">
            <div class="card-body">
              <h5 class="card-title">ADAM Softgels</h5>
              <h6 class="card-subtitle mb-2 text-muted color3">4990₽</h6>
              <p class="card-text">Lorem ipsum dolor sit amet consectetur adipisicing elit. Sed quaerat soluta
                necessitatibus modi officiis, nesciunt maiores iste sapiente tempora voluptate!</p>
              <a class="btn btn-ctg btn-outline-dark text-uppercase" href="#" role="button">В Корзину</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <section class="bg3">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <h2 class="color1 text-center mb-5">Отзывы</h2>
        </div>
      </div>
      <div class="row">
        <div id="carouselExampleDark" class="carousel carousel-dark slide" data-bs-ride="carousel">
          <ol class="carousel-indicators">
            <li data-bs-target="#carouselExampleDark" data-bs-slide-to="0" class="active"></li>
            <li data-bs-target="#carouselExampleDark" data-bs-slide-to="1"></li>
            <li data-bs-target="#carouselExampleDark" data-bs-slide-to="2"></li>
          </ol>
          <div class="carousel-inner">
            <div class="carousel-item itd_sli_de active">
              <div class="carousel-caption hight_sli_de">
                <?php
                $db_server = "localhost";
                $db_user = "root";
                $db_password = "";
                $db_name = "kyrsme";
                $mysqli = new mysqli($db_server, $db_user, $db_password, $db_name);
                $mysqli->set_charset('utf8');
                $conn = mysqli_connect("localhost", "root", "", "kyrsme");
                $sql = "SELECT name,text,date FROM feedback ORDER BY id DESC limit 1";
                $result = mysqli_query($conn, $sql) or die("Запрос не выполнен");
                if (mysqli_num_rows($result) > 0) {
                  while ($row = mysqli_fetch_assoc($result)) {
                    $text = $row["text"];
                    $date = $row["date"];
                    $name = $row["name"];
                    echo "<h5>" . $row['name'] . "</h5>";
                    echo "<div>" . $row['date'] . "</div>";
                    echo "<div class='line'></div>";
                    echo "<div>" . $row['text'] . "</div>";
                  }
                }
                ?>
              </div>
            </div>
            <div class="carousel-item itd_sli_de">
              <div class="carousel-caption hight_sli_de">
                <?php
                $db_server = "localhost";
                $db_user = "root";
                $db_password = "";
                $db_name = "kyrsme";
                $mysqli = new mysqli($db_server, $db_user, $db_password, $db_name);
                $mysqli->set_charset('utf8');
                $conn = mysqli_connect("localhost", "root", "", "kyrsme");
                $sql = "SELECT name,text,date FROM feedback ORDER BY id DESC limit 1,1";
                $result = mysqli_query($conn, $sql) or die("Запрос не выполнен");
                if (mysqli_num_rows($result) > 0) {
                  while ($row = mysqli_fetch_assoc($result)) {
                    $text = $row["text"];
                    $date = $row["date"];
                    $name = $row["name"];
                    echo "<h5>" . $row['name'] . "</h5>";
                    echo "<div>" . $row['date'] . "</div>";
                    echo "<div class='line'></div>";
                    echo "<div>" . $row['text'] . "</div>";
                  }
                }
                ?>
              </div>
            </div>
            <div class="carousel-item itd_sli_de">
              <div class="carousel-caption hight_sli_de">
                <?php
                $db_server = "localhost";
                $db_user = "root";
                $db_password = "";
                $db_name = "kyrsme";
                $mysqli = new mysqli($db_server, $db_user, $db_password, $db_name);
                $mysqli->set_charset('utf8');
                $conn = mysqli_connect("localhost", "root", "", "kyrsme");
                $sql = "SELECT name,text,date FROM feedback ORDER BY id DESC limit 2,1";
                $result = mysqli_query($conn, $sql) or die("Запрос не выполнен");
                if (mysqli_num_rows($result) > 0) {
                  while ($row = mysqli_fetch_assoc($result)) {
                    $text = $row["text"];
                    $date = $row["date"];
                    $name = $row["name"];
                    echo "<h5>" . $row['name'] . "</h5>";
                    echo "<div>" . $row['date'] . "</div>";
                    echo "<div class='line'></div>";
                    echo "<div>" . $row['text'] . "</div>";
                  }
                }
                ?>
              </div>
            </div>
          </div>
          <a class="carousel-control-prev" href="#carouselExampleDark" role="button" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
          </a>
          <a class="carousel-control-next" href="#carouselExampleDark" role="button" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
          </a>
        </div>
      </div>
    </div>
  </section>
  <section>
    <div class="container">
      <div class="row">
        <div class="col-12">
          <h1 class="text-center">Хотите оставить отзыв?</h1>
        </div>
        <div class="col-12 d-flex justify-content-center">
          <form class="justify-content-center" action="vendor/feedback.php" method="post">
            <div class=" mb-4 mt-5">
              <label class="mb-2">Имя</label>
              <input type="text" style="border: 1px solid black; border-radius: 0;" class="form-control" name="name" placeholder="Введите свое имя">
            </div>
            <div class="mb-5">
              <label class="mb-2">Отзыв</label>
              <textarea class="form-control" name="text" style=" border: 1px solid black; border-radius: 0;" id="exampleFormControlTextarea1" rows="1" placeholder="Напишите ваш отзыв..."></textarea>
            </div>
            <div class="mb-3">
              <button type="submit" class="col-12 btn btn-ctg btn-outline-dark bg2 color1 d-flex justify-content-center align-items-center text-uppercase" style="height: 40px; margin: 0 auto;">Отправить</button>
            </div>
            <div class="mb-5">
              <p class="p_login">
                Мы очень признательны за ваш отзыв!
              </p>
            </div>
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
                <a class="nav-link color2" href="vendor/logout.php" tabindex="-1" aria-disabled="true">Выйти из аккаунта</a>
                <a class="nav-link color3">Добро пожаловать: <?= $_SESSION['user']['full_name'] ?></a>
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