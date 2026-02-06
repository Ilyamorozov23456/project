<?php

    session_start();//старт сесии
    require_once 'connect.php';//конект к базе данных

    $full_name = $_POST['full_name'];//ключ фио
    $login = $_POST['login'];//ключ логина
    $email = $_POST['email'];//ключ почты
    $password = $_POST['password'];//ключ пароля
    $password_confirm = $_POST['password_confirm'];//ключ повтора пороля

    if ($password === $password_confirm) {//условие проверки пароля на совпадения

        $path = 'img/profile/' . time() . $_FILES['avatar']['name'];//запись файла в переменную path и ее дальнейшая загрузка по пути uploads с уникальным присвоеным именем при помощи time(добавляет цифры к имени файла если о простому)
        if (!move_uploaded_file($_FILES['avatar']['tmp_name'], '../' . $path)) {//условия проверки загрузки фото если что-то пошло не так
            $_SESSION['message'] = 'Ошибка при загрузке сообщения';//сообщение об ошибке записанное в переменную messege
            header('Location: ../register.php');//ридирект на страницу регистрации чтобы заново заполнить форму
        }

        $password = md5($password);//шифрование пароля при помощи md5

        mysqli_query($connect, "INSERT INTO `users` (`id`, `full_name`, `login`, `email`, `password`, `avatar`) VALUES (NULL, '$full_name', '$login', '$email', '$password', '$path')");//запись данных из в форму в бд

        $_SESSION['message'] = 'Регистрация прошла успешно!';//сообщение о успешной регистрации записанное в переменную messege
        header('Location: ../login.php');//ридирект на страницу авторизации


    } else {// если пароли не совпали происходит ниже описанное
        $_SESSION['message'] = 'Пароли не совпадают';//сообщение о том что пароли не совпадают
        header('Location: ../register.php');//ридирект на страницу регистрации, чтобы заново заполнить форму(по сути просто обновление страницы регистрации, при не совпадении пароля)
    }

?>