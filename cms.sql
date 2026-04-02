-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Час створення: Гру 23 2024 р., 18:22
-- Версія сервера: 9.1.0
-- Версія PHP: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База даних: `cms`
--

-- --------------------------------------------------------

--
-- Структура таблиці `comments`
--

DROP TABLE IF EXISTS `comments`;
CREATE TABLE IF NOT EXISTS `comments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `content` text COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп даних таблиці `comments`
--

INSERT INTO `comments` (`id`, `user_id`, `content`, `created_at`) VALUES
(20, 3, 'Чудова компанія з професійним підходом до обслуговування. З ними завжди можна бути впевненим у точності та своєчасності фінансових звітів. Рекомендую для ведення бухгалтерії малого та середнього бізнесу', '2024-12-23 20:13:15'),
(21, 4, 'Досить професійно працюють, але інколи є труднощі з доступом до деяких важливих документів. Хотілося б, щоб була більш зручна система для обміну файлами та інформацією.', '2024-12-23 20:17:08');

-- --------------------------------------------------------

--
-- Структура таблиці `contact_us`
--

DROP TABLE IF EXISTS `contact_us`;
CREATE TABLE IF NOT EXISTS `contact_us` (
  `id` int NOT NULL AUTO_INCREMENT,
  `login` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `phone_number` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `comment` text COLLATE utf8mb4_general_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп даних таблиці `contact_us`
--

INSERT INTO `contact_us` (`id`, `login`, `phone_number`, `comment`, `created_at`) VALUES
(17, 'taras@gamil.com', '098357325652', 'Потрібно надіслати пропозицію по новим послугам для бізнесу.', '2024-12-23 18:15:17'),
(18, 'taras@gamil.com', 'sdg', 'sdgdsg', '2024-12-23 18:19:14');

-- --------------------------------------------------------

--
-- Структура таблиці `employees`
--

DROP TABLE IF EXISTS `employees`;
CREATE TABLE IF NOT EXISTS `employees` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `position` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `photo` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп даних таблиці `employees`
--

INSERT INTO `employees` (`id`, `name`, `position`, `photo`, `description`) VALUES
(14, 'Тарас Журба', 'Бухгалтер по заробітній платі', 'employee3.jpg', 'Тарас спеціалізується на розрахунку заробітної плати та управлінні відрахуваннями. Він також здійснює розрахунки податків із заробітної плати, допомагаючи забезпечити своєчасні виплати співробітникам та відповідність податковому законодавству.'),
(15, 'Ольга Сидоренко', 'Бухгалтер-аналізатор', 'employee4.jpg', 'Ольга відповідає за створення детальних фінансових звітів та аналіз витрат компанії. Її завдання полягають у тому, щоб знаходити шляхи для підвищення фінансової ефективності, а також здійснювати планування бюджету та прогнозування фінансових потоків.'),
(13, 'Ірина Ткаченко', 'Старший бухгалтер', 'employee1.png', 'Ірина займається обліком доходів і витрат компанії, а також підготовкою щомісячних звітів. Її обов’язки включають контроль за своєчасним поданням податкових декларацій та аналіз фінансових даних для подальшого вдосконалення фінансової стратегії компанії.'),
(16, 'Світлана Бойко', 'Мол. бухгалтер', 'employee2.png', 'Cвітлана тільки почала свою кар\'єру у бухгалтерії, але вже зарекомендувала себе як надійний співробітник. Вона займається обробкою первинних документів, веденням обліку витрат та доходів, а також допомагає старшим колегам у підготовці звітності.'),
(17, 'Дмитро Балан', 'Головний бухгалтер', 'employee5.jpg', 'Дмитро має понад Він спеціалізується на фінан10 років досвіду у сфері бухгалтерії. совому обліку та аудиті, а також на аналізі фінансових звітів для забезпечення стабільності та ефективності бізнесу. Дмитро веде команду бухгалтерів та забезпечує правильність фінансових операцій компанії.');

-- --------------------------------------------------------

--
-- Структура таблиці `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `login` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `firstname` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `lastname` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `access_level` int DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп даних таблиці `users`
--

INSERT INTO `users` (`id`, `login`, `password`, `firstname`, `lastname`, `access_level`) VALUES
(1, 'admin@ztu.edu.ua', '21232f297a57a5a743894a0e4a801fc3', 'Admin', 'Admin', 2),
(3, 'test@gmail.com', '098f6bcd4621d373cade4e832627b4f6', 'Test', 'Test', 0),
(4, 'taras@gamil.com', '81dc9bdb52d04dc20036dbd8313ed055', 'Гетьман', 'Тарас', 0);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
