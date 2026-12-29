<?php
declare(strict_types=1);

use App\Database;

function app_config(?string $key = null, mixed $default = null): mixed
{
    static $config = null;
    if ($config === null) {
        $config = require __DIR__ . '/../config/config.php';
    }
    if ($key === null) {
        return $config;
    }
    $parts = explode('.', $key);
    $val = $config;
    foreach ($parts as $part) {
        if (!is_array($val) || !array_key_exists($part, $val)) {
            return $default;
        }
        $val = $val[$part];
    }
    return $val;
}

function setting(?string $key = null, mixed $default = null): mixed
{
    static $settings = null;
    if ($settings === null) {
        $settings = Database::fetch('SELECT * FROM settings WHERE id = 1') ?: [];
    }
    if ($key === null) {
        return $settings;
    }
    return $settings[$key] ?? $default;
}

function e(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function url(string $path = '/'): string
{
    $base = rtrim((string) app_config('app_url', ''), '/');
    if (php_sapi_name() === 'cli-server') {
        return '/' . ltrim($path, '/');
    }
    if ($path === '' || $path === '/') {
        return $base !== '' ? $base . '/' : '/';
    }
    return $base . '/' . ltrim($path, '/');
}

function abs_url(string $path = '/'): string
{
    $base = rtrim((string) app_config('app_url', ''), '/');
    if ($base === '' || str_contains($base, 'localhost')) {
        $host = (string) ($_SERVER['HTTP_HOST'] ?? setting('site_domain', 'trustedfundsltd.com'));
        $proto = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
            ? 'https'
            : 'https';
        $base = $proto . '://' . $host;
    }
    if ($path === '' || $path === '/') {
        return $base . '/';
    }
    return $base . '/' . ltrim($path, '/');
}

function redirect(string $path): never
{
    header('Location: ' . (str_starts_with($path, 'http') ? $path : '/' . ltrim($path, '/')));
    exit;
}

function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $token = $_POST['_csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!is_string($token) || empty($_SESSION['_csrf']) || !hash_equals($_SESSION['_csrf'], $token)) {
        http_response_code(419);
        flash('error', __('Your session expired. Please submit the form again.'));
        $ref = $_SERVER['HTTP_REFERER'] ?? '/';
        header('Location: ' . $ref);
        exit;
    }
}

function flash(string $type, string $message): void
{
    $_SESSION['_flashes'][] = ['type' => $type, 'message' => $message];
}

function pull_flashes(): array
{
    $flashes = $_SESSION['_flashes'] ?? [];
    unset($_SESSION['_flashes']);
    return $flashes;
}

function old(string $key, string $default = ''): string
{
    $val = $_SESSION['_old'][$key] ?? $default;
    return is_scalar($val) ? (string) $val : $default;
}

function save_old(array $data): void
{
    unset($data['password'], $data['password_confirmation'], $data['_csrf']);
    $_SESSION['_old'] = $data;
}

function clear_old(): void
{
    unset($_SESSION['_old']);
}

function money(float|int|string|null $amount, bool $withSymbol = true): string
{
    $num = (float) ($amount ?? 0);
    $symbol = setting('currency_symbol', '$');
    $formatted = number_format($num, 2, '.', ',');
    return $withSymbol ? $symbol . $formatted : $formatted;
}

function trx_code(string $prefix = 'TFL'): string
{
    return $prefix . strtoupper(substr(bin2hex(random_bytes(6)), 0, 10));
}

function receipt_no(int|string $txId): string
{
    return 'RCT-' . str_pad((string) (int) $txId, 7, '0', STR_PAD_LEFT);
}

function account_code(int|string $userId): string
{
    $id = (int) $userId;
    return sprintf('TF-%04d-%04d', 1000 + ($id * 7), 7000 + ($id * 13));
}

function tx_category_label(string $remarks): string
{
    $r = strtolower($remarks);
    if (str_contains($r, 'deposit')) return __('Deposit');
    if (str_contains($r, 'withdraw') || str_contains($r, 'payout')) {
        return str_contains($r, 'yield') ? __('Yield Payout') : __('Withdrawal');
    }
    if (str_contains($r, 'allocated') || str_contains($r, 'strategy')) return __('Investment');
    if (str_contains($r, 'referral')) return __('Referral Bonus');
    if (str_contains($r, 'transfer')) return __('Internal Transfer');
    if (str_contains($r, 'principal')) return __('Principal Return');
    if (str_contains($r, 'bonus')) return __('Bonus');
    return __('Account Adjustment');
}

