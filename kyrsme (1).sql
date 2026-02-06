-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Апр 07 2024 г., 03:14
-- Версия сервера: 8.0.30
-- Версия PHP: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `kyrsme`
--

-- --------------------------------------------------------

--
-- Структура таблицы `feedback`
--

CREATE TABLE `feedback` (
  `id` int NOT NULL,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `text` varchar(600) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `feedback`
--

INSERT INTO `feedback` (`id`, `name`, `text`, `date`) VALUES
(1, 'ivan', 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Corrupti temporibus suscipit culpa tenetur sit ut earum ipsa voluptates iste ipsam optio eum perspiciatis porro, nulla qui, provident, architecto hic reiciendis incidunt odio! Explicabo in, architecto numquam tenetur minus nobis aspernatur?', '2024-04-07 03:13:30'),
(2, 'dima', 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Corrupti temporibus suscipit culpa tenetur sit ut earum ipsa voluptates iste ipsam optio eum perspiciatis porro, nulla qui, provident, architecto hic reiciendis incidunt odio! Explicabo in, architecto numquam tenetur minus nobis aspernatur?', '2024-04-07 03:13:38'),
(3, 'roma', 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Corrupti temporibus suscipit culpa tenetur sit ut earum ipsa voluptates iste ipsam optio eum perspiciatis porro, nulla qui, provident, architecto hic reiciendis incidunt odio! Explicabo in, architecto numquam tenetur minus nobis aspernatur?', '2024-04-07 03:13:45');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `full_name` varchar(355) DEFAULT NULL,
  `login` varchar(100) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(500) DEFAULT NULL,
  `avatar` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `full_name`, `login`, `email`, `password`, `avatar`) VALUES
(2, 'Иванов Иван Иванович', 'test', 'test@local.ru', '202cb962ac59075b964b07152d234b70', 'uploads/15698233144.png'),
(4, 'Калинин Иван Олегович', 'kio', 'kio@mail.ru', '1a1dc91c907325c69271ddf0c944bc72', 'uploads/1706224552илья.png'),
(5, 'test', 'test', 'test@gmail.com', '098f6bcd4621d373cade4e832627b4f6', 'uploads/1706224952ВК.jpg'),
(6, 'login', 'login', 'login@mail.ru', 'd56b699830e77ba53855679cb1d252da', 'uploads/1709600548man_to_the_right.svg'),
(8, 'vika', 'vika', 'vika@mail.ru', 'c341b1783290bc3b03a82b50485332f1', 'uploads/1709673528fonimage.jpg'),
(9, 'ol', 'ol', 'ol@mail.ru', '9d5da4f31eddc5eea1c1222da1d7ff12', 'uploads/1709774464fon.jpg'),
(10, 'li', 'li', 'li@mail.ru', 'd70c1e5d44de8a9150eb91ecff563578', 'uploads/1709774542fon.jpg'),
(11, 'login', 'login', 'login@mail.ru', 'd56b699830e77ba53855679cb1d252da', 'uploads/1710863505spalnya.webp'),
(12, 'test5', 'test5', 'test5@mail.ru', 'e3d704f3542b44a621ebed70dc0efe13', 'uploads/1712404807'),
(13, 'test6', 'test6', 'test6@mail.ru', '4cfad7076129962ee70c36839a1e3e15', 'img/profile/1712406149'),
(14, 'test7', 'test7', 'test7@gfgd.re', 'b04083e53e242626595e2b8ea327e525', 'img/profile/1712446673');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
