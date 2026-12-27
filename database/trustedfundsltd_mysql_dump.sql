-- TrustedFundsLtd (trustedfundsltd.com) Full MySQL Dump (Schema + Seed Data)
-- Generated cleanly without any API keys or personal tokens.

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
  `joining_bonus` DECIMAL(12,2) NOT NULL DEFAULT 15.00,
  `joining_bonus_enabled` TINYINT(1) NOT NULL DEFAULT 1,
  `investment_commission` TINYINT(1) NOT NULL DEFAULT 1,
  `deposit_commission` TINYINT(1) NOT NULL DEFAULT 0,
  `registration_enabled` TINYINT(1) NOT NULL DEFAULT 1,
  `maintenance_mode` TINYINT(1) NOT NULL DEFAULT 0,
  `payout_days` VARCHAR(80) NOT NULL DEFAULT 'Mon,Tue,Wed,Thu,Fri,Sat,Sun',
  `banner_title` VARCHAR(120) NOT NULL DEFAULT 'Notification',
  `banner_message` TEXT NULL,
  `banner_active` TINYINT(1) NOT NULL DEFAULT 1,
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
  `total_invest` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  `total_deposit` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  `total_interest_balance` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  `identity_verify` TINYINT(1) NOT NULL DEFAULT 0,
  `address_verify` TINYINT(1) NOT NULL DEFAULT 0,
  `status` TINYINT(1) NOT NULL DEFAULT 1,
  `wallet_trc20` VARCHAR(150) DEFAULT '',
  `wallet_btc` VARCHAR(150) DEFAULT '',
  `wallet_eth` VARCHAR(150) DEFAULT '',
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
  `full_address` TEXT NULL,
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

SET FOREIGN_KEY_CHECKS = 1;


SET FOREIGN_KEY_CHECKS = 0;

-- Data for table `settings`
INSERT INTO `settings` (`id`, `site_title`, `site_domain`, `tagline`, `support_email`, `support_phone`, `office_address`, `currency`, `currency_symbol`, `min_transfer`, `max_transfer`, `transfer_charge`, `joining_bonus`, `joining_bonus_enabled`, `investment_commission`, `deposit_commission`, `registration_enabled`, `maintenance_mode`, `payout_days`, `banner_title`, `banner_message`, `banner_active`, `updated_at`) VALUES (1, 'TrustedFundsLtd', 'trustedfundsltd.com', 'Institutional Crypto & Multi-Asset Trading Infrastructure', 'support@trustedfundsltd.com', '+44 20 7946 0821', '30 St Mary Axe, Bishopsgate, London EC3A 8EP, United Kingdom', 'USD', '$', 25, 50000, 0.5, 15, 1, 1, 0, 1, 0, 'Mon,Tue,Wed,Thu,Fri,Sat,Sun', 'Notification', 'Welcome to your TrustedFundsLtd Command Center. All multi-asset settlement desks are operating normally.', 1, '2026-12-27 15:50:17');

-- Data for table `admins`
INSERT INTO `admins` (`id`, `name`, `username`, `email`, `password`, `role`, `status`, `last_login`, `created_at`) VALUES (1, 'Platform Administrator', 'admin', 'admin@trustedfundsltd.com', '$2y$10$27AshW0bEZZAcfiBdnYY8eHUsw68LcasTZLCXx/Dyd2fQ0AqnSQQO', 'superadmin', 1, '2026-12-27 15:50:17', '2026-12-27 15:50:17');