function totp_generate_secret(int $length = 16): string
{
    $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
    $secret = '';
    for ($i = 0; $i < $length; $i++) {
        $secret .= $chars[random_int(0, 31)];
    }
    return $secret;
}

function totp_base32_decode(string $secret): string
{
    $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
    $secret = strtoupper(preg_replace('/[^A-Z2-7]/', '', $secret));
    $bits = '';
    for ($i = 0; $i < strlen($secret); $i++) {
        $val = strpos($alphabet, $secret[$i]);
        if ($val === false) continue;
        $bits .= str_pad(decbin($val), 5, '0', STR_PAD_LEFT);
    }
    $bytes = '';
    foreach (str_split($bits, 8) as $chunk) {
        if (strlen($chunk) === 8) {
            $bytes .= chr(bindec($chunk));
        }
    }
    return $bytes;
}

function totp_code(string $secret, ?int $timeSlice = null): string
{
    $slice = $timeSlice ?? (int) floor(time() / 30);
    $key = totp_base32_decode($secret);
    $time = pack('N*', 0) . pack('N*', $slice);
    $hm = hash_hmac('sha1', $time, $key, true);
    $offset = ord(substr($hm, -1)) & 0x0F;
    $part = substr($hm, $offset, 4);
    $val = unpack('N', $part)[1] & 0x7FFFFFFF;
    return str_pad((string) ($val % 1000000), 6, '0', STR_PAD_LEFT);
}

function totp_verify(string $secret, string $code, int $window = 1): bool
{
    $clean = preg_replace('/\s+/', '', $code);
    if (!preg_match('/^\d{6}$/', $clean)) {
        return false;
    }
    $slice = (int) floor(time() / 30);
    for ($i = -$window; $i <= $window; $i++) {
        if (hash_equals(totp_code($secret, $slice + $i), $clean)) {
            return true;
        }
    }
    return false;
}

function current_user(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }
    return Database::fetch('SELECT * FROM users WHERE id = ?', [(int) $_SESSION['user_id']]);
}

function current_admin(): ?array
{
    if (empty($_SESSION['admin_id'])) {
        return null;
    }
    return Database::fetch('SELECT * FROM admins WHERE id = ?', [(int) $_SESSION['admin_id']]);
}

function require_user(): array
{
    $user = current_user();
    if (!$user || (int) $user['status'] !== 1) {
        unset($_SESSION['user_id']);
        flash('error', __('Please sign in to access your portfolio dashboard.'));
        redirect('/login');
    }
    return $user;
}

function require_admin(): array
{
    $admin = current_admin();
    if (!$admin || (int) $admin['status'] !== 1) {
        unset($_SESSION['admin_id']);
        if (current_user()) {
            flash('error', 'Access denied.');
            redirect('/dashboard');
        }
        flash('error', 'Please sign in with an administrator account.');
        redirect('/admin/login');
    }
    return $admin;
}

function view(string $template, array $data = [], ?string $layout = 'layouts/public'): void
{
    extract($data, EXTR_SKIP);
    $viewFile = __DIR__ . '/../views/' . ltrim($template, '/') . '.php';
    if (!is_file($viewFile)) {
        http_response_code(500);
        echo 'View not found: ' . e($template);
        exit;
    }

    ob_start();
    require $viewFile;
    $content = ob_get_clean();

    if ($layout === null) {
        echo $content;
    } else {
        $layoutFile = __DIR__ . '/../views/' . ltrim($layout, '/') . '.php';
        if (!is_file($layoutFile)) {
            echo $content;
        } else {
            require $layoutFile;
        }
    }
    clear_old();
}

function active_nav(string $path): string
{
    $current = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    if ($path === '/') {
        return $current === '/' ? 'active' : '';
    }
    return ($current === $path || str_starts_with($current, rtrim($path, '/') . '/')) ? 'active' : '';
}

