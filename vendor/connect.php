<?php

$connect = mysqli_connect('localhost', 'root', '', 'kyrsme'); //подключение к бд

if (!$connect) { //условие проверки подключения к бд
    die('Error connect to DataBase'); //при помощи die завершаем работу скрипта
}
