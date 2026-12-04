-- ============================================================
--  AppLauncher Dashboard — Skema MySQL
--  Import file ini via aaPanel > Database > phpMyAdmin/Import,
--  atau via SSH: mysql -u USER -p DBNAME < dashboard-schema.sql
-- ============================================================

SET NAMES utf8mb4;
SET time_zone = '+07:00';

-- ── Tabel: admin_users ─────────────────────────────────────
CREATE TABLE IF NOT EXISTS `admin_users` (
  `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username`      VARCHAR(50)  NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `created_at`    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- CATATAN: tabel ini SENGAJA dibiarkan kosong.
-- Buka https://domain-anda.com/setup.php setelah import skema ini
-- untuk membuat akun admin pertama (username + password bebas,
-- disimpan ter-hash dengan aman). Lihat DEPLOY_AAPANEL.md langkah 6.

-- ── Tabel: apps (daftar kartu aplikasi) ─────────────────────
CREATE TABLE IF NOT EXISTS `apps` (
  `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`        VARCHAR(150) NOT NULL,
  `icon_type`   ENUM('emoji','image') NOT NULL DEFAULT 'emoji',
  `icon_value`  VARCHAR(255) NOT NULL DEFAULT '🔗',
  `description` VARCHAR(500) NOT NULL DEFAULT '',
  `url`         VARCHAR(500) NOT NULL,
  `active`      TINYINT(1)   NOT NULL DEFAULT 1,
  `sort_order`  INT          NOT NULL DEFAULT 0,
  `created_at`  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── Tabel: settings (pengaturan tampilan, 1 baris saja) ─────
CREATE TABLE IF NOT EXISTS `settings` (
  `id`            TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `site_title`    VARCHAR(100) NOT NULL DEFAULT 'AppLauncher',
  `site_subtitle` VARCHAR(150) NOT NULL DEFAULT 'Local Dashboard',
  `logo_emoji`    VARCHAR(10)  NOT NULL DEFAULT '⚡',
  `logo_image`    VARCHAR(255) NOT NULL DEFAULT '',
  `favicon_image` VARCHAR(255) NOT NULL DEFAULT '',
  `loading_logo`  VARCHAR(255) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `settings` (`id`, `site_title`, `site_subtitle`, `logo_emoji`)
VALUES (1, 'AppLauncher', 'Local Dashboard', '⚡')
ON DUPLICATE KEY UPDATE `id` = `id`;

-- ── Tabel: telegram_config (1 baris saja) ───────────────────
CREATE TABLE IF NOT EXISTS `telegram_config` (
  `id`               TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `bot_token`        VARCHAR(255) NOT NULL DEFAULT '',
  `chat_id`          VARCHAR(100) NOT NULL DEFAULT '',
  `auto_backup`      TINYINT(1)   NOT NULL DEFAULT 0,
  `auto_backup_hour` VARCHAR(2)   NOT NULL DEFAULT '02',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `telegram_config` (`id`) VALUES (1)
ON DUPLICATE KEY UPDATE `id` = `id`;

-- ── Tabel: system_config (timezone, 1 baris saja) ───────────
CREATE TABLE IF NOT EXISTS `system_config` (
  `id`       TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `timezone` VARCHAR(50) NOT NULL DEFAULT 'Asia/Jakarta',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `system_config` (`id`, `timezone`) VALUES (1, 'Asia/Jakarta')
ON DUPLICATE KEY UPDATE `id` = `id`;
