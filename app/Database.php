<?php
declare(strict_types=1);

namespace App;

use PDO;
use PDOException;

final class Database
{
    private static ?PDO $pdo = null;

    public static function connection(): PDO
    {
        if (self::$pdo !== null) {
            return self::$pdo;
        }

        $config = require __DIR__ . '/../config/config.php';
        $db = $config['db'];

        try {
            if ($db['driver'] === 'mysql') {
                $m = $db['mysql'];
                $dsn = sprintf(
                    'mysql:host=%s;port=%s;dbname=%s;charset=%s',
                    $m['host'],
                    $m['port'],
                    $m['database'],
                    $m['charset']
                );
                self::$pdo = new PDO($dsn, $m['username'], $m['password'], [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]);
                $hasSettings = self::$pdo->query("SHOW TABLES LIKE 'settings'")->fetchColumn();
                if (!$hasSettings) {
                    $mysqlSchema = file_get_contents(__DIR__ . '/../database/schema_mysql.sql');
                    if ($mysqlSchema !== false) {
                        $stmts = array_filter(array_map('trim', preg_split('/;\s*[\r\n]+/', $mysqlSchema)));
                        foreach ($stmts as $stmtSql) {
                            if ($stmtSql !== '' && !str_starts_with($stmtSql, '--')) {
                                self::$pdo->exec($stmtSql);
                            }
                        }
                    }
                    require_once __DIR__ . '/Seeder.php';
                    Seeder::seedData(self::$pdo);
                } else {
                    self::ensureMySqlUpgrades(self::$pdo);
                    self::syncLegacyDemoPasswords(self::$pdo);
                }
            } else {
                $dir = dirname($db['sqlite_path']);
                if (!is_dir($dir)) {
                    mkdir($dir, 0775, true);
                }
                $isNew = !file_exists($db['sqlite_path']) || filesize($db['sqlite_path']) === 0;
                self::$pdo = new PDO('sqlite:' . $db['sqlite_path'], null, null, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]);
                self::$pdo->exec('PRAGMA foreign_keys = ON');
                self::$pdo->exec('PRAGMA journal_mode = WAL');
                if ($isNew) {
                    require_once __DIR__ . '/Seeder.php';
                    Seeder::migrateAndSeed(self::$pdo);
                } else {
                    self::ensureUpgrades(self::$pdo);
                    self::syncLegacyDemoPasswords(self::$pdo);
                }
            }
        } catch (PDOException $e) {
            error_log('TrustedFundsLtd DB Error: ' . $e->getMessage());
            http_response_code(500);
            echo 'Database connection error. Please check your configuration.';
            if (($config['env'] ?? 'local') === 'local') {
                echo '<pre>' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</pre>';
            }
            exit;
        }

