<?php

    session_start();//старт сессии
    require_once 'connect.php';// подключение к базе данных

    $login = $_POST['login'];//ключ поля логин
    $password = md5($_POST['password']);//ключ поля пароль

    $check_user = mysqli_query($connect, "SELECT * FROM `users` WHERE `login` = '$login' AND `password` = '$password'");//запись в переменную check_user пользователся из бд у которого совпадает пароль и логин ввденный в поле формы и записанный в бд
    if (mysqli_num_rows($check_user) > 0) {//условие проверки, если check_user больше 0 то продолжаем дальше(если больше 0, значит что есть совпадение данных из формы и из бд)

        $user = mysqli_fetch_assoc($check_user);// в переменную user возвращаються данные из check_user(т.е данные из бд)

        $_SESSION['user'] = [//поскольку check_user является массивом, т.к в него передается не одно значение, ниже мы присваиваем user именно его значения
            "id" => $user['id'],
            "full_name" => $user['full_name'],
            "avatar" => $user['avatar'],
            "email" => $user['email']
        ];

        header('Location: ../profile.php');//ридирект на страницу профиля

    } else {//если условие выше не выполнилось
        $_SESSION['message'] = 'Не верный логин или пароль';//сообщение об ошибке
        header('Location: ../login.php');//ридирект на страницу авторизации
    }
    ?>

<pre>
    <?php
    print_r($check_user);
    print_r($user);
    ?>
</pre>