-- Data for table `users`
INSERT INTO `users` (`id`, `firstname`, `lastname`, `username`, `email`, `phone`, `country`, `referral_id`, `balance`, `interest_balance`, `total_invest`, `total_deposit`, `total_interest_balance`, `identity_verify`, `address_verify`, `status`, `wallet_trc20`, `wallet_btc`, `wallet_eth`, `password`, `last_login`, `created_at`, `updated_at`) VALUES (1, 'Elena', 'Mercer', 'elena_m', 'demo@trustedfundsltd.com', '+44 7700 900142', 'United Kingdom', NULL, 4250, 1680.5, 12500, 16750, 3420.5, 2, 2, 1, 'TNa8xDemoWalletTRC20Placeholder99', '', '', '$2y$10$QSH20OA./zKVk7/09i4MfOICSGEQ0hibBqlg3Eg2T8OFwaNWiS3E6', '2026-12-27 15:50:17', '2026-11-12 15:50:17', '2026-12-27 15:50:17');
INSERT INTO `users` (`id`, `firstname`, `lastname`, `username`, `email`, `phone`, `country`, `referral_id`, `balance`, `interest_balance`, `total_invest`, `total_deposit`, `total_interest_balance`, `identity_verify`, `address_verify`, `status`, `wallet_trc20`, `wallet_btc`, `wallet_eth`, `password`, `last_login`, `created_at`, `updated_at`) VALUES (2, 'Marcus', 'Chen', 'marcus_c', 'marcus@example.com', '+1 415 555 0198', 'United States', 1, 1800, 420, 5000, 6800, 910, 2, 0, 1, '', '', '', '$2y$10$QSH20OA./zKVk7/09i4MfOICSGEQ0hibBqlg3Eg2T8OFwaNWiS3E6', '2026-12-25 15:50:17', '2026-11-29 15:50:17', '2026-12-27 15:50:17');
INSERT INTO `users` (`id`, `firstname`, `lastname`, `username`, `email`, `phone`, `country`, `referral_id`, `balance`, `interest_balance`, `total_invest`, `total_deposit`, `total_interest_balance`, `identity_verify`, `address_verify`, `status`, `wallet_trc20`, `wallet_btc`, `wallet_eth`, `password`, `last_login`, `created_at`, `updated_at`) VALUES (3, 'Amara', 'Okafor', 'amara_o', 'amara@example.com', '+44 7700 900419', 'United Kingdom', 2, 640, 95, 2500, 3140, 195, 1, 0, 1, '', '', '', '$2y$10$QSH20OA./zKVk7/09i4MfOICSGEQ0hibBqlg3Eg2T8OFwaNWiS3E6', '2026-12-27 10:50:17', '2026-12-13 15:50:17', '2026-12-27 15:50:17');

-- Data for table `plans`
INSERT INTO `plans` (`id`, `name`, `badge`, `strategy_tag`, `description`, `minimum_amount`, `maximum_amount`, `profit_rate`, `interval_label`, `interval_hours`, `maturity`, `is_capital_back`, `is_lifetime`, `featured`, `status`, `created_at`) VALUES (1, 'Starter Access', 'Entry Tier', 'Spot Crypto', 'Diversified exposure to BTC, ETH, and blue-chip stablecoin liquidity pools with daily settlement tracking.', 250, 2499, 1.15, 'Daily', 24, 20, 1, 0, 0, 1, '2026-12-27 15:50:17');
INSERT INTO `plans` (`id`, `name`, `badge`, `strategy_tag`, `description`, `minimum_amount`, `maximum_amount`, `profit_rate`, `interval_label`, `interval_hours`, `maturity`, `is_capital_back`, `is_lifetime`, `featured`, `status`, `created_at`) VALUES (2, 'Core Momentum', 'Most Popular', 'Multi-Asset', 'Algorithmic momentum allocation spanning major crypto pairs, FX majors, and liquid commodity ETFs.', 2500, 14999, 1.65, 'Daily', 24, 25, 1, 0, 1, 1, '2026-12-27 15:50:17');
INSERT INTO `plans` (`id`, `name`, `badge`, `strategy_tag`, `description`, `minimum_amount`, `maximum_amount`, `profit_rate`, `interval_label`, `interval_hours`, `maturity`, `is_capital_back`, `is_lifetime`, `featured`, `status`, `created_at`) VALUES (3, 'Institutional Pro', 'High Conviction', 'Arbitrage & Perps', 'Cross-venue crypto basis capture and market-neutral delta hedging engineered for consistent cash flow.', 15000, 74999, 2.2, 'Daily', 24, 30, 1, 0, 0, 1, '2026-12-27 15:50:17');
INSERT INTO `plans` (`id`, `name`, `badge`, `strategy_tag`, `description`, `minimum_amount`, `maximum_amount`, `profit_rate`, `interval_label`, `interval_hours`, `maturity`, `is_capital_back`, `is_lifetime`, `featured`, `status`, `created_at`) VALUES (4, 'Apex Vault', 'Private Desk', 'Dedicated Mandate', 'Bespoke multi-asset desk mandate with dedicated relationship coverage, custom reporting, and priority liquidity.', 75000, 500000, 2.85, 'Daily', 24, 40, 1, 0, 0, 1, '2026-12-27 15:50:17');

