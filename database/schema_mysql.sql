-- TrustedFundsLtd (trustedfundsltd.com) — MySQL / MariaDB Schema
-- Ready for cPanel / phpMyAdmin deployment.
-- Overhauled from legacy MatrixCI Laravel schema into clean normalized tables.

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE IF NOT EXISTS `settings` (
  `id` INT UNSIGNED NOT NULL PRIMARY KEY,
  `site_title` VARCHAR(120) NOT NULL,
  `site_domain` VARCHAR(120) NOT NULL,
  `tagline` VARCHAR(255) NOT NULL,
  `support_email` VARCHAR(150) NOT NULL,
  `support_phone` VARCHAR(60) DEFAULT '',
  `office_address` VARCHAR(255) DEFAULT '',
  `currency` VARCHAR(10) NOT NULL DEFAULT 'USD',
  `currency_symbol` VARCHAR(8) NOT NULL DEFAULT '$',
  `min_transfer` DECIMAL(12,2) NOT NULL DEFAULT 25.00,
  `max_transfer` DECIMAL(12,2) NOT NULL DEFAULT 50000.00,
  `transfer_charge` DECIMAL(8,2) NOT NULL DEFAULT 0.50,
  `joining_bonus` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `joining_bonus_enabled` TINYINT(1) NOT NULL DEFAULT 0,
  `investment_commission` TINYINT(1) NOT NULL DEFAULT 1,
  `deposit_commission` TINYINT(1) NOT NULL DEFAULT 0,
  `registration_enabled` TINYINT(1) NOT NULL DEFAULT 1,
  `maintenance_mode` TINYINT(1) NOT NULL DEFAULT 0,
  `payout_days` VARCHAR(80) NOT NULL DEFAULT 'Mon,Tue,Wed,Thu,Fri,Sat,Sun',
  `banner_title` VARCHAR(120) NOT NULL DEFAULT 'Notification',
  `banner_message` TEXT NULL,
  `banner_active` TINYINT(1) NOT NULL DEFAULT 1,
  `default_lang` VARCHAR(10) NOT NULL DEFAULT 'auto',
  `updated_at` DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `email_logs` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNSIGNED NULL,
  `recipient_email` VARCHAR(150) NOT NULL,
  `recipient_name` VARCHAR(120) NOT NULL,
  `subject` VARCHAR(255) NOT NULL,
  `body_html` LONGTEXT NOT NULL,
  `status` VARCHAR(60) NOT NULL DEFAULT 'Logged (Local Preview)',
  `created_at` DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `admins` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(120) NOT NULL,
  `username` VARCHAR(60) NOT NULL UNIQUE,
  `email` VARCHAR(150) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` VARCHAR(40) NOT NULL DEFAULT 'superadmin',
  `status` TINYINT(1) NOT NULL DEFAULT 1,
  `last_login` DATETIME NULL,
  `created_at` DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `users` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `firstname` VARCHAR(80) NOT NULL,
  `lastname` VARCHAR(80) NOT NULL,
  `username` VARCHAR(60) NOT NULL UNIQUE,
  `email` VARCHAR(150) NOT NULL UNIQUE,
  `phone` VARCHAR(40) DEFAULT '',
  `country` VARCHAR(80) DEFAULT 'United States',
  `referral_id` INT UNSIGNED NULL,
  `balance` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  `interest_balance` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  `referral_balance` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  `total_invest` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  `total_deposit` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  `total_interest_balance` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  `identity_verify` TINYINT(1) NOT NULL DEFAULT 0,
  `address_verify` TINYINT(1) NOT NULL DEFAULT 0,
  `status` TINYINT(1) NOT NULL DEFAULT 1,
  `wallet_trc20` VARCHAR(150) DEFAULT '',
  `wallet_btc` VARCHAR(150) DEFAULT '',
  `wallet_eth` VARCHAR(150) DEFAULT '',
  `two_fa` TINYINT(1) NOT NULL DEFAULT 0,
  `two_fa_secret` VARCHAR(64) DEFAULT '',
  `preferred_lang` VARCHAR(10) NOT NULL DEFAULT '',
  `password` VARCHAR(255) NOT NULL,
  `last_login` DATETIME NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  INDEX `idx_users_referral` (`referral_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `plans` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `badge` VARCHAR(60) DEFAULT '',
  `strategy_tag` VARCHAR(60) DEFAULT 'Multi-Asset',
  `description` TEXT NULL,
  `minimum_amount` DECIMAL(14,2) NOT NULL DEFAULT 100.00,
  `maximum_amount` DECIMAL(14,2) NOT NULL DEFAULT 50000.00,
  `profit_rate` DECIMAL(8,2) NOT NULL DEFAULT 1.00,
  `interval_label` VARCHAR(40) NOT NULL DEFAULT 'Daily',
  `interval_hours` INT NOT NULL DEFAULT 24,
  `maturity` INT NOT NULL DEFAULT 20,
  `is_capital_back` TINYINT(1) NOT NULL DEFAULT 1,
  `is_lifetime` TINYINT(1) NOT NULL DEFAULT 0,
  `featured` TINYINT(1) NOT NULL DEFAULT 0,
  `status` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `investments` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNSIGNED NOT NULL,
  `plan_id` INT UNSIGNED NOT NULL,
  `amount` DECIMAL(14,2) NOT NULL,
  `profit_rate` DECIMAL(8,2) NOT NULL,
  `profit_per_cycle` DECIMAL(14,2) NOT NULL,
  `interval_label` VARCHAR(40) NOT NULL,
  `interval_hours` INT NOT NULL,
  `maturity` INT NOT NULL,
  `cycles_completed` INT NOT NULL DEFAULT 0,
  `is_lifetime` TINYINT(1) NOT NULL DEFAULT 0,
  `capital_back` TINYINT(1) NOT NULL DEFAULT 1,
  `status` TINYINT(1) NOT NULL DEFAULT 1,
  `trx_id` VARCHAR(40) NOT NULL,
  `last_payout_at` DATETIME NULL,
  `next_payout_at` DATETIME NOT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`),
  FOREIGN KEY (`plan_id`) REFERENCES `plans`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `gateways` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(80) NOT NULL,
  `code` VARCHAR(50) NOT NULL UNIQUE,
  `currency` VARCHAR(16) NOT NULL,
  `network` VARCHAR(80) DEFAULT '',
  `wallet_address` VARCHAR(255) NOT NULL,
  `min_amount` DECIMAL(14,2) NOT NULL DEFAULT 50.00,
  `max_amount` DECIMAL(14,2) NOT NULL DEFAULT 250000.00,
  `fixed_charge` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `percent_charge` DECIMAL(6,2) NOT NULL DEFAULT 0.00,
  `instructions` TEXT NULL,
  `status` TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `funds` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNSIGNED NOT NULL,
  `gateway_id` INT UNSIGNED NOT NULL,
  `amount` DECIMAL(14,2) NOT NULL,
  `charge` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `final_amount` DECIMAL(14,2) NOT NULL,
  `proof_note` TEXT NULL,
  `proof_image` MEDIUMTEXT NULL,
  `proof_image_mime` VARCHAR(64) DEFAULT '',
  `feedback` TEXT NULL,
  `trx_id` VARCHAR(40) NOT NULL,
  `status` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`),
  FOREIGN KEY (`gateway_id`) REFERENCES `gateways`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `payout_methods` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(80) NOT NULL,
  `network` VARCHAR(80) DEFAULT '',
  `min_amount` DECIMAL(14,2) NOT NULL DEFAULT 25.00,
  `max_amount` DECIMAL(14,2) NOT NULL DEFAULT 100000.00,
  `fixed_charge` DECIMAL(10,2) NOT NULL DEFAULT 2.00,
  `percent_charge` DECIMAL(6,2) NOT NULL DEFAULT 1.00,
  `processing_time` VARCHAR(80) DEFAULT 'Within 2-12 hours',
  `status` TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `payout_logs` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNSIGNED NOT NULL,
  `method_id` INT UNSIGNED NOT NULL,
  `wallet_type` VARCHAR(20) NOT NULL DEFAULT 'yield',
  `destination` VARCHAR(255) NOT NULL,
  `amount` DECIMAL(14,2) NOT NULL,
  `charge` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `net_amount` DECIMAL(14,2) NOT NULL,
  `feedback` TEXT NULL,
  `trx_id` VARCHAR(40) NOT NULL,
  `status` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`),
  FOREIGN KEY (`method_id`) REFERENCES `payout_methods`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `money_transfers` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `sender_id` INT UNSIGNED NOT NULL,
  `receiver_id` INT UNSIGNED NOT NULL,
  `amount` DECIMAL(14,2) NOT NULL,
  `charge` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `trx_id` VARCHAR(40) NOT NULL,
  `created_at` DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `transactions` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNSIGNED NOT NULL,
  `amount` DECIMAL(14,2) NOT NULL,
  `charge` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `final_balance` DECIMAL(14,2) NOT NULL,
  `trx_type` VARCHAR(4) NOT NULL,
  `balance_type` VARCHAR(20) NOT NULL,
  `remarks` VARCHAR(255) NOT NULL,
  `trx_id` VARCHAR(40) NOT NULL,
  `created_at` DATETIME NULL,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `referrals` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `commission_type` VARCHAR(30) NOT NULL DEFAULT 'invest',
  `level` INT NOT NULL,
  `percent` DECIMAL(6,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `referral_bonuses` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `from_user_id` INT UNSIGNED NOT NULL,
  `to_user_id` INT UNSIGNED NOT NULL,
  `level` INT NOT NULL,
  `amount` DECIMAL(14,2) NOT NULL,
  `main_balance` DECIMAL(14,2) NOT NULL,
  `trx_id` VARCHAR(40) NOT NULL,
  `type` VARCHAR(30) NOT NULL,
  `remarks` VARCHAR(255) NOT NULL,
  `created_at` DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `rankings` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `rank_name` VARCHAR(60) NOT NULL,
  `rank_label` VARCHAR(80) NOT NULL,
  `min_invest` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  `min_deposit` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  `min_earning` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  `bonus_reward` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  `description` TEXT NULL,
  `sort_order` INT NOT NULL DEFAULT 1,
  `status` TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `kycs` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNSIGNED NOT NULL,
  `kyc_type` VARCHAR(30) NOT NULL,
  `document_type` VARCHAR(60) NOT NULL,
  `document_number` VARCHAR(100) NOT NULL,
  `phone` VARCHAR(40) DEFAULT '',
  `full_address` TEXT NULL,
  `photo_data` MEDIUMTEXT NULL,
  `photo_mime` VARCHAR(64) DEFAULT '',
  `notes` TEXT NULL,
  `status` TINYINT(1) NOT NULL DEFAULT 1,
  `feedback` TEXT NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tickets` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNSIGNED NOT NULL,
  `ticket_code` VARCHAR(30) NOT NULL UNIQUE,
  `subject` VARCHAR(200) NOT NULL,
  `priority` VARCHAR(20) NOT NULL DEFAULT 'Normal',
  `status` TINYINT(1) NOT NULL DEFAULT 0,
  `last_reply` DATETIME NULL,
  `created_at` DATETIME NULL,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `ticket_messages` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `ticket_id` INT UNSIGNED NOT NULL,
  `sender_type` VARCHAR(16) NOT NULL,
  `sender_name` VARCHAR(120) NOT NULL,
  `message` TEXT NOT NULL,
  `created_at` DATETIME NULL,
  FOREIGN KEY (`ticket_id`) REFERENCES `tickets`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `subject` VARCHAR(200) NOT NULL,
  `message` TEXT NOT NULL,
  `created_at` DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `subscribers` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `email` VARCHAR(150) NOT NULL UNIQUE,
  `created_at` DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `faqs` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `category` VARCHAR(60) NOT NULL DEFAULT 'General',
  `question` VARCHAR(255) NOT NULL,
  `answer` TEXT NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `blogs` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(220) NOT NULL,
  `slug` VARCHAR(220) NOT NULL,
  `category` VARCHAR(80) NOT NULL DEFAULT 'Market Insights',
  `image` VARCHAR(255) DEFAULT '/assets/img/how-it-works.jpg',
  `excerpt` TEXT NOT NULL,
  `body` LONGTEXT NOT NULL,
  `status` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `password_resets` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `email` VARCHAR(150) NOT NULL,
  `token` VARCHAR(120) NOT NULL,
  `created_at` DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `inbound_emails` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `resend_email_id` VARCHAR(120) DEFAULT '',
  `from_email` VARCHAR(180) NOT NULL,
  `from_name` VARCHAR(150) DEFAULT '',
  `to_email` VARCHAR(180) NOT NULL,
  `subject` VARCHAR(255) NOT NULL,
  `body_text` LONGTEXT NULL,
  `body_html` LONGTEXT NULL,
  `is_read` TINYINT(1) NOT NULL DEFAULT 0,
  `received_at` DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