        return self::$pdo;
    }

    private static function ensureMySqlUpgrades(PDO $pdo): void
    {
        $pdo->exec(<<<SQL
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL);
        $pdo->exec(<<<SQL
CREATE TABLE IF NOT EXISTS `password_resets` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `email` VARCHAR(150) NOT NULL,
  `token` VARCHAR(120) NOT NULL,
  `created_at` DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL);
        $pdo->exec(<<<SQL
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL);
        $uCols = array_column($pdo->query("SHOW COLUMNS FROM users")->fetchAll(), 'Field');
        if (!in_array('two_fa', $uCols, true)) {
            $pdo->exec("ALTER TABLE users ADD COLUMN two_fa TINYINT(1) NOT NULL DEFAULT 0");
        }
        if (!in_array('two_fa_secret', $uCols, true)) {
            $pdo->exec("ALTER TABLE users ADD COLUMN two_fa_secret VARCHAR(64) DEFAULT ''");
        }
        if (!in_array('referral_balance', $uCols, true)) {
            $pdo->exec("ALTER TABLE users ADD COLUMN referral_balance DECIMAL(14,2) NOT NULL DEFAULT 0.00");
        }
        if (!in_array('preferred_lang', $uCols, true)) {
            $pdo->exec("ALTER TABLE users ADD COLUMN preferred_lang VARCHAR(10) NOT NULL DEFAULT ''");
        }
        $sCols = array_column($pdo->query("SHOW COLUMNS FROM settings")->fetchAll(), 'Field');
        if (!in_array('default_lang', $sCols, true)) {
            $pdo->exec("ALTER TABLE settings ADD COLUMN default_lang VARCHAR(10) NOT NULL DEFAULT 'auto'");
        }
        $fCols = array_column($pdo->query("SHOW COLUMNS FROM funds")->fetchAll(), 'Field');
        if (!in_array('proof_image', $fCols, true)) {
            $pdo->exec("ALTER TABLE funds ADD COLUMN proof_image MEDIUMTEXT NULL");
        }
        if (!in_array('proof_image_mime', $fCols, true)) {
            $pdo->exec("ALTER TABLE funds ADD COLUMN proof_image_mime VARCHAR(64) DEFAULT ''");
        }
        $kCols = array_column($pdo->query("SHOW COLUMNS FROM kycs")->fetchAll(), 'Field');
        if (!in_array('phone', $kCols, true)) {
            $pdo->exec("ALTER TABLE kycs ADD COLUMN phone VARCHAR(40) DEFAULT ''");
        }
        if (!in_array('photo_data', $kCols, true)) {
            $pdo->exec("ALTER TABLE kycs ADD COLUMN photo_data MEDIUMTEXT NULL");
        }
        if (!in_array('photo_mime', $kCols, true)) {
            $pdo->exec("ALTER TABLE kycs ADD COLUMN photo_mime VARCHAR(64) DEFAULT ''");
        }
        self::seedBlogsIfEmpty($pdo);
        self::syncCompanySpecs($pdo);
    }

    private static function syncCompanySpecs(PDO $pdo): void
    {
        // Ensure phone number is updated to +1 (938) 321-7599
        $pdo->prepare("UPDATE settings SET support_phone = ? WHERE id = 1 AND support_phone != ?")
            ->execute(['+1 (938) 321-7599', '+1 (938) 321-7599']);

        // Disable default $15 joining bonus so new accounts start at $0.00
        $pdo->exec("UPDATE settings SET joining_bonus = 0.00, joining_bonus_enabled = 0 WHERE id = 1 AND joining_bonus = 15.00 AND joining_bonus_enabled = 1");

        // Ensure deposit referral commissions are enabled on existing databases
        $pdo->exec("UPDATE settings SET deposit_commission = 1 WHERE id = 1 AND deposit_commission = 0");

        // Idempotent backfill for approved deposits missing their Level 1 referral bonus
        try {
            $level1Pct = (float) ($pdo->query("SELECT percent FROM referrals WHERE level = 1 ORDER BY CASE WHEN commission_type = 'deposit' THEN 0 ELSE 1 END LIMIT 1")->fetchColumn() ?: 10.0);
            if ($level1Pct > 0) {
                $missing = $pdo->query("
                    SELECT f.id AS fund_id, f.user_id, f.amount, f.trx_id, u.username, u.referral_id
                    FROM funds f
                    JOIN users u ON u.id = f.user_id
                    WHERE f.status = 2 AND u.referral_id IS NOT NULL AND u.referral_id > 0
                ")->fetchAll(\PDO::FETCH_ASSOC);
                foreach ($missing as $row) {
                    $depTrx = (string) $row['trx_id'];
                    $stmtChk = $pdo->prepare('SELECT COUNT(*) FROM referral_bonuses WHERE from_user_id = ? AND remarks LIKE ?');
                    $stmtChk->execute([(int) $row['user_id'], '%' . $depTrx . '%']);
                    if ((int) $stmtChk->fetchColumn() > 0) {
                        continue;
                    }
                    $stmtUp = $pdo->prepare('SELECT * FROM users WHERE id = ?');
                    $stmtUp->execute([(int) $row['referral_id']]);
                    $upline = $stmtUp->fetch(\PDO::FETCH_ASSOC);
                    if (!$upline) {
                        continue;
                    }
                    $bonus = round(((float) $row['amount'] * $level1Pct) / 100, 2);
                    if ($bonus <= 0) {
                        continue;
                    }
                    $now = date('Y-m-d H:i:s');
                    $newRefBal = round((float) ($upline['referral_balance'] ?? 0) + $bonus, 2);
                    $newTotalEarn = round((float) ($upline['total_interest_balance'] ?? 0) + $bonus, 2);
                    $pdo->prepare('UPDATE users SET referral_balance = ?, total_interest_balance = ?, updated_at = ? WHERE id = ?')
                        ->execute([$newRefBal, $newTotalEarn, $now, (int) $upline['id']]);
                    $refTrx = 'TFLREF' . strtoupper(substr(md5($depTrx . '-' . $upline['id']), 0, 8));
                    $remark = sprintf('Referral bonus (%.2f%%) from @%s (%s)', $level1Pct, $row['username'], $depTrx);
                    $pdo->prepare('INSERT INTO transactions (user_id, amount, charge, final_balance, trx_type, balance_type, remarks, trx_id, created_at) VALUES (?, ?, 0, ?, ?, ?, ?, ?, ?)')
                        ->execute([(int) $upline['id'], $bonus, $newRefBal, '+', 'referral', $remark, $refTrx, $now]);
                    $pdo->prepare('INSERT INTO referral_bonuses (from_user_id, to_user_id, level, amount, main_balance, trx_id, type, remarks, created_at) VALUES (?, ?, 1, ?, ?, ?, ?, ?, ?)')
                        ->execute([(int) $row['user_id'], (int) $upline['id'], $bonus, $newRefBal, $refTrx, 'deposit', $remark, $now]);
                }
            }
        } catch (\Throwable) {
            // Skip silently if tables are not yet initialized
        }

        // Migrate legacy plan names to clear crypto & stock index names in-place
        $renames = [
            'Beginner Plan' => [
                'name' => 'Bitcoin Spot Core',
                'badge' => 'Crypto',
                'strategy_tag' => 'BTC · Digital Assets',
                'description' => 'Direct Bitcoin (BTC) market allocation delivering 2.5% daily returns over a 12-day cycle.',
            ],
            'Agriculture Plan' => [
                'name' => 'Ethereum & DeFi Yield',
                'badge' => 'Popular',
                'strategy_tag' => 'ETH · Digital Assets',
                'description' => 'Ethereum (ETH) and decentralized liquidity allocation delivering 2.7% daily returns over 28 days.',
            ],
            'Real Estate Plan' => [
                'name' => 'S&P 500 Tech Equity',
                'badge' => 'Most Popular',
                'strategy_tag' => 'SPX · Global Stocks',
                'description' => 'Large-cap U.S. technology and S&P 500 equity portfolio targeting 8.6% daily returns across 30 days.',
            ],
            'Gold Plan' => [
                'name' => 'Gold & Commodities Index',
                'badge' => 'Precious Metals',
                'strategy_tag' => 'XAU · Commodities',
                'description' => 'Physical gold bullion and macro commodities portfolio delivering 10.5% daily returns over 31 days.',
            ],
            'Savings Plan' => [
                'name' => 'NASDAQ Blue-Chip Reserve',
                'badge' => 'Flagship',
                'strategy_tag' => 'NDX · Global Equities',
                'description' => 'Long-term blue-chip NASDAQ & multi-asset equity reserve engineered for 15.5% daily returns over 90 days.',
            ],
        ];
        $stmtRename = $pdo->prepare('UPDATE plans SET name = ?, badge = ?, strategy_tag = ?, description = ? WHERE name = ?');
        foreach ($renames as $oldName => $spec) {
            $stmtRename->execute([$spec['name'], $spec['badge'], $spec['strategy_tag'], $spec['description'], $oldName]);
        }

        // Ensure the 5 core crypto & stock plans exist on fresh databases
        $hasCore = (int) $pdo->query("SELECT COUNT(*) FROM plans WHERE name = 'Bitcoin Spot Core'")->fetchColumn();
        if ($hasCore === 0) {
            $pdo->exec("UPDATE plans SET status = 0 WHERE name IN ('Starter Access', 'Core Momentum', 'Institutional Pro', 'Apex Vault')");
            $now = date('Y-m-d H:i:s');
            $plans = [
                ['Bitcoin Spot Core', 'Crypto', 'BTC · Digital Assets', 'Direct Bitcoin (BTC) market allocation delivering 2.5% daily returns over a 12-day cycle.', 100, 600, 2.50, 'Daily', 24, 12, 1, 0, 0],
                ['Ethereum & DeFi Yield', 'Popular', 'ETH · Digital Assets', 'Ethereum (ETH) and decentralized liquidity allocation delivering 2.7% daily returns over 28 days.', 1000, 6000, 2.70, 'Daily', 24, 28, 1, 0, 1],
                ['S&P 500 Tech Equity', 'Most Popular', 'SPX · Global Stocks', 'Large-cap U.S. technology and S&P 500 equity portfolio targeting 8.6% daily returns across 30 days.', 15000, 60000, 8.60, 'Daily', 24, 30, 1, 0, 1],
                ['Gold & Commodities Index', 'Precious Metals', 'XAU · Commodities', 'Physical gold bullion and macro commodities portfolio delivering 10.5% daily returns over 31 days.', 20000, 80000, 10.50, 'Daily', 24, 31, 1, 0, 0],
                ['NASDAQ Blue-Chip Reserve', 'Flagship', 'NDX · Global Equities', 'Long-term blue-chip NASDAQ & multi-asset equity reserve engineered for 15.5% daily returns over 90 days.', 50000, 100000, 15.50, 'Daily', 24, 90, 1, 0, 0],
            ];
            $stmtPlan = $pdo->prepare(
                'INSERT INTO plans (name, badge, strategy_tag, description, minimum_amount, maximum_amount, profit_rate, interval_label, interval_hours, maturity, is_capital_back, is_lifetime, featured, status, created_at)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1, ?)'
            );
            foreach ($plans as $p) {
                $stmtPlan->execute([...$p, $now]);
            }
        }

        // Keep only USDT, Bitcoin, Ethereum active as core currencies and remove bank/wire/SEPA/SWIFT rails
        $pdo->exec("UPDATE gateways SET status = 0 WHERE code IN ('usdt-erc20', 'wire') OR LOWER(name) LIKE '%bank%' OR LOWER(name) LIKE '%wire%' OR LOWER(name) LIKE '%sepa%' OR LOWER(name) LIKE '%swift%' OR LOWER(code) LIKE '%bank%' OR LOWER(code) LIKE '%wire%' OR LOWER(code) LIKE '%sepa%'");
        $pdo->exec("DELETE FROM gateways WHERE (LOWER(name) LIKE '%bank%' OR LOWER(name) LIKE '%wire%' OR LOWER(name) LIKE '%sepa%' OR LOWER(name) LIKE '%swift%' OR LOWER(code) LIKE '%bank%' OR LOWER(code) LIKE '%wire%' OR LOWER(code) LIKE '%sepa%') AND id NOT IN (SELECT DISTINCT gateway_id FROM funds)");
        $pdo->exec("UPDATE payout_methods SET status = 0 WHERE LOWER(name) LIKE '%bank%' OR LOWER(name) LIKE '%wire%' OR LOWER(name) LIKE '%sepa%' OR LOWER(name) LIKE '%swift%'");
        $pdo->exec("DELETE FROM payout_methods WHERE (LOWER(name) LIKE '%bank%' OR LOWER(name) LIKE '%wire%' OR LOWER(name) LIKE '%sepa%' OR LOWER(name) LIKE '%swift%') AND id NOT IN (SELECT DISTINCT method_id FROM payout_logs)");
        $pdo->prepare("UPDATE faqs SET answer = ? WHERE LOWER(answer) LIKE '%sepa%' OR LOWER(answer) LIKE '%swift%' OR LOWER(answer) LIKE '%bank wire%'")
            ->execute(['You can fund your account using USDT (TRC20), Bitcoin (BTC), or Ethereum (ETH). Always double-check the selected blockchain network before broadcasting a transfer.']);

        // Give demo user a visible referral balance if currently 0
        $pdo->exec("UPDATE users SET referral_balance = 350.00 WHERE email = 'demo@trustedfundsltd.com' AND referral_balance = 0");
    }

    private static function seedBlogsIfEmpty(PDO $pdo): void
    {
        $cnt = (int) $pdo->query('SELECT COUNT(*) FROM blogs')->fetchColumn();
        if ($cnt > 0) return;
        $now = date('Y-m-d H:i:s');
        $posts = [
            [
                'Cross-Venue Crypto Basis & Market-Neutral Yield Explained',
                'cross-venue-crypto-basis-explained',
                'Digital Assets',
                '/assets/img/crypto-btc.png',
                'How institutional desks capture funding-rate spreads between spot Bitcoin and perpetual futures without taking directional price risk.',
                "Market-neutral basis trading pairs long spot digital asset positions with short perpetual or dated futures contracts.\n\nWhen perpetual funding rates remain positive during periods of strong retail demand, a hedged portfolio earns steady carry while neutralizing broad market drawdowns. At TrustedFundsLtd, our Institutional Pro mandate combines automated execution monitoring with strict margin buffers across top-tier liquidity venues.",
            ],
            [
                'Balancing Crypto Volatility With G10 FX & Gold Macro Hedges',
                'balancing-crypto-volatility-fx-gold',
                'Multi-Asset Strategy',
                '/assets/img/markets-visual.png',
                'Why combining digital assets with liquid foreign exchange majors and precious metals improves risk-adjusted portfolio consistency.',
                "Pure-play crypto portfolios often experience sharp correlation spikes during macro liquidity events.\n\nBy allocating a complementary sleeve across G10 currency pairs (EUR/USD, GBP/USD) and spot gold (XAU/USD), multi-asset mandates cushion portfolio drawdowns and maintain steady capital utilization across changing interest-rate cycles.",
            ],
            [
                'Treasury Security: 2FA, Segregated Ledgers & Printable Audit Receipts',
                'treasury-security-2fa-audit-receipts',
                'Platform Security',
                '/assets/img/about-platform.png',
                'Inside TrustedFundsLtd’s account protection layers: TOTP two-factor authentication, manual withdrawal approvals, and immutable transaction receipts.',
                "Every client account on trustedfundsltd.com supports hardware/app-based TOTP two-factor authentication, bcrypt credential hashing, and full KYC document review.\n\nIn addition, every deposit, strategy allocation, yield settlement, and payout generates a unique RCT receipt number that can be printed or archived as PDF directly from your Command Center.",
            ],
        ];
        $stmt = $pdo->prepare('INSERT INTO blogs (title, slug, category, image, excerpt, body, status, created_at) VALUES (?, ?, ?, ?, ?, ?, 1, ?)');
        foreach ($posts as $p) {
            $stmt->execute([...$p, $now]);
        }
    }

    private static function syncLegacyDemoPasswords(PDO $pdo): void
    {
        $newHash = null;
        $admin = $pdo->query("SELECT id, password FROM admins WHERE username = 'admin' LIMIT 1")->fetch();
        if ($admin && password_verify('Admin@2026!', $admin['password'])) {
            $newHash = password_hash('Trusted@2026!', PASSWORD_DEFAULT);
            $pdo->prepare('UPDATE admins SET password = ? WHERE id = ?')->execute([$newHash, $admin['id']]);
        }
        $user = $pdo->query("SELECT id, password FROM users WHERE email = 'demo@trustedfundsltd.com' LIMIT 1")->fetch();
        if ($user && password_verify('Demo@2026!', $user['password'])) {
            $newHash = $newHash ?: password_hash('Trusted@2026!', PASSWORD_DEFAULT);
            $pdo->prepare('UPDATE users SET password = ? WHERE id = ?')->execute([$newHash, $user['id']]);
        }
    }

    private static function ensureUpgrades(PDO $pdo): void
    {
        $pdo->exec(<<<SQL
CREATE TABLE IF NOT EXISTS email_logs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER DEFAULT NULL,
    recipient_email TEXT NOT NULL,
    recipient_name TEXT NOT NULL,
    subject TEXT NOT NULL,
    body_html TEXT NOT NULL,
    status TEXT NOT NULL DEFAULT 'Logged (Local Preview)',
    created_at TEXT
);
CREATE TABLE IF NOT EXISTS inbound_emails (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    resend_email_id TEXT DEFAULT '',
    from_email TEXT NOT NULL,
    from_name TEXT DEFAULT '',
    to_email TEXT NOT NULL,
    subject TEXT NOT NULL,
    body_text TEXT DEFAULT '',
    body_html TEXT DEFAULT '',
    is_read INTEGER NOT NULL DEFAULT 0,
    received_at TEXT
);
CREATE TABLE IF NOT EXISTS blogs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    slug TEXT NOT NULL,
    category TEXT NOT NULL DEFAULT 'Market Insights',
    image TEXT DEFAULT '/assets/img/how-it-works.jpg',
    excerpt TEXT NOT NULL,
    body TEXT NOT NULL,
    status INTEGER NOT NULL DEFAULT 1,
    created_at TEXT
);
CREATE TABLE IF NOT EXISTS password_resets (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    email TEXT NOT NULL,
    token TEXT NOT NULL,
    created_at TEXT
);
SQL);

        $uCols = array_column($pdo->query("PRAGMA table_info(users)")->fetchAll(), 'name');
        if (!in_array('two_fa', $uCols, true)) {
            $pdo->exec("ALTER TABLE users ADD COLUMN two_fa INTEGER NOT NULL DEFAULT 0");
        }
        if (!in_array('two_fa_secret', $uCols, true)) {
            $pdo->exec("ALTER TABLE users ADD COLUMN two_fa_secret TEXT DEFAULT ''");
        }
        if (!in_array('referral_balance', $uCols, true)) {
            $pdo->exec("ALTER TABLE users ADD COLUMN referral_balance REAL NOT NULL DEFAULT 0.00");
        }
        if (!in_array('preferred_lang', $uCols, true)) {
            $pdo->exec("ALTER TABLE users ADD COLUMN preferred_lang TEXT DEFAULT ''");
        }
        $fCols = array_column($pdo->query("PRAGMA table_info(funds)")->fetchAll(), 'name');
        if (!in_array('proof_image', $fCols, true)) {
            $pdo->exec("ALTER TABLE funds ADD COLUMN proof_image TEXT DEFAULT ''");
        }
        if (!in_array('proof_image_mime', $fCols, true)) {
            $pdo->exec("ALTER TABLE funds ADD COLUMN proof_image_mime TEXT DEFAULT ''");
        }
        $kCols = array_column($pdo->query("PRAGMA table_info(kycs)")->fetchAll(), 'name');
        if (!in_array('phone', $kCols, true)) {
            $pdo->exec("ALTER TABLE kycs ADD COLUMN phone TEXT DEFAULT ''");
        }
        if (!in_array('photo_data', $kCols, true)) {
            $pdo->exec("ALTER TABLE kycs ADD COLUMN photo_data TEXT DEFAULT ''");
        }
        if (!in_array('photo_mime', $kCols, true)) {
            $pdo->exec("ALTER TABLE kycs ADD COLUMN photo_mime TEXT DEFAULT ''");
        }
        self::seedBlogsIfEmpty($pdo);
        self::syncCompanySpecs($pdo);

        $cols = $pdo->query("PRAGMA table_info(settings)")->fetchAll();
        $names = array_column($cols, 'name');
        if (!in_array('banner_title', $names, true)) {
            $pdo->exec("ALTER TABLE settings ADD COLUMN banner_title TEXT NOT NULL DEFAULT 'Notification'");
        }
        if (!in_array('banner_message', $names, true)) {
            $pdo->exec("ALTER TABLE settings ADD COLUMN banner_message TEXT NOT NULL DEFAULT 'Welcome to your TrustedFundsLtd Command Center. All multi-asset settlement desks are operating normally.'");
        }
        if (!in_array('banner_active', $names, true)) {
            $pdo->exec("ALTER TABLE settings ADD COLUMN banner_active INTEGER NOT NULL DEFAULT 1");
        }
        if (!in_array('default_lang', $names, true)) {
            $pdo->exec("ALTER TABLE settings ADD COLUMN default_lang TEXT NOT NULL DEFAULT 'auto'");
        }

        // Seed sample obsidian-and-gold email logs once if empty
        $emailCount = (int) $pdo->query('SELECT COUNT(*) FROM email_logs')->fetchColumn();
        if ($emailCount === 0) {
            require_once __DIR__ . '/Mailer.php';
            $demo = $pdo->query('SELECT id, firstname, email FROM users ORDER BY id ASC LIMIT 1')->fetch();
            if ($demo) {
                $now = date('Y-m-d H:i:s');
                $stmt = $pdo->prepare('INSERT INTO email_logs (user_id, recipient_email, recipient_name, subject, body_html, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?)');
                $stmt->execute([
                    $demo['id'],
                    $demo['email'],
                    $demo['firstname'],
                    'Withdrawal Application Received — TFLPAY3319A',
                    Mailer::render(
                        $demo['firstname'],
                        "It's nice reaching you again.",
                        'Your withdrawal application has been received successfully, below are the details of your transaction.',
                        [
                            'Transaction ID' => 'TFLPAY3319A',
                            'Amount' => '$850.00',
                            'Method' => 'USDT (TRC20)',
                            'Transaction Status' => 'Approved',
                        ]
                    ),
                    'Logged (Local Preview)',
                    $now,
                ]);
                $stmt->execute([
                    $demo['id'],
                    $demo['email'],
                    $demo['firstname'],
                    'Strategy Allocation Confirmed — Core Momentum',
                    Mailer::render(
                        $demo['firstname'],
                        'Your portfolio mandate is now active.',
                        'Your allocation request has been executed successfully, below are the details of your transaction.',
                        [
                            'Transaction ID' => 'TFLINV9A82C1',
                            'Strategy' => 'Core Momentum (1.65% Daily)',
                            'Amount' => '$10,000.00',
                            'Transaction Status' => 'Active',
                        ]
                    ),
                    'Logged (Local Preview)',
                    date('Y-m-d H:i:s', strtotime('-1 day')),
                ]);
            }
        }
    }

    public static function query(string $sql, array $params = []): \PDOStatement
    {
        $stmt = self::connection()->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public static function fetch(string $sql, array $params = []): ?array
    {
        $row = self::query($sql, $params)->fetch();
        return $row === false ? null : $row;
    }

    public static function fetchAll(string $sql, array $params = []): array
    {
        return self::query($sql, $params)->fetchAll();
    }

    public static function scalar(string $sql, array $params = []): mixed
    {
        $val = self::query($sql, $params)->fetchColumn();
        return $val === false ? null : $val;
    }

    public static function lastId(): int
    {
        return (int) self::connection()->lastInsertId();
    }

    public static function transaction(callable $callback): mixed
    {
        $pdo = self::connection();
        $pdo->beginTransaction();
        try {
            $result = $callback($pdo);
            $pdo->commit();
            return $result;
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }
}
