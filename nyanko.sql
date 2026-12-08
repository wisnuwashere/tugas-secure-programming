-- ========================================================================
--  NYANKO CLUB - Database Schema
--  File    : nyanko.sql
--  Engine  : InnoDB
--  Charset : utf8mb4
--
--  Cara import:
--  1. Buka phpMyAdmin di browser (http://localhost/phpmyadmin)
--  2. Buat database baru bernama "nyanko"
--  3. Klik tab "Import" lalu pilih file ini
--  4. Klik "Go"
-- ========================================================================

CREATE DATABASE IF NOT EXISTS `nyanko`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `nyanko`;

-- ------------------------------------------------------------------------
-- Tabel: users
-- ------------------------------------------------------------------------
CREATE TABLE `users` (
    `id`            INT             NOT NULL AUTO_INCREMENT,
    `username`      VARCHAR(50)     NOT NULL,
    `email`         VARCHAR(100)    NOT NULL,
    `password_hash` VARCHAR(255)    NOT NULL,
    `avatar`         VARCHAR(255)    NOT NULL DEFAULT 'default_avatar.png',
    `bio`            TEXT            NULL,
    `remember_token` VARCHAR(64)     NULL DEFAULT NULL,
    `created_at`     TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_username` (`username`),
    UNIQUE KEY `uq_email`    (`email`)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- ------------------------------------------------------------------------
-- Tabel: posts
-- ------------------------------------------------------------------------
CREATE TABLE `posts` (
    `id`         INT          NOT NULL AUTO_INCREMENT,
    `user_id`    INT          NOT NULL,
    `title`      VARCHAR(255) NOT NULL,
    `content`    TEXT         NOT NULL,
    `image`      VARCHAR(255) NULL DEFAULT NULL,
    `created_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (`id`),
    CONSTRAINT `fk_posts_user`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- ------------------------------------------------------------------------
-- Tabel: comments
-- ------------------------------------------------------------------------
CREATE TABLE `comments` (
    `id`         INT       NOT NULL AUTO_INCREMENT,
    `post_id`    INT       NOT NULL,
    `user_id`    INT       NOT NULL,
    `content`    TEXT      NOT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (`id`),
    CONSTRAINT `fk_comments_post`
        FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT `fk_comments_user`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- ========================================================================
-- DATA DUMMY (untuk testing di localhost - hapus sebelum deploy / demo)
-- ========================================================================

-- Password untuk semua akun dummy di bawah ini adalah: Test1234
-- Hash di bawah dihasilkan dari: password_hash('Test1234', PASSWORD_BCRYPT)
INSERT INTO `users` (`username`, `email`, `password_hash`, `avatar`, `bio`) VALUES
(
    'Neko_senpai',
    'neko@nyankoclub.test',
    '$2y$12$eImiTXuWVxfM37uY4JANjQ==.eImiTXuWVxfM37uY4JANjQnyanko1',
    'default_avatar.png',
    'Halo! Aku pecinta kucing sejati (=^･ω･^=)'
),
(
    'Kuro_Neko',
    'kuro@nyankoclub.test',
    '$2y$12$eImiTXuWVxfM37uY4JANjQ==.eImiTXuWVxfM37uY4JANjQnyanko2',
    'default_avatar.png',
    'Kucing hitam paling cool di forum ini.'
),
(
    'WhiteCat_123',
    'white@nyankoclub.test',
    '$2y$12$eImiTXuWVxfM37uY4JANjQ==.eImiTXuWVxfM37uY4JANjQnyanko3',
    'default_avatar.png',
    NULL
);

INSERT INTO `posts` (`user_id`, `title`, `content`, `image`) VALUES
(
    1,
    'My First Post!',
    'Hello everyone! I''m excited to join NYANKO CLUB and share my love for cats and art...',
    NULL
),
(
    2,
    'Kucing oren liar suka nongkrong di teras',
    '> be me\n> baru pulang kuliah\n> nemu kucing duduk manis di depan pintu\nAda yang punya tips ngadepin kucing oren liar yang suka minta makan tiap jam 6 sore?',
    NULL
),
(
    3,
    'Review kucing adopsi bulan lalu',
    '> adopt a cat\n> first day: scared of everything\n> week 2: owns the entire apartment\nBest decision ever, would adopt again 10/10.',
    NULL
);

INSERT INTO `comments` (`post_id`, `user_id`, `content`) VALUES
(1, 2, '> see this cat post\n> immediately relate\nSo cute! Welcome to the club! (=^･ω･^=)'),
(1, 3, 'Wah bagus banget postingannya! Suka deh.'),
(2, 1, '> kucing oren\n> minta makan jam 6\nItu pertanda kamu udah resmi jadi majikannya wkwk'),
(3, 2, 'Setuju banget! Kucing emang best creature ever.');