-- Data for table `gateways`
INSERT INTO `gateways` (`id`, `name`, `code`, `currency`, `network`, `wallet_address`, `min_amount`, `max_amount`, `fixed_charge`, `percent_charge`, `instructions`, `status`) VALUES (1, 'USDT (TRC20)', 'usdt-trc20', 'USDT', 'TRON (TRC20)', 'TXDemoTrustedFundsTRC20TestAddr0001', 50, 250000, 0, 0, 'Send only USDT on the TRON (TRC20) network. Paste your transaction hash below after broadcasting.', 1);
INSERT INTO `gateways` (`id`, `name`, `code`, `currency`, `network`, `wallet_address`, `min_amount`, `max_amount`, `fixed_charge`, `percent_charge`, `instructions`, `status`) VALUES (2, 'USDT (ERC20)', 'usdt-erc20', 'USDT', 'Ethereum (ERC20)', '0xDemoTrustedFundsERC20TestAddr0000000002', 100, 250000, 0, 0, 'Send only USDT on the Ethereum (ERC20) network. Confirmations typically complete within 5 minutes.', 1);
INSERT INTO `gateways` (`id`, `name`, `code`, `currency`, `network`, `wallet_address`, `min_amount`, `max_amount`, `fixed_charge`, `percent_charge`, `instructions`, `status`) VALUES (3, 'Bitcoin (BTC)', 'btc', 'BTC', 'Bitcoin Mainnet', 'bc1qdemotrustedfundsltdtestaddress000003', 100, 500000, 0, 0, 'Send exact USD equivalent in BTC. Deposits are credited after 2 network confirmations.', 1);
INSERT INTO `gateways` (`id`, `name`, `code`, `currency`, `network`, `wallet_address`, `min_amount`, `max_amount`, `fixed_charge`, `percent_charge`, `instructions`, `status`) VALUES (4, 'Ethereum (ETH)', 'eth', 'ETH', 'Ethereum Mainnet', '0xDemoTrustedFundsETHTestAddr000000000004', 100, 500000, 0, 0, 'Native ETH transfers only. Avoid sending unsupported tokens to this address.', 1);
INSERT INTO `gateways` (`id`, `name`, `code`, `currency`, `network`, `wallet_address`, `min_amount`, `max_amount`, `fixed_charge`, `percent_charge`, `instructions`, `status`) VALUES (5, 'Bank Wire (USD/EUR)', 'wire', 'USD', 'SWIFT / SEPA', 'TrustedFundsLtd Client Settlement — Request invoice ref via Support', 1000, 500000, 15, 0, 'Include your account username in the wire reference line for fastest reconciliation.', 1);

-- Data for table `payout_methods`
INSERT INTO `payout_methods` (`id`, `name`, `network`, `min_amount`, `max_amount`, `fixed_charge`, `percent_charge`, `processing_time`, `status`) VALUES (1, 'USDT (TRC20)', 'TRON (TRC20)', 25, 100000, 2, 1, 'Within 1–6 hours', 1);
INSERT INTO `payout_methods` (`id`, `name`, `network`, `min_amount`, `max_amount`, `fixed_charge`, `percent_charge`, `processing_time`, `status`) VALUES (2, 'Bitcoin (BTC)', 'Bitcoin Mainnet', 50, 250000, 3, 1, 'Within 2–12 hours', 1);
INSERT INTO `payout_methods` (`id`, `name`, `network`, `min_amount`, `max_amount`, `fixed_charge`, `percent_charge`, `processing_time`, `status`) VALUES (3, 'Ethereum (ETH)', 'Ethereum Mainnet', 50, 250000, 4, 1, 'Within 2–12 hours', 1);
INSERT INTO `payout_methods` (`id`, `name`, `network`, `min_amount`, `max_amount`, `fixed_charge`, `percent_charge`, `processing_time`, `status`) VALUES (4, 'Bank Wire Transfer', 'SWIFT / SEPA', 250, 250000, 15, 0.5, '1–3 business days', 1);

