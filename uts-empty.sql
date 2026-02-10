-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Хост: localhost
-- Время создания: Фев 10 2026 г., 14:52
-- Версия сервера: 10.5.29-MariaDB-0+deb11u1
-- Версия PHP: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `uts`
--

-- --------------------------------------------------------

--
-- Структура таблицы `block`
--

CREATE TABLE `block` (
  `block_id` int(10) UNSIGNED NOT NULL,
  `type` int(11) UNSIGNED NOT NULL DEFAULT 0,
  `title` varchar(255) NOT NULL DEFAULT '',
  `sectitle` varchar(255) DEFAULT NULL,
  `subtitle` varchar(255) NOT NULL DEFAULT '',
  `href` varchar(255) NOT NULL DEFAULT '',
  `hrefpdf` varchar(255) DEFAULT NULL,
  `sort` int(11) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` int(11) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `block_lang`
--

CREATE TABLE `block_lang` (
  `id` int(10) UNSIGNED NOT NULL,
  `owner_id` int(11) UNSIGNED NOT NULL,
  `language` varchar(6) NOT NULL DEFAULT '',
  `title` varchar(255) NOT NULL DEFAULT '',
  `sectitle` varchar(255) DEFAULT NULL,
  `subtitle` varchar(255) NOT NULL,
  `href` varchar(255) NOT NULL DEFAULT '',
  `hrefpdf` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `category`
--

CREATE TABLE `category` (
  `category_id` int(11) NOT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `original_id` varchar(300) NOT NULL DEFAULT '',
  `slug` varchar(1300) DEFAULT NULL,
  `level` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL DEFAULT '',
  `meta_description` varchar(750) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` int(11) NOT NULL DEFAULT 0,
  `deleted_at` int(11) DEFAULT NULL,
  `updated_at` int(11) NOT NULL DEFAULT 0,
  `order` int(11) NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT '',
  `on_main` tinyint(1) NOT NULL DEFAULT 0,
  `on_main_icon` varchar(255) DEFAULT NULL,
  `on_main_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `category_lang`
--

CREATE TABLE `category_lang` (
  `id` int(10) UNSIGNED NOT NULL,
  `owner_id` int(11) NOT NULL,
  `language` varchar(6) NOT NULL DEFAULT '',
  `name` varchar(255) NOT NULL DEFAULT '',
  `meta_description` varchar(750) DEFAULT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `contact`
--

CREATE TABLE `contact` (
  `contact_id` int(10) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL DEFAULT '',
  `city` varchar(300) NOT NULL DEFAULT '',
  `address` varchar(255) NOT NULL DEFAULT '',
  `latitude` float NOT NULL DEFAULT 0,
  `longitude` float NOT NULL DEFAULT 0,
  `phone` varchar(30) NOT NULL DEFAULT '',
  `additional_number` varchar(10) DEFAULT '',
  `fax` varchar(30) NOT NULL DEFAULT '',
  `email` varchar(50) NOT NULL DEFAULT '',
  `direction` varchar(255) DEFAULT '',
  `active` smallint(6) NOT NULL DEFAULT 0,
  `created_at` int(11) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `contact_lang`
--

CREATE TABLE `contact_lang` (
  `id` int(10) UNSIGNED NOT NULL,
  `owner_id` int(11) UNSIGNED NOT NULL,
  `language` varchar(6) NOT NULL DEFAULT '',
  `title` varchar(255) NOT NULL DEFAULT '',
  `city` varchar(300) NOT NULL DEFAULT '',
  `address` varchar(255) NOT NULL DEFAULT '',
  `latitude` float NOT NULL DEFAULT 0,
  `longitude` float NOT NULL DEFAULT 0,
  `phone` varchar(30) NOT NULL DEFAULT '',
  `additional_number` varchar(10) DEFAULT '',
  `fax` varchar(30) NOT NULL DEFAULT '',
  `email` varchar(50) NOT NULL DEFAULT '',
  `active` smallint(6) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `import`
--

CREATE TABLE `import` (
  `import_id` int(10) UNSIGNED NOT NULL,
  `status` int(11) UNSIGNED NOT NULL,
  `status_text` text DEFAULT NULL,
  `filename` varchar(255) DEFAULT NULL,
  `created_at` int(11) UNSIGNED NOT NULL DEFAULT 0,
  `updated_at` int(11) UNSIGNED NOT NULL DEFAULT 0,
  `started_at` int(11) UNSIGNED DEFAULT NULL,
  `completed_at` int(11) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `migration`
--

CREATE TABLE `migration` (
  `version` varchar(180) NOT NULL,
  `apply_time` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `news`
--

CREATE TABLE `news` (
  `news_id` int(10) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL DEFAULT '',
  `content` text DEFAULT NULL,
  `active` smallint(6) NOT NULL DEFAULT 0,
  `created_at` int(11) UNSIGNED NOT NULL DEFAULT 0,
  `meta` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `news_lang`
--

CREATE TABLE `news_lang` (
  `id` int(10) UNSIGNED NOT NULL,
  `owner_id` int(11) UNSIGNED NOT NULL,
  `language` varchar(6) NOT NULL DEFAULT '',
  `title` varchar(500) NOT NULL DEFAULT '',
  `content` text DEFAULT NULL,
  `active` smallint(5) NOT NULL DEFAULT 0,
  `meta` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `page`
--

CREATE TABLE `page` (
  `page_id` int(10) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL DEFAULT '',
  `content` longtext DEFAULT NULL,
  `active` smallint(6) NOT NULL DEFAULT 0,
  `slug` varchar(255) DEFAULT '',
  `created_at` int(11) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `page_lang`
--

CREATE TABLE `page_lang` (
  `id` int(10) UNSIGNED NOT NULL,
  `owner_id` int(11) UNSIGNED NOT NULL,
  `language` varchar(6) NOT NULL DEFAULT '',
  `title` varchar(255) NOT NULL DEFAULT '',
  `content` longtext DEFAULT NULL,
  `active` smallint(6) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `product`
--

CREATE TABLE `product` (
  `product_id` int(11) NOT NULL,
  `original_id` varchar(400) NOT NULL DEFAULT '',
  `name` varchar(1300) NOT NULL DEFAULT '',
  `slug` varchar(500) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `image` varchar(800) DEFAULT NULL,
  `formula` varchar(255) DEFAULT NULL,
  `cas_number` varchar(150) NOT NULL DEFAULT '',
  `manufacturer` varchar(250) DEFAULT '',
  `package_json` varchar(500) NOT NULL DEFAULT '',
  `created_at` int(11) NOT NULL DEFAULT 0,
  `deleted_at` tinyint(1) DEFAULT NULL,
  `updated_at` int(11) NOT NULL DEFAULT 0,
  `order` int(11) DEFAULT 0,
  `user_id` int(10) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `product_category`
--

CREATE TABLE `product_category` (
  `product_category_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `created_at` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `product_files`
--

CREATE TABLE `product_files` (
  `product_file_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `name` varchar(900) NOT NULL DEFAULT '',
  `path` varchar(1000) NOT NULL DEFAULT '',
  `created_at` int(11) NOT NULL DEFAULT 0,
  `access_level` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `product_relation`
--

CREATE TABLE `product_relation` (
  `product_link_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `relation_id` int(11) NOT NULL,
  `created_at` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `product_sphere`
--

CREATE TABLE `product_sphere` (
  `product_sphere_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `sphere_id` int(11) NOT NULL,
  `created_at` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `publication`
--

CREATE TABLE `publication` (
  `publication_id` int(10) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL DEFAULT '',
  `content` text DEFAULT NULL,
  `active` smallint(6) NOT NULL DEFAULT 0,
  `created_at` int(11) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `publication_lang`
--

CREATE TABLE `publication_lang` (
  `id` int(10) UNSIGNED NOT NULL,
  `owner_id` int(11) UNSIGNED NOT NULL,
  `language` varchar(6) NOT NULL DEFAULT '',
  `title` varchar(255) NOT NULL DEFAULT '',
  `content` text DEFAULT NULL,
  `active` smallint(6) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `request`
--

CREATE TABLE `request` (
  `request_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL DEFAULT 0,
  `name` varchar(300) NOT NULL DEFAULT '',
  `email` varchar(255) NOT NULL,
  `phone` varchar(30) NOT NULL DEFAULT '',
  `city` varchar(300) NOT NULL DEFAULT '',
  `country` int(11) NOT NULL DEFAULT 0,
  `company` varchar(300) NOT NULL DEFAULT '',
  `position` varchar(100) NOT NULL DEFAULT '',
  `type` smallint(6) NOT NULL DEFAULT 0,
  `description` text DEFAULT NULL,
  `status` smallint(6) NOT NULL DEFAULT 10,
  `email_confirmed` tinyint(1) NOT NULL DEFAULT 0,
  `category_id` int(11) NOT NULL DEFAULT 0,
  `created_at` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `request_product`
--

CREATE TABLE `request_product` (
  `request_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(250) NOT NULL,
  `subject` varchar(500) DEFAULT NULL,
  `company` varchar(250) NOT NULL,
  `city` varchar(250) DEFAULT NULL,
  `phone` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `category_id` int(10) UNSIGNED DEFAULT NULL,
  `departament_id` int(10) UNSIGNED DEFAULT NULL,
  `product_id` int(10) UNSIGNED DEFAULT NULL,
  `status` smallint(5) UNSIGNED DEFAULT NULL,
  `created_at` int(10) UNSIGNED NOT NULL,
  `email` varchar(255) DEFAULT 'null',
  `office` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `session`
--

CREATE TABLE `session` (
  `token` varchar(50) NOT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` int(11) NOT NULL DEFAULT 0,
  `deleted_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `sphere`
--

CREATE TABLE `sphere` (
  `sphere_id` int(11) NOT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `original_id` varchar(300) NOT NULL DEFAULT '',
  `slug` varchar(1300) DEFAULT NULL,
  `level` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL DEFAULT '',
  `description` text DEFAULT NULL,
  `created_at` int(11) NOT NULL DEFAULT 0,
  `deleted_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `sphere_lang`
--

CREATE TABLE `sphere_lang` (
  `id` int(10) UNSIGNED NOT NULL,
  `owner_id` int(11) DEFAULT NULL,
  `language` varchar(6) NOT NULL DEFAULT '',
  `name` varchar(255) NOT NULL DEFAULT '',
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `user`
--

CREATE TABLE `user` (
  `user_id` int(11) NOT NULL,
  `auth_key` varchar(32) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `password_reset_token` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `name` varchar(300) NOT NULL DEFAULT '',
  `phone` varchar(30) NOT NULL DEFAULT '',
  `additional_number` varchar(10) DEFAULT NULL,
  `company` varchar(300) NOT NULL DEFAULT '',
  `city` varchar(300) NOT NULL DEFAULT '',
  `country` int(11) NOT NULL DEFAULT 0,
  `group` int(11) NOT NULL DEFAULT 0,
  `type` smallint(6) NOT NULL DEFAULT 0,
  `status` smallint(6) NOT NULL DEFAULT 10,
  `created_at` int(11) NOT NULL DEFAULT 0,
  `updated_at` int(11) NOT NULL DEFAULT 0,
  `confirm_token` varchar(255) DEFAULT NULL,
  `position` varchar(255) DEFAULT NULL,
  `lang` varchar(2) NOT NULL DEFAULT 'ru'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `user_category`
--

CREATE TABLE `user_category` (
  `user_category_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `manager_id` int(11) NOT NULL DEFAULT 0,
  `created_at` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `block`
--
ALTER TABLE `block`
  ADD PRIMARY KEY (`block_id`);

--
-- Индексы таблицы `block_lang`
--
ALTER TABLE `block_lang`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx-block_lang-owner_id` (`owner_id`);

--
-- Индексы таблицы `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`category_id`),
  ADD KEY `idx-category-original_id` (`original_id`(255));

--
-- Индексы таблицы `category_lang`
--
ALTER TABLE `category_lang`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx-category_lang-owner_id` (`owner_id`);

--
-- Индексы таблицы `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`contact_id`);

--
-- Индексы таблицы `contact_lang`
--
ALTER TABLE `contact_lang`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx-contact_lang-owner_id` (`owner_id`);

--
-- Индексы таблицы `import`
--
ALTER TABLE `import`
  ADD PRIMARY KEY (`import_id`),
  ADD KEY `import-status` (`status`);

--
-- Индексы таблицы `migration`
--
ALTER TABLE `migration`
  ADD PRIMARY KEY (`version`);

--
-- Индексы таблицы `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`news_id`);

--
-- Индексы таблицы `news_lang`
--
ALTER TABLE `news_lang`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx-news_lang-owner_id` (`owner_id`);

--
-- Индексы таблицы `page`
--
ALTER TABLE `page`
  ADD PRIMARY KEY (`page_id`);

--
-- Индексы таблицы `page_lang`
--
ALTER TABLE `page_lang`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx-page_lang-owner_id` (`owner_id`);

--
-- Индексы таблицы `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `idx-product-original_id` (`original_id`(191));

--
-- Индексы таблицы `product_category`
--
ALTER TABLE `product_category`
  ADD PRIMARY KEY (`product_category_id`),
  ADD KEY `idx-product_category-product_id-category_id` (`product_id`,`category_id`),
  ADD KEY `fk-product_category-category` (`category_id`);

--
-- Индексы таблицы `product_files`
--
ALTER TABLE `product_files`
  ADD PRIMARY KEY (`product_file_id`),
  ADD KEY `idx-product-product_file_id` (`product_id`);

--
-- Индексы таблицы `product_relation`
--
ALTER TABLE `product_relation`
  ADD PRIMARY KEY (`product_link_id`),
  ADD KEY `idx-product_relation-product_id-relation_id` (`product_id`,`relation_id`),
  ADD KEY `fk-product_relation-relation` (`relation_id`);

--
-- Индексы таблицы `product_sphere`
--
ALTER TABLE `product_sphere`
  ADD PRIMARY KEY (`product_sphere_id`),
  ADD KEY `idx-product_sphere-product_id-sphere_id` (`product_id`,`sphere_id`),
  ADD KEY `fk-product_sphere-sphere` (`sphere_id`);

--
-- Индексы таблицы `publication`
--
ALTER TABLE `publication`
  ADD PRIMARY KEY (`publication_id`);

--
-- Индексы таблицы `publication_lang`
--
ALTER TABLE `publication_lang`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx-publication_lang-owner_id` (`owner_id`);

--
-- Индексы таблицы `request`
--
ALTER TABLE `request`
  ADD PRIMARY KEY (`request_id`),
  ADD KEY `idx-request-user` (`user_id`),
  ADD KEY `idx-request-category` (`category_id`);

--
-- Индексы таблицы `request_product`
--
ALTER TABLE `request_product`
  ADD PRIMARY KEY (`request_id`);

--
-- Индексы таблицы `session`
--
ALTER TABLE `session`
  ADD PRIMARY KEY (`token`),
  ADD KEY `idx-session-user-id` (`user_id`);

--
-- Индексы таблицы `sphere`
--
ALTER TABLE `sphere`
  ADD PRIMARY KEY (`sphere_id`),
  ADD KEY `idx-sphere-original_id` (`original_id`(191),`parent_id`);

--
-- Индексы таблицы `sphere_lang`
--
ALTER TABLE `sphere_lang`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx-sphere_lang-owner_id` (`owner_id`);

--
-- Индексы таблицы `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `password_reset_token` (`password_reset_token`),
  ADD UNIQUE KEY `confirm_token` (`confirm_token`),
  ADD KEY `idx-user-phone` (`phone`);

--
-- Индексы таблицы `user_category`
--
ALTER TABLE `user_category`
  ADD PRIMARY KEY (`user_category_id`),
  ADD KEY `idx-user_category-user_id-category_id` (`user_id`,`category_id`),
  ADD KEY `idx-user_category-manager_id-category_id` (`manager_id`,`category_id`),
  ADD KEY `fk-user_category-category` (`category_id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `block`
--
ALTER TABLE `block`
  MODIFY `block_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `block_lang`
--
ALTER TABLE `block_lang`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `category`
--
ALTER TABLE `category`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `category_lang`
--
ALTER TABLE `category_lang`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `contact`
--
ALTER TABLE `contact`
  MODIFY `contact_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `contact_lang`
--
ALTER TABLE `contact_lang`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `import`
--
ALTER TABLE `import`
  MODIFY `import_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `news`
--
ALTER TABLE `news`
  MODIFY `news_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `news_lang`
--
ALTER TABLE `news_lang`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `page`
--
ALTER TABLE `page`
  MODIFY `page_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `page_lang`
--
ALTER TABLE `page_lang`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `product`
--
ALTER TABLE `product`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `product_category`
--
ALTER TABLE `product_category`
  MODIFY `product_category_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `product_files`
--
ALTER TABLE `product_files`
  MODIFY `product_file_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `product_relation`
--
ALTER TABLE `product_relation`
  MODIFY `product_link_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `product_sphere`
--
ALTER TABLE `product_sphere`
  MODIFY `product_sphere_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `publication`
--
ALTER TABLE `publication`
  MODIFY `publication_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `publication_lang`
--
ALTER TABLE `publication_lang`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `request`
--
ALTER TABLE `request`
  MODIFY `request_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `request_product`
--
ALTER TABLE `request_product`
  MODIFY `request_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `sphere`
--
ALTER TABLE `sphere`
  MODIFY `sphere_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `sphere_lang`
--
ALTER TABLE `sphere_lang`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `user`
--
ALTER TABLE `user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `user_category`
--
ALTER TABLE `user_category`
  MODIFY `user_category_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `block_lang`
--
ALTER TABLE `block_lang`
  ADD CONSTRAINT `fk-block_lang-owner` FOREIGN KEY (`owner_id`) REFERENCES `block` (`block_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `category_lang`
--
ALTER TABLE `category_lang`
  ADD CONSTRAINT `fk-category_lang-owner` FOREIGN KEY (`owner_id`) REFERENCES `category` (`category_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `contact_lang`
--
ALTER TABLE `contact_lang`
  ADD CONSTRAINT `fk-contact_lang-owner` FOREIGN KEY (`owner_id`) REFERENCES `contact` (`contact_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `news_lang`
--
ALTER TABLE `news_lang`
  ADD CONSTRAINT `fk-news_lang-owner` FOREIGN KEY (`owner_id`) REFERENCES `news` (`news_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `page_lang`
--
ALTER TABLE `page_lang`
  ADD CONSTRAINT `fk-page_lang-owner` FOREIGN KEY (`owner_id`) REFERENCES `page` (`page_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `product_category`
--
ALTER TABLE `product_category`
  ADD CONSTRAINT `fk-product_category-category` FOREIGN KEY (`category_id`) REFERENCES `category` (`category_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk-product_category-product` FOREIGN KEY (`product_id`) REFERENCES `product` (`product_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `product_files`
--
ALTER TABLE `product_files`
  ADD CONSTRAINT `fk-product_files-product` FOREIGN KEY (`product_id`) REFERENCES `product` (`product_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `product_relation`
--
ALTER TABLE `product_relation`
  ADD CONSTRAINT `fk-product_relation-product` FOREIGN KEY (`product_id`) REFERENCES `product` (`product_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk-product_relation-relation` FOREIGN KEY (`relation_id`) REFERENCES `product` (`product_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `product_sphere`
--
ALTER TABLE `product_sphere`
  ADD CONSTRAINT `fk-product_sphere-product` FOREIGN KEY (`product_id`) REFERENCES `product` (`product_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk-product_sphere-sphere` FOREIGN KEY (`sphere_id`) REFERENCES `sphere` (`sphere_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `publication_lang`
--
ALTER TABLE `publication_lang`
  ADD CONSTRAINT `fk-publication_lang-owner` FOREIGN KEY (`owner_id`) REFERENCES `publication` (`publication_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `session`
--
ALTER TABLE `session`
  ADD CONSTRAINT `fk-session-user` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `sphere_lang`
--
ALTER TABLE `sphere_lang`
  ADD CONSTRAINT `fk-sphere_lang-owner` FOREIGN KEY (`owner_id`) REFERENCES `sphere` (`sphere_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `user_category`
--
ALTER TABLE `user_category`
  ADD CONSTRAINT `fk-user_category-category` FOREIGN KEY (`category_id`) REFERENCES `category` (`category_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
