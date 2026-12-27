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
SQL);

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