function status_badge(int|string $status, string $context = 'default'): string
{
    $s = (int) $status;
    return match ($context) {
        'fund', 'payout' => match ($s) {
            1 => '<span class="badge badge-pending">' . e(__('Pending')) . '</span>',
            2 => '<span class="badge badge-success">' . e(__('Approved')) . '</span>',
            3 => '<span class="badge badge-danger">' . e(__('Rejected')) . '</span>',
            default => '<span class="badge badge-neutral">' . e(__('Unknown')) . '</span>',
        },
        'investment' => match ($s) {
            1 => '<span class="badge badge-success">' . e(__('Active')) . '</span>',
            0 => '<span class="badge badge-info">' . e(__('Completed')) . '</span>',
            default => '<span class="badge badge-neutral">' . e(__('Closed')) . '</span>',
        },
        'kyc' => match ($s) {
            1 => '<span class="badge badge-pending">' . e(__('Under Review')) . '</span>',
            2 => '<span class="badge badge-success">' . e(__('Verified')) . '</span>',
            3 => '<span class="badge badge-danger">' . e(__('Rejected')) . '</span>',
            default => '<span class="badge badge-neutral">' . e(__('Not Submitted')) . '</span>',
        },
        'ticket' => match ($s) {
            0 => '<span class="badge badge-info">' . e(__('Open')) . '</span>',
            1 => '<span class="badge badge-success">' . e(__('Answered')) . '</span>',
            2 => '<span class="badge badge-pending">' . e(__('Customer Reply')) . '</span>',
            3 => '<span class="badge badge-neutral">' . e(__('Closed')) . '</span>',
            default => '<span class="badge badge-neutral">' . e(__('Open')) . '</span>',
        },
        'user' => $s === 1
            ? '<span class="badge badge-success">' . e(__('Active')) . '</span>'
            : '<span class="badge badge-danger">' . e(__('Suspended')) . '</span>',
        default => $s === 1
            ? '<span class="badge badge-success">' . e(__('Active')) . '</span>'
            : '<span class="badge badge-neutral">' . e(__('Inactive')) . '</span>',
    };
}

function time_ago(?string $datetime): string
{
    if (!$datetime) {
        return '—';
    }
    $ts = strtotime($datetime);
    if (!$ts) {
        return $datetime;
    }
    $diff = time() - $ts;
    if ($diff < 60) {
        return __('Just now');
    }
    if ($diff < 3600) {
        return floor($diff / 60) . __('m ago');
    }
    if ($diff < 86400) {
        return floor($diff / 3600) . __('h ago');
    }
    if ($diff < 604800) {
        return floor($diff / 86400) . __('d ago');
    }
    return date('M j, Y', $ts);
}

function record_transaction(
    int $userId,
    float $amount,
    float $charge,
    float $finalBalance,
    string $trxType,
    string $walletType,
    string $remarks,
    ?string $trxId = null
): string {
    $code = $trxId ?: trx_code();
    Database::query(
        'INSERT INTO transactions (user_id, amount, charge, final_balance, trx_type, balance_type, remarks, trx_id, created_at)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
        [$userId, $amount, $charge, $finalBalance, $trxType, $walletType, $remarks, $code, date('Y-m-d H:i:s')]
    );
    return $code;
}

function distribute_referral_bonus(int $fromUserId, float $baseAmount, string $commissionType = 'deposit'): void
{
    if ($commissionType === 'deposit' && (int) setting('deposit_commission', 1) !== 1) {
        return;
    }
    if ($commissionType === 'invest' && (int) setting('investment_commission', 1) !== 1) {
        return;
    }

    $levels = Database::fetchAll(
        'SELECT level, percent FROM referrals WHERE commission_type = ? ORDER BY level ASC',
        [$commissionType]
    );
    if (!$levels && $commissionType === 'deposit') {
        $levels = Database::fetchAll(
            'SELECT level, percent FROM referrals WHERE commission_type = ? ORDER BY level ASC',
            ['invest']
        );
    }
    if (!$levels) {
        return;
    }

    $current = Database::fetch('SELECT id, username, referral_id FROM users WHERE id = ?', [$fromUserId]);
    if (!$current) {
        return;
    }

    $uplineId = (int) ($current['referral_id'] ?? 0);
    foreach ($levels as $lvl) {
        if ($uplineId <= 0) {
            break;
        }
        $upline = Database::fetch('SELECT * FROM users WHERE id = ?', [$uplineId]);
        if (!$upline) {
            break;
        }
        $percent = (float) $lvl['percent'];
        $bonus = round(($baseAmount * $percent) / 100, 2);
        if ($bonus > 0) {
            $newRefBal = round((float) ($upline['referral_balance'] ?? 0) + $bonus, 2);
            $newTotalEarn = round((float) $upline['total_interest_balance'] + $bonus, 2);
            Database::query(
                'UPDATE users SET referral_balance = ?, total_interest_balance = ?, updated_at = ? WHERE id = ?',
                [$newRefBal, $newTotalEarn, date('Y-m-d H:i:s'), $upline['id']]
            );
            $trx = record_transaction(
                (int) $upline['id'],
                $bonus,
                0,
                $newRefBal,
                '+',
                'referral',
                sprintf('Level %d referral bonus (%s%%) from %s', (int) $lvl['level'], $percent, $current['username'])
            );
            Database::query(
                'INSERT INTO referral_bonuses (from_user_id, to_user_id, level, amount, main_balance, trx_id, type, remarks, created_at)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    $fromUserId,
                    (int) $upline['id'],
                    (int) $lvl['level'],
                    $bonus,
                    $newRefBal,
                    $trx,
                    $commissionType,
                    sprintf('L%d commission from %s', (int) $lvl['level'], $current['username']),
                    date('Y-m-d H:i:s'),
                ]
            );
            if (class_exists('\App\Mailer')) {
                \App\Mailer::send(
                    (int) $upline['id'],
                    $upline['email'],
                    $upline['firstname'],
                    'Referral Commission Credited — ' . $trx,
                    'You earned a new referral commission!',
                    sprintf('A %s%% referral commission from @%s has been credited to your Referral Balance.', $percent, $current['username']),
                    [
                        'Transaction ID' => $trx,
                        'Commission Amount' => money($bonus),
                        'Referral Balance' => money($newRefBal),
                        'Status' => 'Credited',
                    ]
                );
            }
        }
        $uplineId = (int) ($upline['referral_id'] ?? 0);
    }
}

