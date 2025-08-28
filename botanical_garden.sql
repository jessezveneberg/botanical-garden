-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3307
-- Час створення: Чрв 06 2025 р., 02:10
-- Версія сервера: 8.0.30
-- Версія PHP: 8.0.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База даних: `botanical_garden`
--

-- --------------------------------------------------------

--
-- Структура таблиці `categories`
--

CREATE TABLE `categories` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп даних таблиці `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`) VALUES
(1, 'Тропічні рослини', 'Рослини з тропічних регіонів'),
(2, 'Хвойні', 'Дерева та кущі з голками'),
(3, 'Квітучі', 'Рослини з яскравими квітами'),
(4, 'Тропічні рослини', 'Рослини з тропічних регіонів'),
(5, 'Хвойні', 'Дерева та кущі з голками'),
(6, 'Квітучі', 'Рослини з яскравими квітами');

-- --------------------------------------------------------

--
-- Структура таблиці `events`
--

CREATE TABLE `events` (
  `id` int NOT NULL,
  `title` varchar(150) NOT NULL,
  `plant_id` int DEFAULT NULL,
  `event_date` date NOT NULL,
  `description` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп даних таблиці `events`
--

INSERT INTO `events` (`id`, `title`, `plant_id`, `event_date`, `description`) VALUES
(1, 'Виставка тропічних рослин', NULL, '2025-06-15', 'Презентація нових видів монстер'),
(2, 'Лекція про хвойні', 2, '2025-06-20', 'Догляд за ялинами взимку'),
(3, 'Виставка тропічних рослин', NULL, '2025-06-15', 'Презентація нових видів монстер'),
(4, 'Лекція про хвойні', 2, '2025-06-20', 'Догляд за ялинами взимку');

-- --------------------------------------------------------

--
-- Структура таблиці `plants`
--

CREATE TABLE `plants` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `category_id` int DEFAULT NULL,
  `description` text,
  `care_instructions` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп даних таблиці `plants`
--

INSERT INTO `plants` (`id`, `name`, `category_id`, `description`, `care_instructions`) VALUES
(2, 'Ялина', 2, 'Хвойне дерево', 'Поливайте регулярно, тримайте в прохолоді'),
(3, 'Троянда', 3, 'Красиві квіти', 'Потрібне сонце та регулярний полив'),
(4, 'Монстера', 1, 'Великі листя з прорізами', 'Поливайте раз на тиждень, уникайте прямих сонячних променів'),
(5, 'Ялина', 2, 'Хвойне дерево', 'Поливайте регулярно, тримайте в прохолоді');

--
-- Індекси збережених таблиць
--

--
-- Індекси таблиці `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Індекси таблиці `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `plant_id` (`plant_id`);

--
-- Індекси таблиці `plants`
--
ALTER TABLE `plants`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- AUTO_INCREMENT для збережених таблиць
--

--
-- AUTO_INCREMENT для таблиці `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблиці `events`
--
ALTER TABLE `events`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблиці `plants`
--
ALTER TABLE `plants`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Обмеження зовнішнього ключа збережених таблиць
--

--
-- Обмеження зовнішнього ключа таблиці `events`
--
ALTER TABLE `events`
  ADD CONSTRAINT `events_ibfk_1` FOREIGN KEY (`plant_id`) REFERENCES `plants` (`id`) ON DELETE SET NULL;

--
-- Обмеження зовнішнього ключа таблиці `plants`
--
ALTER TABLE `plants`
  ADD CONSTRAINT `plants_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
