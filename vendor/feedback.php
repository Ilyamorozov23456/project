<?php

session_start(); //старт сесии
$connect = mysqli_connect('localhost', 'root', '', 'kyrsme'); //подключение к бд

if (!$connect) { //условие проверки подключения к бд
    die('Error connect to DataBase'); //при помощи die завершаем работу скрипта
} //конект к базе данных

$name = $_POST['name'];
$text = $_POST['text'];
mysqli_query($connect, "INSERT INTO `feedback` (`id`, `name`, `text`) VALUES (NULL, '$name', '$text')"); //запись данных из в форму в бд
header('Location: ../profile.php');




$result = mysqli_query($connect, "SELECT * FROM `feedback`"); // запрос на выборку
if(!$result)
{
    throw new Exception(sprintf('Не удалось выполнить запрос к БД, код ошибки %d, текст ошибки: %s', mysqli_errno($conn), mysqli_error($conn)));
}

while($row = mysqli_fetch_array($result))
{
    echo '<p>Запись id='.$row['id'].'. Текст: '.$row['text'].'</p>';// выводим данные
}