function process_due_yields(?int $onlyUserId = null): int
{
    $now = date('Y-m-d H:i:s');
    $sql = 'SELECT i.*, p.name AS plan_name FROM investments i JOIN plans p ON p.id = i.plan_id WHERE i.status = 1 AND i.next_payout_at <= ?';
    $params = [$now];
    if ($onlyUserId !== null) {
        $sql .= ' AND i.user_id = ?';
        $params[] = $onlyUserId;
    }

    $due = Database::fetchAll($sql, $params);
    $processed = 0;

    foreach ($due as $inv) {
        Database::transaction(function () use ($inv, $now, &$processed): void {
            $user = Database::fetch('SELECT * FROM users WHERE id = ?', [(int) $inv['user_id']]);
            if (!$user) {
                return;
            }

            $yieldAmount = round((float) $inv['profit_per_cycle'], 2);
            $newInterest = round((float) $user['interest_balance'] + $yieldAmount, 2);
            $newTotalInterest = round((float) $user['total_interest_balance'] + $yieldAmount, 2);
            $newCycles = (int) $inv['cycles_completed'] + 1;
            $maturity = (int) $inv['maturity'];
            $isLifetime = (int) $inv['is_lifetime'] === 1;
            $completed = (!$isLifetime && $newCycles >= $maturity);

            $hours = max(1, (int) $inv['interval_hours']);
            $nextPayout = date('Y-m-d H:i:s', strtotime($now) + ($hours * 3600));

            $newBalance = (float) $user['balance'];
            Database::query(
                'UPDATE users SET interest_balance = ?, total_interest_balance = ?, updated_at = ? WHERE id = ?',
                [$newInterest, $newTotalInterest, $now, $user['id']]
            );

            record_transaction(
                (int) $user['id'],
                $yieldAmount,
                0,
                $newInterest,
                '+',
                'main',
                sprintf('Cycle %d yield payout from %s', $newCycles, $inv['plan_name'])
            );

            if (class_exists('\App\Mailer')) {
                \App\Mailer::send(
                    (int) $user['id'],
                    $user['email'],
                    $user['firstname'],
                    'Daily ROI Credited — ' . $inv['plan_name'],
                    'Your scheduled investment return has been credited.',
                    sprintf('Cycle %d return from %s has been added to your Main Balance.', $newCycles, $inv['plan_name']),
                    [
                        'Strategy' => $inv['plan_name'],
                        'Return Credited' => money($yieldAmount),
                        'Main Balance' => money($newInterest),
                        'Cycle' => $newCycles . ' / ' . ($isLifetime ? '∞' : $maturity),
                    ]
                );
            }

            if ($completed && (int) $inv['capital_back'] === 1) {
                $capital = round((float) $inv['amount'], 2);
                $newBalance = round($newBalance + $capital, 2);
                Database::query(
                    'UPDATE users SET balance = ?, updated_at = ? WHERE id = ?',
                    [$newBalance, $now, $user['id']]
                );
                record_transaction(
                    (int) $user['id'],
                    $capital,
                    0,
                    $newBalance,
                    '+',
                    'deposit',
                    sprintf('Principal returned on maturity of %s', $inv['plan_name'])
                );
            }

            Database::query(
                'UPDATE investments SET cycles_completed = ?, last_payout_at = ?, next_payout_at = ?, status = ?, updated_at = ? WHERE id = ?',
                [$newCycles, $now, $completed ? $now : $nextPayout, $completed ? 0 : 1, $now, $inv['id']]
            );

            $processed++;
        });
    }

    return $processed;
}