-- Data for table `referrals`
INSERT INTO `referrals` (`id`, `commission_type`, `level`, `percent`) VALUES (1, 'invest', 1, 5);
INSERT INTO `referrals` (`id`, `commission_type`, `level`, `percent`) VALUES (2, 'invest', 2, 3);
INSERT INTO `referrals` (`id`, `commission_type`, `level`, `percent`) VALUES (3, 'invest', 3, 2);
INSERT INTO `referrals` (`id`, `commission_type`, `level`, `percent`) VALUES (4, 'invest', 4, 1);
INSERT INTO `referrals` (`id`, `commission_type`, `level`, `percent`) VALUES (5, 'invest', 5, 0.5);

-- Data for table `rankings`
INSERT INTO `rankings` (`id`, `rank_name`, `rank_label`, `min_invest`, `min_deposit`, `min_earning`, `bonus_reward`, `description`, `sort_order`, `status`) VALUES (1, 'Tier 1', 'Navigator', 1000, 500, 150, 50, 'Unlocked upon reaching $1,000 in active allocation volume.', 1, 1);
INSERT INTO `rankings` (`id`, `rank_name`, `rank_label`, `min_invest`, `min_deposit`, `min_earning`, `bonus_reward`, `description`, `sort_order`, `status`) VALUES (2, 'Tier 2', 'Strategist', 10000, 2500, 1200, 250, 'Priority desk support and quarterly macro briefings.', 2, 1);
INSERT INTO `rankings` (`id`, `rank_name`, `rank_label`, `min_invest`, `min_deposit`, `min_earning`, `bonus_reward`, `description`, `sort_order`, `status`) VALUES (3, 'Tier 3', 'Vanguard', 25000, 10000, 4500, 750, 'Dedicated account specialist and reduced payout fees.', 3, 1);
INSERT INTO `rankings` (`id`, `rank_name`, `rank_label`, `min_invest`, `min_deposit`, `min_earning`, `bonus_reward`, `description`, `sort_order`, `status`) VALUES (4, 'Tier 4', 'Executive', 75000, 25000, 15000, 2000, 'Access to institutional liquidity windows and custom mandates.', 4, 1);
INSERT INTO `rankings` (`id`, `rank_name`, `rank_label`, `min_invest`, `min_deposit`, `min_earning`, `bonus_reward`, `description`, `sort_order`, `status`) VALUES (5, 'Tier 5', 'Apex Partner', 200000, 75000, 45000, 5000, 'Private desk governance, bespoke reporting, and global summit invites.', 5, 1);

-- Data for table `investments`
INSERT INTO `investments` (`id`, `user_id`, `plan_id`, `amount`, `profit_rate`, `profit_per_cycle`, `interval_label`, `interval_hours`, `maturity`, `cycles_completed`, `is_lifetime`, `capital_back`, `status`, `trx_id`, `last_payout_at`, `next_payout_at`, `created_at`, `updated_at`) VALUES (1, 1, 2, 10000, 1.65, 165, 'Daily', 24, 25, 12, 0, 1, 1, 'TFLINV9A82C1', '2026-12-26 15:50:17', '2026-12-27 14:50:17', '2026-12-15 15:50:17', '2026-12-27 15:50:17');
INSERT INTO `investments` (`id`, `user_id`, `plan_id`, `amount`, `profit_rate`, `profit_per_cycle`, `interval_label`, `interval_hours`, `maturity`, `cycles_completed`, `is_lifetime`, `capital_back`, `status`, `trx_id`, `last_payout_at`, `next_payout_at`, `created_at`, `updated_at`) VALUES (2, 1, 1, 2500, 1.15, 28.75, 'Daily', 24, 20, 7, 0, 1, 1, 'TFLINV4D10B7', '2026-12-26 15:50:17', '2026-12-28 03:50:17', '2026-12-20 15:50:17', '2026-12-27 15:50:17');
INSERT INTO `investments` (`id`, `user_id`, `plan_id`, `amount`, `profit_rate`, `profit_per_cycle`, `interval_label`, `interval_hours`, `maturity`, `cycles_completed`, `is_lifetime`, `capital_back`, `status`, `trx_id`, `last_payout_at`, `next_payout_at`, `created_at`, `updated_at`) VALUES (3, 2, 2, 5000, 1.65, 82.5, 'Daily', 24, 25, 8, 0, 1, 1, 'TFLINV7E21F4', '2026-12-26 15:50:17', '2026-12-27 20:50:17', '2026-12-19 15:50:17', '2026-12-27 15:50:17');

