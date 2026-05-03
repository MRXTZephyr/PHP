-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Дек 11 2025 г., 13:45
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
-- База данных: `iakr`
--

-- --------------------------------------------------------

--
-- Структура таблицы `news`
--

CREATE TABLE `news` (
  `id` int NOT NULL,
  `data` date NOT NULL,
  `content` text CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3;

--
-- Дамп данных таблицы `news`
--

INSERT INTO `news` (`id`, `data`, `content`) VALUES
(1, '2025-12-10', '		<h4>Семинар кафедры<h4/>\r\n1 декабря состоится семинар кафедры \r\n1 декабря состоится семинар кафедры 1 декабря состоится семинар кафедры 1 декабря состоится семинар кафедры   '),
(2, '2025-12-07', '<h4>Конференция</h4>\r\n7 декабря состоится конференция'),
(7, '2025-12-11', '<h1>Связ с сервером установлено!</h1>\r\nБаза выбрана!Таблицанын талаалары тандалды!'),
(5, '2025-12-09', '<h1>Тема урока</h1>\r\nСвяз с сервером установлено!\r\nБаза выбрана!Таблицанын талаалары тандалды!\r\n\r\nДата новостей: \r\n09.12.2025\r\n\r\nТект новостейСвяз с сервером установлено!\r\nБаза выбрана!Таблицанын талаалары тандалды!\r\n\r\nДата новостей: \r\n09.12.2025\r\n\r\nТект новостейСвяз с сервером установлено!\r\nБаза выбрана!Таблицанын талаалары тандалды!\r\n\r\nДата новостей: \r\n09.12.2025\r\n\r\nТект новостейСвяз с сервером установлено!\r\nБаза выбрана!Таблицанын талаалары тандалды!\r\n\r\nДата новостей: \r\n09.12.2025\r\n\r\nТект новостей');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `news`
--
ALTER TABLE `news`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