-- Data for table `funds`
INSERT INTO `funds` (`id`, `user_id`, `gateway_id`, `amount`, `charge`, `final_amount`, `proof_note`, `feedback`, `trx_id`, `status`, `created_at`, `updated_at`) VALUES (1, 1, 1, 10000, 0, 10000, 'TXID: 8f9a...c41b (USDT TRC20)', 'Confirmed on-chain', 'TFLDEP77A102', 2, '2026-12-14 15:50:17', '2026-12-14 15:50:17');
INSERT INTO `funds` (`id`, `user_id`, `gateway_id`, `amount`, `charge`, `final_amount`, `proof_note`, `feedback`, `trx_id`, `status`, `created_at`, `updated_at`) VALUES (2, 1, 3, 6750, 0, 6750, 'TXID: 3d2e...a891 (BTC)', 'Verified 3 confirmations', 'TFLDEP77A198', 2, '2026-12-19 15:50:17', '2026-12-19 15:50:17');
INSERT INTO `funds` (`id`, `user_id`, `gateway_id`, `amount`, `charge`, `final_amount`, `proof_note`, `feedback`, `trx_id`, `status`, `created_at`, `updated_at`) VALUES (3, 2, 1, 1800, 0, 1800, 'TXID: 551c...e902 (USDT TRC20)', '', 'TFLDEP88B204', 1, '2026-12-27 09:50:17', '2026-12-27 15:50:17');

-- Data for table `payout_logs`
INSERT INTO `payout_logs` (`id`, `user_id`, `method_id`, `wallet_type`, `destination`, `amount`, `charge`, `net_amount`, `feedback`, `trx_id`, `status`, `created_at`, `updated_at`) VALUES (1, 1, 1, 'yield', 'TNa8xDemoWalletTRC20Placeholder99', 850, 10.5, 839.5, 'Dispatched via TRON settlement desk', 'TFLPAY3319A', 2, '2026-12-23 15:50:17', '2026-12-23 15:50:17');
INSERT INTO `payout_logs` (`id`, `user_id`, `method_id`, `wallet_type`, `destination`, `amount`, `charge`, `net_amount`, `feedback`, `trx_id`, `status`, `created_at`, `updated_at`) VALUES (2, 2, 2, 'yield', 'bc1qmarcusdemoexampleaddress0009', 350, 6.5, 343.5, '', 'TFLPAY4490B', 1, '2026-12-27 13:50:17', '2026-12-27 15:50:17');

-- Data for table `transactions`
INSERT INTO `transactions` (`id`, `user_id`, `amount`, `charge`, `final_balance`, `trx_type`, `balance_type`, `remarks`, `trx_id`, `created_at`) VALUES (1, 1, 10000, 0, 14250, '+', 'deposit', 'Deposit approved via USDT (TRC20)', 'TFLDEP77A102', '2026-12-14 15:50:17');
INSERT INTO `transactions` (`id`, `user_id`, `amount`, `charge`, `final_balance`, `trx_type`, `balance_type`, `remarks`, `trx_id`, `created_at`) VALUES (2, 1, 10000, 0, 4250, '-', 'deposit', 'Allocated to Core Momentum strategy', 'TFLINV9A82C1', '2026-12-15 15:50:17');
INSERT INTO `transactions` (`id`, `user_id`, `amount`, `charge`, `final_balance`, `trx_type`, `balance_type`, `remarks`, `trx_id`, `created_at`) VALUES (3, 1, 165, 0, 1515.5, '+', 'yield', 'Cycle 11 yield payout from Core Momentum', 'TFLCYC1011A', '2026-12-25 15:50:17');
INSERT INTO `transactions` (`id`, `user_id`, `amount`, `charge`, `final_balance`, `trx_type`, `balance_type`, `remarks`, `trx_id`, `created_at`) VALUES (4, 1, 165, 0, 1680.5, '+', 'yield', 'Cycle 12 yield payout from Core Momentum', 'TFLCYC1012A', '2026-12-26 15:50:17');
INSERT INTO `transactions` (`id`, `user_id`, `amount`, `charge`, `final_balance`, `trx_type`, `balance_type`, `remarks`, `trx_id`, `created_at`) VALUES (5, 1, 250, 0, 1930.5, '+', 'yield', 'Level 1 referral bonus (5%) from marcus_c', 'TFLREF8821A', '2026-12-19 15:50:17');
INSERT INTO `transactions` (`id`, `user_id`, `amount`, `charge`, `final_balance`, `trx_type`, `balance_type`, `remarks`, `trx_id`, `created_at`) VALUES (6, 1, 850, 10.5, 1680.5, '-', 'yield', 'Withdrawal approved via USDT (TRC20)', 'TFLPAY3319A', '2026-12-23 15:50:17');

-- Data for table `kycs`
INSERT INTO `kycs` (`id`, `user_id`, `kyc_type`, `document_type`, `document_number`, `full_address`, `notes`, `status`, `feedback`, `created_at`, `updated_at`) VALUES (1, 3, 'identity', 'Passport', 'P-UK-4829104', '14 Canary Wharf, London E14 5AB', 'Submitted high-resolution passport bio page for tier verification.', 1, '', '2026-12-26 15:50:17', '2026-12-27 15:50:17');

-- Data for table `tickets`
INSERT INTO `tickets` (`id`, `user_id`, `ticket_code`, `subject`, `priority`, `status`, `last_reply`, `created_at`) VALUES (1, 1, 'TKT-20418', 'Question about Core Momentum rollover schedule', 'Normal', 0, '2026-12-27 12:50:17', '2026-12-27 12:50:17');

-- Data for table `ticket_messages`
INSERT INTO `ticket_messages` (`id`, `ticket_id`, `sender_type`, `sender_name`, `message`, `created_at`) VALUES (1, 1, 'user', 'Elena Mercer', 'Hello team, when my current Core Momentum cycle completes, can I automatically roll the returned principal into Institutional Pro?', '2026-12-27 12:50:17');

-- Data for table `faqs`
INSERT INTO `faqs` (`id`, `category`, `question`, `answer`, `sort_order`) VALUES (1, 'Getting Started', 'How does TrustedFundsLtd allocate across crypto and multi-asset markets?', 'TrustedFundsLtd operates disciplined trading mandates spanning spot digital assets, perpetual futures basis capture, FX majors, and liquid commodities. Clients choose a structured strategy tier matching their capital horizon and risk tolerance.', 1);
INSERT INTO `faqs` (`id`, `category`, `question`, `answer`, `sort_order`) VALUES (2, 'Deposits & Funding', 'Which deposit methods and networks are supported?', 'You can fund your account using USDT (TRC20), USDT (ERC20), Bitcoin (BTC), Ethereum (ETH), or institutional Bank Wire (SWIFT/SEPA). Always double-check the selected blockchain network before broadcasting a transfer.', 2);
INSERT INTO `faqs` (`id`, `category`, `question`, `answer`, `sort_order`) VALUES (3, 'Returns & Payouts', 'How are daily yields credited and withdrawn?', 'Accrued yields are credited directly to your Yield Wallet at the end of each cycle based on your active strategy schedule. You may withdraw available Yield Wallet balances at any time, subject to method minimums and verification status.', 3);
INSERT INTO `faqs` (`id`, `category`, `question`, `answer`, `sort_order`) VALUES (4, 'Security & Custody', 'How are client accounts and credentials protected?', 'Every session uses hardened CSRF validation, bcrypt password hashing, strict prepared queries, and manual treasury approval controls for withdrawals. Optional identity verification (KYC) adds an extra safeguard for high-volume mandates.', 4);
INSERT INTO `faqs` (`id`, `category`, `question`, `answer`, `sort_order`) VALUES (5, 'Affiliate Program', 'How does the 5-level partner commission program work?', 'Share your unique referral link from the dashboard. Whenever a referred partner allocates to a strategy, you earn tiered commissions across up to five levels: 5%, 3%, 2%, 1%, and 0.5% paid straight to your Yield Wallet.', 5);
INSERT INTO `faqs` (`id`, `category`, `question`, `answer`, `sort_order`) VALUES (6, 'Risk Disclosure', 'Are digital asset and multi-asset strategies risk-free?', 'No. Trading cryptocurrencies, derivatives, foreign exchange, and commodities involves market risk and potential loss of capital. Historical performance and projected calculators are illustrative only and do not guarantee future results.', 6);

SET FOREIGN_KEY_CHECKS = 1;
