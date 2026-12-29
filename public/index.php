<?php
declare(strict_types=1);

// Serve static assets cleanly under PHP's built-in dev server
if (php_sapi_name() === 'cli-server') {
    $requested = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $file = __DIR__ . $requested;
    if ($requested !== '/' && is_file($file)) {
        return false;
    }
}

$config = require __DIR__ . '/../config/config.php';
date_default_timezone_set($config['timezone'] ?? 'UTC');

session_name($config['session_name'] ?? 'tfl_session');
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
]);
session_start();

require_once __DIR__ . '/../app/Database.php';
require_once __DIR__ . '/../app/helpers.php';
require_once __DIR__ . '/../app/i18n.php';
require_once __DIR__ . '/../app/Mailer.php';

use App\Database;
use App\Mailer;

// Ensure DB exists & seeded on first hit
Database::connection();

$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$path = $path !== '/' ? rtrim($path, '/') : '/';

if ($method === 'GET' && !empty($_GET['lang']) && is_string($_GET['lang'])) {
    set_current_lang($_GET['lang']);
}

// Capture referral code from any URL (?ref=username) so it auto-fills on /register
if ($method === 'GET' && isset($_GET['ref']) && is_string($_GET['ref'])) {
    $incomingRef = preg_replace('/[^a-zA-Z0-9_]/', '', trim($_GET['ref']));
    if ($incomingRef !== '') {
        $_SESSION['referral_ref'] = $incomingRef;
        if (!headers_sent()) {
            setcookie('tfl_ref', $incomingRef, [
                'expires' => time() + (30 * 86400),
                'path' => '/',
                'samesite' => 'Lax',
                'httponly' => false,
                'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
            ]);
        }
    }
}

$match = static function (string $pattern, string $current): ?array {
    $regex = '#^' . preg_replace('#\{([a-zA-Z0-9_]+)\}#', '(?P<$1>[0-9]+)', $pattern) . '$#';
    if (preg_match($regex, $current, $m)) {
        return array_filter($m, 'is_string', ARRAY_FILTER_USE_KEY);
    }
    return null;
};

// Language switcher endpoint
if ($method === 'GET' && preg_match('#^/lang/([a-zA-Z]{2})$#', $path, $lm)) {
    set_current_lang($lm[1]);
    $ref = (string) ($_SERVER['HTTP_REFERER'] ?? '/');
    $target = '/';
    if ($ref !== '') {
        $parsed = parse_url($ref);
        $curHost = $_SERVER['HTTP_HOST'] ?? '';
        if (empty($parsed['host']) || $parsed['host'] === $curHost) {
            $target = ($parsed['path'] ?? '/') . (!empty($parsed['query']) ? '?' . $parsed['query'] : '');
        }
    }
    redirect($target);
}

// ---------------- PUBLIC ROUTES ----------------

if ($method === 'GET' && $path === '/') {
    $plans = Database::fetchAll('SELECT * FROM plans WHERE status = 1 ORDER BY minimum_amount ASC');
    $faqs = Database::fetchAll('SELECT * FROM faqs ORDER BY sort_order ASC LIMIT 6');
    $refLevels = Database::fetchAll('SELECT * FROM referrals WHERE commission_type = ? ORDER BY level ASC', ['invest']);
    $recentDeposits = Database::fetchAll(
        'SELECT f.amount, f.created_at, u.username, g.name AS gateway_name
         FROM funds f JOIN users u ON u.id = f.user_id JOIN gateways g ON g.id = f.gateway_id
         WHERE f.status = 2 ORDER BY f.created_at DESC LIMIT 5'
    );
    $recentPayouts = Database::fetchAll(
        'SELECT p.amount, p.created_at, u.username, m.name AS method_name
         FROM payout_logs p JOIN users u ON u.id = p.user_id JOIN payout_methods m ON m.id = p.method_id
         WHERE p.status = 2 ORDER BY p.created_at DESC LIMIT 5'
    );
    view('public/home', [
        'title' => 'Crypto & Multi-Asset Trading Platform',
        'plans' => $plans,
        'faqs' => $faqs,
        'refLevels' => $refLevels,
        'recentDeposits' => $recentDeposits,
        'recentPayouts' => $recentPayouts,
        'stats' => [
            'plans' => count($plans),
            'markets' => 60,
        ],
    ], 'layouts/public');
    exit;
}

if ($method === 'GET' && $path === '/plans') {
    $plans = Database::fetchAll('SELECT * FROM plans WHERE status = 1 ORDER BY minimum_amount ASC');
    view('public/plans', ['title' => 'Investment Plans', 'plans' => $plans], 'layouts/public');
    exit;
}

if ($method === 'GET' && $path === '/markets') {
    $markets = [
        ['pair' => 'BTC/USD', 'name' => 'Bitcoin', 'class' => 'Crypto', 'price' => '$96,420.50', 'change' => '+2.84%', 'volume' => '$31.4B', 'up' => true],
        ['pair' => 'ETH/USD', 'name' => 'Ethereum', 'class' => 'Crypto', 'price' => '$3,418.20', 'change' => '+3.12%', 'volume' => '$18.2B', 'up' => true],
        ['pair' => 'SOL/USD', 'name' => 'Solana', 'class' => 'Crypto', 'price' => '$214.65', 'change' => '+5.41%', 'volume' => '$5.8B', 'up' => true],
        ['pair' => 'XRP/USD', 'name' => 'Ripple', 'class' => 'Crypto', 'price' => '$2.38', 'change' => '-0.62%', 'volume' => '$4.1B', 'up' => false],
        ['pair' => 'BNB/USD', 'name' => 'BNB Chain', 'class' => 'Crypto', 'price' => '$682.90', 'change' => '+1.55%', 'volume' => '$2.4B', 'up' => true],
        ['pair' => 'EUR/USD', 'name' => 'Euro / US Dollar', 'class' => 'Forex', 'price' => '1.0894', 'change' => '+0.19%', 'volume' => '$124.0B', 'up' => true],
        ['pair' => 'GBP/USD', 'name' => 'Pound / US Dollar', 'class' => 'Forex', 'price' => '1.2742', 'change' => '-0.11%', 'volume' => '$68.5B', 'up' => false],
        ['pair' => 'XAU/USD', 'name' => 'Gold Spot', 'class' => 'Commodities', 'price' => '$2,684.10', 'change' => '+0.74%', 'volume' => '$19.6B', 'up' => true],
        ['pair' => 'SPX500', 'name' => 'S&P 500 Index', 'class' => 'Indices', 'price' => '5,942.30', 'change' => '+0.48%', 'volume' => '$52.1B', 'up' => true],
    ];
    view('public/markets', ['title' => 'Multi-Asset Markets', 'markets' => $markets], 'layouts/public');
    exit;
}

if ($method === 'GET' && $path === '/about') {
    view('public/about', ['title' => 'About Us'], 'layouts/public');
    exit;
}

if ($method === 'GET' && $path === '/faq') {
    $faqs = Database::fetchAll('SELECT * FROM faqs ORDER BY sort_order ASC');
    view('public/faq', ['title' => 'Frequently Asked Questions', 'faqs' => $faqs], 'layouts/public');
    exit;
}

if ($method === 'GET' && $path === '/contact') {
    view('public/contact', ['title' => 'Contact Desk'], 'layouts/public');
    exit;
}

if ($method === 'GET' && $path === '/company-pdf') {
    $plans = Database::fetchAll('SELECT * FROM plans WHERE status = 1 ORDER BY minimum_amount ASC');
    $gateways = Database::fetchAll('SELECT * FROM gateways WHERE status = 1 ORDER BY id ASC');
    view('shared/company-pdf', ['plans' => $plans, 'gateways' => $gateways], null);
    exit;
}

if ($method === 'GET' && $path === '/blog') {
    $posts = Database::fetchAll('SELECT * FROM blogs WHERE status = 1 ORDER BY id DESC');
    view('public/blog', ['title' => 'Market Insights & Blog', 'posts' => $posts], 'layouts/public');
    exit;
}

if ($method === 'GET' && ($m = $match('/blog/{id}', $path))) {
    $post = Database::fetch('SELECT * FROM blogs WHERE id = ? AND status = 1', [(int) $m['id']]);
    if (!$post) {
        flash('error', 'Article not found.');
        redirect('/blog');
    }
    view('public/blog-details', ['title' => $post['title'], 'post' => $post], 'layouts/public');
    exit;
}

if ($method === 'GET' && $path === '/cron') {
    $count = process_due_yields();
    header('Content-Type: application/json');
    echo json_encode(['ok' => true, 'settled_cycles' => $count, 'timestamp' => date('c')]);
    exit;
}

if ($method === 'POST' && $path === '/contact') {
    verify_csrf();
    $name = trim((string) ($_POST['name'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $subject = trim((string) ($_POST['subject'] ?? ''));
    $message = trim((string) ($_POST['message'] ?? ''));
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $subject === '' || $message === '') {
        save_old($_POST);
        flash('error', __('Please complete all contact form fields with a valid email address.'));
        redirect('/contact');
    }
    Database::query(
        'INSERT INTO contact_messages (name, email, subject, message, created_at) VALUES (?, ?, ?, ?, ?)',
        [$name, $email, $subject, $message, date('Y-m-d H:i:s')]
    );
    flash('success', __('Thank you for contacting TrustedFundsLtd. Our team has received your inquiry.'));
    redirect('/contact');
}

if ($method === 'POST' && $path === '/subscribe') {
    verify_csrf();
    $email = trim((string) ($_POST['email'] ?? ''));
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        flash('error', __('Please enter a valid email address to subscribe.'));
        redirect($_SERVER['HTTP_REFERER'] ?? '/');
    }
    $exists = Database::scalar('SELECT COUNT(*) FROM subscribers WHERE email = ?', [$email]);
    if (!$exists) {
        Database::query('INSERT INTO subscribers (email, created_at) VALUES (?, ?)', [$email, date('Y-m-d H:i:s')]);
    }
    flash('success', __('Subscribed to weekly market briefings from trustedfundsltd.com.'));
    redirect($_SERVER['HTTP_REFERER'] ?? '/');
}

if ($method === 'GET' && $path === '/terms') {
    view('public/legal', [
        'title' => 'Terms of Service',
        'heading' => 'Terms of Service',
        'sections' => [
            ['title' => '1. Platform Scope', 'body' => 'These Terms govern access to trustedfundsltd.com and its portfolio dashboard, funding ledger, allocation tools, and support services operated under TrustedFundsLtd.'],
            ['title' => '2. Account Responsibility', 'body' => 'Clients must provide accurate registration details, safeguard their login credentials, and notify support immediately upon noticing unauthorized account activity.'],
            ['title' => '3. Market & Digital Asset Risk', 'body' => 'Cryptocurrencies, derivatives, foreign exchange, and commodity markets involve significant volatility and risk of principal loss. Strategy rates and calculator figures shown on the platform are illustrative and do not guarantee future performance.'],
            ['title' => '4. Funding & Withdrawals', 'body' => 'Deposits and payout requests are reviewed subject to network confirmation, applicable rail charges, minimum/maximum thresholds, and optional identity verification (KYC) checks.'],
            ['title' => '5. Prohibited Activity', 'body' => 'Users may not attempt unauthorized access, exploit referral loops, submit fraudulent payment proofs, or use the platform for unlawful financial activity.'],
        ],
    ], 'layouts/public');
    exit;
}

if ($method === 'GET' && $path === '/privacy') {
    view('public/legal', [
        'title' => 'Privacy Policy',
        'heading' => 'Privacy Policy',
        'sections' => [
            ['title' => '1. Information Collected', 'body' => 'We collect only the information required to operate your account, such as name, username, email, country, optional phone number, payout wallet addresses, transaction logs, and KYC documents submitted voluntarily.'],
            ['title' => '2. Security Measures', 'body' => 'Account passwords are stored using one-way bcrypt hashing. All state-changing requests require valid CSRF tokens, and database operations execute via parameterized prepared statements.'],
            ['title' => '3. Use of Data', 'body' => 'Data is used solely for portfolio reporting, settlement verification, fraud prevention, customer support, and requested market briefings.'],
            ['title' => '4. Contact', 'body' => 'To request data export or deletion, contact ' . setting('support_email', 'support@trustedfundsltd.com') . '.'],
        ],
    ], 'layouts/public');
    exit;
}

// ---------------- AUTH ROUTES ----------------

if ($method === 'GET' && $path === '/login') {
    if (current_user()) redirect('/dashboard');
    view('auth/login', ['title' => 'Client Sign In'], 'layouts/auth');
    exit;
}

if ($method === 'POST' && $path === '/login') {
    verify_csrf();
    $login = trim((string) ($_POST['login'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $user = Database::fetch(
        'SELECT * FROM users WHERE LOWER(email) = LOWER(?) OR LOWER(username) = LOWER(?)',
        [$login, $login]
    );
    if (!$user || !password_verify($password, $user['password'])) {
        save_old($_POST);
        flash('error', __('Invalid email/username or password.'));
        redirect('/login');
    }
    if ((int) $user['status'] !== 1) {
        flash('error', __('Your account is currently suspended. Please contact support.'));
        redirect('/login');
    }
    if ((int) $user['two_fa'] === 1 && !empty($user['two_fa_secret'])) {
        $_SESSION['pending_2fa_user_id'] = (int) $user['id'];
        redirect('/2fa-verify');
    }
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $user['id'];
    Database::query('UPDATE users SET last_login = ? WHERE id = ?', [date('Y-m-d H:i:s'), $user['id']]);
    flash('success', __('Welcome back, :name!', ['name' => $user['firstname']]));
    redirect('/dashboard');
}

if ($method === 'GET' && $path === '/2fa-verify') {
    if (empty($_SESSION['pending_2fa_user_id'])) redirect('/login');
    view('auth/2fa', ['title' => 'Verify 2FA Code'], 'layouts/auth');
    exit;
}

if ($method === 'POST' && $path === '/2fa-verify') {
    verify_csrf();
    $uid = (int) ($_SESSION['pending_2fa_user_id'] ?? 0);
    $user = $uid > 0 ? Database::fetch('SELECT * FROM users WHERE id = ?', [$uid]) : null;
    $code = trim((string) ($_POST['code'] ?? ''));
    if (!$user || !totp_verify((string) $user['two_fa_secret'], $code)) {
        flash('error', 'Invalid 6-digit authenticator code.');
        redirect('/2fa-verify');
    }
    unset($_SESSION['pending_2fa_user_id']);
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $user['id'];
    Database::query('UPDATE users SET last_login = ? WHERE id = ?', [date('Y-m-d H:i:s'), $user['id']]);
    flash('success', '2FA verified. Welcome back, ' . $user['firstname'] . '!');
    redirect('/dashboard');
}

if ($method === 'GET' && $path === '/forgot-password') {
    view('auth/forgot-password', ['title' => 'Forgot Password'], 'layouts/auth');
    exit;
}

if ($method === 'POST' && $path === '/forgot-password') {
    verify_csrf();
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $user = Database::fetch('SELECT * FROM users WHERE LOWER(email) = ?', [$email]);
    if ($user) {
        $token = bin2hex(random_bytes(24));
        Database::query('INSERT INTO password_resets (email, token, created_at) VALUES (?, ?, ?)', [$email, $token, date('Y-m-d H:i:s')]);
        $resetUrl = url('/reset-password?token=' . $token);
        Mailer::send(
            (int) $user['id'],
            $user['email'],
            $user['firstname'],
            'Password Reset Request — TrustedFundsLtd',
            'We received a password reset request for your account.',
            "Click or copy the link below to choose a new password:\n{$resetUrl}",
            ['Account Email' => $user['email'], 'Valid For' => '60 minutes']
        );
    }
    flash('success', 'If that email is registered, a password reset link has been sent.');
    redirect('/login');
}

if ($method === 'GET' && $path === '/reset-password') {
    $token = trim((string) ($_GET['token'] ?? ''));
    $row = $token !== '' ? Database::fetch('SELECT * FROM password_resets WHERE token = ? ORDER BY id DESC LIMIT 1', [$token]) : null;
    if (!$row) {
        flash('error', 'Invalid or expired password reset token.');
        redirect('/forgot-password');
    }
    view('auth/reset-password', ['title' => 'Reset Password', 'token' => $token, 'email' => $row['email']], 'layouts/auth');
    exit;
}

if ($method === 'POST' && $path === '/reset-password') {
    verify_csrf();
    $token = trim((string) ($_POST['token'] ?? ''));
    $pass = (string) ($_POST['password'] ?? '');
    $confirm = (string) ($_POST['password_confirmation'] ?? '');
    $row = $token !== '' ? Database::fetch('SELECT * FROM password_resets WHERE token = ? ORDER BY id DESC LIMIT 1', [$token]) : null;
    if (!$row || strlen($pass) < 8 || $pass !== $confirm) {
        flash('error', 'Passwords must match and be at least 8 characters.');
        redirect('/reset-password?token=' . urlencode($token));
    }
    Database::query('UPDATE users SET password = ?, updated_at = ? WHERE LOWER(email) = LOWER(?)', [password_hash($pass, PASSWORD_DEFAULT), date('Y-m-d H:i:s'), $row['email']]);
    Database::query('DELETE FROM password_resets WHERE LOWER(email) = LOWER(?)', [$row['email']]);
    flash('success', 'Your password has been reset. You can now sign in.');
    redirect('/login');
}

if ($method === 'GET' && $path === '/register') {
    $refParam = trim((string) ($_GET['ref'] ?? ''));
    // Only redirect logged-in users when they visit bare /register without a referral link
    if (current_user() && $refParam === '') {
        redirect('/dashboard');
    }
    $ref = $refParam;
    if ($ref === '') {
        $ref = trim((string) ($_SESSION['referral_ref'] ?? $_COOKIE['tfl_ref'] ?? ''));
    }
    $ref = preg_replace('/[^a-zA-Z0-9_]/', '', $ref);
    $sponsor = $ref !== '' ? Database::fetch('SELECT id, username, firstname, lastname FROM users WHERE LOWER(username) = LOWER(?)', [$ref]) : null;
    view('auth/register', [
        'title' => 'Create Account',
        'ref' => $ref,
        'sponsor' => $sponsor,
    ], 'layouts/auth');
    exit;
}

if ($method === 'POST' && $path === '/register') {
    verify_csrf();
    if ((int) setting('registration_enabled', 1) !== 1) {
        flash('error', 'New account registrations are currently paused.');
        redirect('/register');
    }
    $first = trim((string) ($_POST['firstname'] ?? ''));
    $last = trim((string) ($_POST['lastname'] ?? ''));
    $username = preg_replace('/[^a-zA-Z0-9_]/', '', trim((string) ($_POST['username'] ?? '')));
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $country = trim((string) ($_POST['country'] ?? 'United Kingdom'));
    $password = (string) ($_POST['password'] ?? '');
    $confirm = (string) ($_POST['password_confirmation'] ?? '');
    $refCode = trim((string) ($_POST['referral'] ?? ''));

    save_old($_POST);
    if ($first === '' || $last === '' || strlen($username) < 3 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        flash('error', 'Please complete all required fields with a valid username and email.');
        redirect('/register');
    }
    if (strlen($password) < 8 || $password !== $confirm) {
        flash('error', 'Password must be at least 8 characters and match the confirmation field.');
        redirect('/register');
    }
    if (Database::scalar('SELECT COUNT(*) FROM users WHERE LOWER(email) = ? OR LOWER(username) = LOWER(?)', [$email, $username])) {
        flash('error', 'That email address or username is already registered.');
        redirect('/register');
    }

    $referralId = null;
    if ($refCode === '') {
        $refCode = trim((string) ($_SESSION['referral_ref'] ?? $_COOKIE['tfl_ref'] ?? ''));
    }
    if ($refCode !== '') {
        $sponsor = Database::fetch('SELECT id FROM users WHERE LOWER(username) = LOWER(?)', [$refCode]);
        if ($sponsor) {
            $referralId = (int) $sponsor['id'];
        }
    }

    $bonus = (int) setting('joining_bonus_enabled', 0) === 1 ? (float) setting('joining_bonus', 0) : 0.0;
    $now = date('Y-m-d H:i:s');
    Database::query(
        'INSERT INTO users (firstname, lastname, username, email, country, referral_id, balance, status, password, last_login, created_at, updated_at)
         VALUES (?, ?, ?, ?, ?, ?, ?, 1, ?, ?, ?, ?)',
        [$first, $last, $username, $email, $country, $referralId, $bonus, password_hash($password, PASSWORD_DEFAULT), $now, $now, $now]
    );
    $newUserId = Database::lastId();

    if ($bonus > 0) {
        record_transaction($newUserId, $bonus, 0, $bonus, '+', 'deposit', 'Welcome joining bonus credited');
    }

    Mailer::send(
        $newUserId,
        $email,
        $first,
        'Welcome to TrustedFundsLtd — Account Activated',
        'Welcome aboard!',
        'Your TrustedFundsLtd client account has been created successfully. Below are your account details.',
        [
            'Account ID' => account_code($newUserId),
            'Username' => $username,
            'Account Status' => 'Active',
        ]
    );
    if ($referralId !== null) {
        $sponsorUser = Database::fetch('SELECT * FROM users WHERE id = ?', [$referralId]);
        if ($sponsorUser) {
            Mailer::send(
                (int) $sponsorUser['id'],
                $sponsorUser['email'],
                $sponsorUser['firstname'],
                'New Referral Joined — @' . $username,
                'Someone just signed up using your referral link!',
                sprintf('@%s (%s %s) registered with your referral link. You will automatically earn your referral bonus in your Referral Balance as soon as they invest in a plan.', $username, $first, $last),
                [
                    'Referred Member' => $first . ' ' . $last . ' (@' . $username . ')',
                    'Joined' => date('M j, Y H:i'),
                    'Status' => 'Registered',
                ]
            );
        }
    }
    Mailer::notifyAdmin(
        'New Client Registered — @' . $username,
        'A new user has registered on TrustedFundsLtd.',
        'Below are the details of the newly registered client account.',
        [
            'Name' => $first . ' ' . $last,
            'Username' => '@' . $username,
            'Email' => $email,
            'Country' => $country,
            'Admin Panel' => abs_url('/admin/users/' . $newUserId),
        ]
    );

    unset($_SESSION['referral_ref']);
    if (!headers_sent()) {
        setcookie('tfl_ref', '', ['expires' => time() - 3600, 'path' => '/']);
    }
    session_regenerate_id(true);
    $_SESSION['user_id'] = $newUserId;
    flash('success', 'Account created successfully! Welcome to TrustedFundsLtd.');
    redirect('/dashboard');
}

if ($method === 'GET' && $path === '/logout') {
    unset($_SESSION['user_id'], $_SESSION['impersonating_admin']);
    flash('success', 'You have been signed out safely.');
    redirect('/login');
}

// ---------------- CLIENT DASHBOARD ROUTES ----------------

if ($method === 'GET' && $path === '/dashboard') {
    $user = require_user();
    process_due_yields((int) $user['id']);
    $user = require_user();

    $activeCapital = (float) (Database::scalar('SELECT COALESCE(SUM(amount),0) FROM investments WHERE user_id = ? AND status = 1', [$user['id']]) ?? 0);
    $activeCount = (int) (Database::scalar('SELECT COUNT(*) FROM investments WHERE user_id = ? AND status = 1', [$user['id']]) ?? 0);
    $recentTxns = Database::fetchAll('SELECT * FROM transactions WHERE user_id = ? ORDER BY id DESC LIMIT 8', [$user['id']]);
    $ranks = Database::fetchAll('SELECT * FROM rankings WHERE status = 1 ORDER BY min_invest ASC');
    $currentRank = null;
    $nextRank = null;
    foreach ($ranks as $r) {
        if ((float) $user['total_invest'] >= (float) $r['min_invest']) {
            $currentRank = $r;
        } elseif ($nextRank === null) {
            $nextRank = $r;
        }
    }
    $rankProgress = $nextRank && (float) $nextRank['min_invest'] > 0
        ? min(100, round(((float) $user['total_invest'] / (float) $nextRank['min_invest']) * 100))
        : 100;

    view('user/dashboard', [
        'title' => 'Portfolio Overview',
        'user' => $user,
        'activeCapital' => $activeCapital,
        'activeCount' => $activeCount,
        'recentTxns' => $recentTxns,
        'currentRank' => $currentRank,
        'nextRank' => $nextRank,
        'rankProgress' => $rankProgress,
    ], 'layouts/user');
    exit;
}

if ($method === 'GET' && $path === '/dashboard/plans') {
    $user = require_user();
    $plans = Database::fetchAll('SELECT * FROM plans WHERE status = 1 ORDER BY minimum_amount ASC');
    view('user/plans', ['title' => 'Investment Plans', 'user' => $user, 'plans' => $plans], 'layouts/user');
    exit;
}

if ($method === 'POST' && $path === '/dashboard/plans/allocate') {
    verify_csrf();
    $user = require_user();
    $planId = (int) ($_POST['plan_id'] ?? 0);
    $amount = round((float) ($_POST['amount'] ?? 0), 2);
    $wallet = match ($_POST['wallet_type'] ?? 'deposit') {
        'main', 'yield' => 'main',
        'referral' => 'referral',
        default => 'deposit',
    };

    $plan = Database::fetch('SELECT * FROM plans WHERE id = ? AND status = 1', [$planId]);
    if (!$plan) {
        flash('error', 'Selected strategy is not available.');
        redirect('/dashboard/plans');
    }
    if ($amount < (float) $plan['minimum_amount'] || $amount > (float) $plan['maximum_amount']) {
        flash('error', sprintf('Amount for %s must be between %s and %s.', $plan['name'], money($plan['minimum_amount']), money($plan['maximum_amount'])));
        redirect('/dashboard/plans');
    }

    $col = match ($wallet) {
        'main' => 'interest_balance',
        'referral' => 'referral_balance',
        default => 'balance',
    };
    $available = (float) $user[$col];
    if ($amount > $available) {
        flash('error', sprintf('Insufficient balance in your %s wallet (%s available).', ucfirst($wallet), money($available)));
        redirect('/dashboard/plans');
    }

    Database::transaction(function () use ($user, $plan, $amount, $wallet, $col): void {
        $now = date('Y-m-d H:i:s');
        $fresh = Database::fetch('SELECT * FROM users WHERE id = ?', [$user['id']]);
        $newWalletBal = round((float) $fresh[$col] - $amount, 2);
        $newTotalInvest = round((float) $fresh['total_invest'] + $amount, 2);

        Database::query(
            "UPDATE users SET {$col} = ?, total_invest = ?, updated_at = ? WHERE id = ?",
            [$newWalletBal, $newTotalInvest, $now, $user['id']]
        );

        $profitPerCycle = round($amount * ((float) $plan['profit_rate'] / 100), 2);
        $nextPayout = date('Y-m-d H:i:s', time() + (max(1, (int) $plan['interval_hours']) * 3600));
        $trx = trx_code('TFLINV');

        Database::query(
            'INSERT INTO investments (user_id, plan_id, amount, profit_rate, profit_per_cycle, interval_label, interval_hours, maturity, cycles_completed, is_lifetime, capital_back, status, trx_id, next_payout_at, created_at, updated_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, 0, ?, ?, 1, ?, ?, ?, ?)',
            [
                $user['id'], $plan['id'], $amount, $plan['profit_rate'], $profitPerCycle,
                $plan['interval_label'], $plan['interval_hours'], $plan['maturity'],
                $plan['is_lifetime'], $plan['is_capital_back'], $trx, $nextPayout, $now, $now,
            ]
        );

        record_transaction($user['id'], $amount, 0, $newWalletBal, '-', $wallet, 'Allocated to ' . $plan['name'] . ' strategy', $trx);
        Mailer::send(
            (int) $user['id'],
            $user['email'],
            $user['firstname'],
            'Strategy Allocation Confirmed — ' . $plan['name'],
            'Your portfolio mandate is now active.',
            'Your allocation has been processed successfully, below are the details of your transaction.',
            [
                'Transaction ID' => $trx,
                'Strategy' => $plan['name'] . ' (' . number_format((float) $plan['profit_rate'], 2) . '% ' . $plan['interval_label'] . ')',
                'Amount' => money($amount),
                'Transaction Status' => 'Active',
            ]
        );
    });

    flash('success', sprintf('Successfully allocated %s to %s!', money($amount), $plan['name']));
    redirect('/dashboard/investments');
}

if ($method === 'GET' && $path === '/dashboard/investments') {
    $user = require_user();
    $investments = Database::fetchAll(
        'SELECT i.*, p.name AS plan_name FROM investments i JOIN plans p ON p.id = i.plan_id WHERE i.user_id = ? ORDER BY i.id DESC',
        [$user['id']]
    );
    view('user/investments', ['title' => 'Active Allocations', 'user' => $user, 'investments' => $investments], 'layouts/user');
    exit;
}

if ($method === 'POST' && $path === '/dashboard/investments/settle') {
    verify_csrf();
    $user = require_user();
    $count = process_due_yields((int) $user['id']);
    flash($count > 0 ? 'success' : 'info', $count > 0 ? "Settled {$count} due yield cycle(s) into your Yield Wallet." : 'No allocation cycles are currently due for payout.');
    redirect('/dashboard/investments');
}

if ($method === 'GET' && $path === '/dashboard/deposit') {
    $user = require_user();
    $gateways = Database::fetchAll('SELECT * FROM gateways WHERE status = 1 ORDER BY id ASC');
    $deposits = Database::fetchAll(
        'SELECT f.*, g.name AS gateway_name FROM funds f JOIN gateways g ON g.id = f.gateway_id WHERE f.user_id = ? ORDER BY f.id DESC',
        [$user['id']]
    );
    view('user/deposit', ['title' => 'Deposit Funds', 'user' => $user, 'gateways' => $gateways, 'deposits' => $deposits], 'layouts/user');
    exit;
}

if ($method === 'POST' && $path === '/dashboard/deposit') {
    verify_csrf();
    $user = require_user();
    $gwId = (int) ($_POST['gateway_id'] ?? 0);
    $amount = round((float) ($_POST['amount'] ?? 0), 2);
    $proof = trim((string) ($_POST['proof_note'] ?? ''));

    $gw = Database::fetch('SELECT * FROM gateways WHERE id = ? AND status = 1', [$gwId]);
    if (!$gw || $amount < (float) $gw['min_amount'] || $amount > (float) $gw['max_amount']) {
        flash('error', __('Please select a valid payment network and enter an amount within the allowed limits.'));
        redirect('/dashboard/deposit');
    }

    // Require & validate payment proof screenshot
    $file = $_FILES['proof_image'] ?? null;
    if (!is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || empty($file['tmp_name'])) {
        flash('error', __('Please upload a screenshot of your payment (proof of payment) before submitting.'));
        redirect('/dashboard/deposit');
    }
    $size = (int) ($file['size'] ?? 0);
    if ($size <= 0 || $size > 5 * 1024 * 1024) {
        flash('error', __('Payment screenshot must be under 5 MB.'));
        redirect('/dashboard/deposit');
    }
    $tmp = (string) $file['tmp_name'];
    $mime = '';
    if (function_exists('finfo_open')) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        if ($finfo) {
            $mime = (string) finfo_file($finfo, $tmp);
            finfo_close($finfo);
        }
    }
    if ($mime === '' && function_exists('getimagesize')) {
        $info = @getimagesize($tmp);
        $mime = is_array($info) ? (string) ($info['mime'] ?? '') : '';
    }
    $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
    if (!in_array($mime, $allowedMimes, true)) {
        flash('error', __('Invalid screenshot format. Please upload a PNG, JPG, or WEBP image.'));
        redirect('/dashboard/deposit');
    }
    $rawBytes = file_get_contents($tmp);
    if ($rawBytes === false || $rawBytes === '') {
        flash('error', __('Unable to read the uploaded screenshot. Please try again.'));
        redirect('/dashboard/deposit');
    }
    $proofImageB64 = base64_encode($rawBytes);
    if ($proof === '') {
        $proof = 'Payment screenshot attached';
    }

    $charge = round((float) $gw['fixed_charge'] + ($amount * (float) $gw['percent_charge'] / 100), 2);
    $final = round($amount + $charge, 2);
    $now = date('Y-m-d H:i:s');
    $trx = trx_code('TFLDEP');
    Database::query(
        'INSERT INTO funds (user_id, gateway_id, amount, charge, final_amount, proof_note, proof_image, proof_image_mime, trx_id, status, created_at, updated_at)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 1, ?, ?)',
        [$user['id'], $gw['id'], $amount, $charge, $final, $proof, $proofImageB64, $mime, $trx, $now, $now]
    );
    $newFundId = Database::lastId();
    Mailer::send(
        (int) $user['id'],
        $user['email'],
        $user['firstname'],
        'Deposit Request Received — ' . $trx,
        "It's nice reaching you again.",
        'Your deposit request has been received successfully, below are the details of your transaction.',
        [
            'Transaction ID' => $trx,
            'Amount' => money($amount),
            'Payment Rail' => $gw['name'],
            'Transaction Status' => 'Pending verification',
        ]
    );
    Mailer::notifyAdmin(
        'New Deposit Submitted — ' . money($amount) . ' (' . $trx . ')',
        'A client submitted a new deposit request with payment proof.',
        'Please review the uploaded screenshot and approve or reject in the Admin Panel.',
        [
            'Client' => $user['firstname'] . ' ' . $user['lastname'] . ' (@' . $user['username'] . ')',
            'Email' => $user['email'],
            'Amount' => money($amount),
            'Network' => $gw['name'],
            'Reference / Note' => $proof,
            'Transaction ID' => $trx,
            'Review Deposits' => abs_url('/admin/deposits'),
            'Proof Screenshot' => abs_url('/deposits/proof/' . $newFundId),
        ]
    );
    flash('success', __('Deposit request and proof of payment submitted. Awaiting treasury verification.'));
    redirect('/dashboard/deposit');
}

if ($method === 'GET' && ($m = $match('/deposits/proof/{id}', $path))) {
    $admin = current_admin();
    $user = current_user();
    if (!$admin && !$user) {
        http_response_code(403);
        exit('Forbidden');
    }
    $fund = Database::fetch('SELECT id, user_id, proof_image, proof_image_mime FROM funds WHERE id = ?', [(int) $m['id']]);
    if (!$fund || empty($fund['proof_image'])) {
        http_response_code(404);
        exit('Not found');
    }
    if (!$admin && (int) $fund['user_id'] !== (int) $user['id']) {
        http_response_code(403);
        exit('Forbidden');
    }
    $mime = in_array($fund['proof_image_mime'], ['image/jpeg', 'image/png', 'image/webp'], true)
        ? $fund['proof_image_mime']
        : 'image/png';
    $binary = base64_decode((string) $fund['proof_image'], true);
    if ($binary === false) {
        http_response_code(404);
        exit('Not found');
    }
    header('Content-Type: ' . $mime);
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: private, max-age=86400');
    echo $binary;
    exit;
}

if ($method === 'GET' && $path === '/dashboard/withdraw') {
    $user = require_user();
    $methods = Database::fetchAll('SELECT * FROM payout_methods WHERE status = 1 ORDER BY id ASC');
    $payouts = Database::fetchAll(
        'SELECT p.*, m.name AS method_name FROM payout_logs p JOIN payout_methods m ON m.id = p.method_id WHERE p.user_id = ? ORDER BY p.id DESC',
        [$user['id']]
    );
    view('user/withdraw', ['title' => 'Withdraw Payout', 'user' => $user, 'methods' => $methods, 'payouts' => $payouts], 'layouts/user');
    exit;
}

if ($method === 'POST' && $path === '/dashboard/withdraw') {
    verify_csrf();
    $user = require_user();
    $allowedDays = array_map('trim', explode(',', (string) setting('payout_days', 'Mon,Tue,Wed,Thu,Fri,Sat,Sun')));
    if (!in_array(date('D'), $allowedDays, true)) {
        flash('error', 'Withdrawals are currently enabled on: ' . setting('payout_days'));
        redirect('/dashboard/withdraw');
    }
    $methodId = (int) ($_POST['method_id'] ?? 0);
    $rawWallet = $_POST['wallet_type'] ?? 'main';
    if (!in_array($rawWallet, ['main', 'referral'], true)) {
        flash('error', 'Withdrawals are only permitted from your Main Balance or Referral Balance.');
        redirect('/dashboard/withdraw');
    }
    $wallet = $rawWallet;
    $amount = round((float) ($_POST['amount'] ?? 0), 2);
    $dest = trim((string) ($_POST['destination'] ?? ''));

    $pm = Database::fetch('SELECT * FROM payout_methods WHERE id = ? AND status = 1', [$methodId]);
    if (!$pm || $dest === '' || $amount < (float) $pm['min_amount'] || $amount > (float) $pm['max_amount']) {
        flash('error', 'Enter a valid destination and amount within the selected payout rail limits.');
        redirect('/dashboard/withdraw');
    }

    $col = $wallet === 'referral' ? 'referral_balance' : 'interest_balance';
    if ($amount > (float) ($user[$col] ?? 0)) {
        flash('error', 'Insufficient balance in the selected withdrawable balance.');
        redirect('/dashboard/withdraw');
    }

    $charge = round((float) $pm['fixed_charge'] + ($amount * (float) $pm['percent_charge'] / 100), 2);
    $net = round(max(0, $amount - $charge), 2);

    Database::transaction(function () use ($user, $pm, $wallet, $col, $dest, $amount, $charge, $net): void {
        $now = date('Y-m-d H:i:s');
        $newBal = round((float) $user[$col] - $amount, 2);
        $trx = trx_code('TFLPAY');
        Database::query("UPDATE users SET {$col} = ?, updated_at = ? WHERE id = ?", [$newBal, $now, $user['id']]);
        Database::query(
            'INSERT INTO payout_logs (user_id, method_id, wallet_type, destination, amount, charge, net_amount, trx_id, status, created_at, updated_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1, ?, ?)',
            [$user['id'], $pm['id'], $wallet, $dest, $amount, $charge, $net, $trx, $now, $now]
        );
        record_transaction($user['id'], $amount, $charge, $newBal, '-', $wallet, 'Withdrawal request via ' . $pm['name'], $trx);
        Mailer::send(
            (int) $user['id'],
            $user['email'],
            $user['firstname'],
            'Withdrawal Application Received — ' . $trx,
            "It's nice reaching you again.",
            'Your withdrawal application has been received successfully, below are the details of your transaction.',
            [
                'Transaction ID' => $trx,
                'Amount' => money($amount),
                'Net Payout' => money($net),
                'Transaction Status' => 'Pending approval',
            ]
        );
        Mailer::notifyAdmin(
            'New Withdrawal Request — ' . money($amount) . ' (' . $trx . ')',
            'A client has submitted a withdrawal request.',
            'Please review and approve or reject in the Admin Panel.',
            [
                'Client' => $user['firstname'] . ' ' . $user['lastname'] . ' (@' . $user['username'] . ')',
                'Email' => $user['email'],
                'Method' => $pm['name'],
                'Destination' => $dest,
                'Gross Amount' => money($amount),
                'Net Payout' => money($net),
                'Review Payouts' => abs_url('/admin/payouts'),
            ]
        );
    });

    flash('success', 'Withdrawal request submitted. Funds are reserved pending approval.');
    redirect('/dashboard/withdraw');
}

if ($method === 'GET' && $path === '/dashboard/transfer') {
    $user = require_user();
    $transfers = Database::fetchAll(
        'SELECT t.*, s.username AS sender_username, r.username AS receiver_username
         FROM money_transfers t
         JOIN users s ON s.id = t.sender_id
         JOIN users r ON r.id = t.receiver_id
         WHERE t.sender_id = ? OR t.receiver_id = ?
         ORDER BY t.id DESC',
        [$user['id'], $user['id']]
    );
    view('user/transfer', ['title' => 'Internal Transfer', 'user' => $user, 'transfers' => $transfers], 'layouts/user');
    exit;
}

if ($method === 'POST' && $path === '/dashboard/transfer') {
    verify_csrf();
    $user = require_user();
    $recipientKey = trim((string) ($_POST['recipient'] ?? ''));
    $amount = round((float) ($_POST['amount'] ?? 0), 2);
    $min = (float) setting('min_transfer', 25);
    $max = (float) setting('max_transfer', 50000);
    $fee = round(($amount * (float) setting('transfer_charge', 0)) / 100, 2);
    $total = round($amount + $fee, 2);

    $recipient = Database::fetch(
        'SELECT * FROM users WHERE (LOWER(username) = LOWER(?) OR LOWER(email) = LOWER(?)) AND id != ?',
        [$recipientKey, $recipientKey, $user['id']]
    );
    if (!$recipient) {
        flash('error', 'Recipient account not found.');
        redirect('/dashboard/transfer');
    }
    if ($amount < $min || $amount > $max || $total > (float) $user['balance']) {
        flash('error', 'Check transfer limits and ensure your Deposit Wallet covers the amount plus fee.');
        redirect('/dashboard/transfer');
    }

    Database::transaction(function () use ($user, $recipient, $amount, $fee, $total): void {
        $trx = trx_code('TFLTRF');
        $senderNew = round((float) $user['balance'] - $total, 2);
        $recNew = round((float) $recipient['balance'] + $amount, 2);
        $now = date('Y-m-d H:i:s');
        Database::query('UPDATE users SET balance = ?, updated_at = ? WHERE id = ?', [$senderNew, $now, $user['id']]);
        Database::query('UPDATE users SET balance = ?, updated_at = ? WHERE id = ?', [$recNew, $now, $recipient['id']]);
        Database::query(
            'INSERT INTO money_transfers (sender_id, receiver_id, amount, charge, trx_id, created_at) VALUES (?, ?, ?, ?, ?, ?)',
            [$user['id'], $recipient['id'], $amount, $fee, $trx, $now]
        );
        record_transaction($user['id'], $amount, $fee, $senderNew, '-', 'deposit', 'Sent internal transfer to @' . $recipient['username'], $trx);
        record_transaction($recipient['id'], $amount, 0, $recNew, '+', 'deposit', 'Received internal transfer from @' . $user['username'], $trx);
        Mailer::send(
            (int) $user['id'], $user['email'], $user['firstname'],
            'Internal Transfer Sent — ' . $trx,
            'Your peer transfer has been completed.',
            'Funds were transferred from your Wallet Balance to @' . $recipient['username'] . '.',
            ['Transaction ID' => $trx, 'Amount' => money($amount), 'Fee' => money($fee), 'Status' => 'Completed']
        );
        Mailer::send(
            (int) $recipient['id'], $recipient['email'], $recipient['firstname'],
            'Internal Transfer Received — ' . $trx,
            'You received an internal transfer.',
            '@' . $user['username'] . ' sent funds to your Wallet Balance.',
            ['Transaction ID' => $trx, 'Amount' => money($amount), 'New Wallet Balance' => money($recNew)]
        );
    });

    flash('success', sprintf('Transferred %s to @%s.', money($amount), $recipient['username']));
    redirect('/dashboard/transfer');
}

if ($method === 'GET' && $path === '/dashboard/transactions') {
    $user = require_user();
    $filter = in_array($_GET['type'] ?? '', ['deposit', 'main', 'referral', 'yield'], true) ? $_GET['type'] : '';
    if ($filter !== '') {
        $transactions = Database::fetchAll('SELECT * FROM transactions WHERE user_id = ? AND balance_type = ? ORDER BY id DESC', [$user['id'], $filter]);
    } else {
        $transactions = Database::fetchAll('SELECT * FROM transactions WHERE user_id = ? ORDER BY id DESC', [$user['id']]);
    }
    view('user/transactions', ['title' => 'Transaction Ledger', 'user' => $user, 'transactions' => $transactions, 'filter' => $filter], 'layouts/user');
    exit;
}

if ($method === 'GET' && ($m = $match('/dashboard/receipt/{id}', $path))) {
    $user = require_user();
    $tx = Database::fetch('SELECT * FROM transactions WHERE id = ? AND user_id = ?', [(int) $m['id'], $user['id']]);
    if (!$tx) {
        flash('error', 'Receipt not found.');
        redirect('/dashboard/transactions');
    }
    $statusLabel = 'Completed';
    $fundStatus = Database::scalar('SELECT status FROM funds WHERE trx_id = ?', [$tx['trx_id']]);
    $payStatus = Database::scalar('SELECT status FROM payout_logs WHERE trx_id = ?', [$tx['trx_id']]);
    $st = $fundStatus ?? $payStatus;
    if ($st !== null) {
        $statusLabel = match ((int) $st) { 1 => 'Pending', 3 => 'Rejected', default => 'Completed' };
    }
    view('shared/receipt', [
        'tx' => $tx,
        'owner' => $user,
        'statusLabel' => $statusLabel,
        'backUrl' => '/dashboard/transactions',
    ], null);
    exit;
}

if ($method === 'GET' && $path === '/dashboard/notifications') {
    $user = require_user();
    $emails = Database::fetchAll('SELECT * FROM email_logs WHERE user_id = ? ORDER BY id DESC', [$user['id']]);
    $selectedId = isset($_GET['id']) ? (int) $_GET['id'] : (int) ($emails[0]['id'] ?? 0);
    $selected = null;
    foreach ($emails as $em) {
        if ((int) $em['id'] === $selectedId) {
            $selected = $em;
            break;
        }
    }
    if (!$selected && $emails) {
        $selected = $emails[0];
    }
    view('user/notifications', ['title' => 'Notifications', 'user' => $user, 'emails' => $emails, 'selected' => $selected], 'layouts/user');
    exit;
}

if ($method === 'GET' && $path === '/dashboard/referrals') {
    $user = require_user();
    $levels = Database::fetchAll('SELECT * FROM referrals WHERE commission_type = ? ORDER BY level ASC', ['invest']);
    $referrals = Database::fetchAll('SELECT firstname, lastname, username, total_deposit, total_invest, created_at FROM users WHERE referral_id = ? ORDER BY id DESC', [$user['id']]);
    $bonuses = Database::fetchAll(
        'SELECT b.*, u.username AS from_username FROM referral_bonuses b JOIN users u ON u.id = b.from_user_id WHERE b.to_user_id = ? ORDER BY b.id DESC',
        [$user['id']]
    );
    view('user/referrals', ['title' => 'Partner Referrals', 'user' => $user, 'levels' => $levels, 'referrals' => $referrals, 'bonuses' => $bonuses], 'layouts/user');
    exit;
}

if ($method === 'GET' && $path === '/dashboard/rankings') {
    $user = require_user();
    $rankings = Database::fetchAll('SELECT * FROM rankings WHERE status = 1 ORDER BY sort_order ASC');
    view('user/rankings', ['title' => 'Investor Tiers', 'user' => $user, 'rankings' => $rankings], 'layouts/user');
    exit;
}

if ($method === 'GET' && $path === '/dashboard/kyc') {
    $user = require_user();
    $submissions = Database::fetchAll('SELECT * FROM kycs WHERE user_id = ? ORDER BY id DESC', [$user['id']]);
    view('user/kyc', ['title' => 'Identity Verification', 'user' => $user, 'submissions' => $submissions], 'layouts/user');
    exit;
}

if ($method === 'POST' && $path === '/dashboard/kyc') {
    verify_csrf();
    $user = require_user();
    $phone = trim((string) ($_POST['phone'] ?? ''));
    $address = trim((string) ($_POST['full_address'] ?? ''));
    $notes = trim((string) ($_POST['notes'] ?? ''));

    if ($phone === '' || $address === '') {
        flash('error', __('Please enter your phone number and residential address.'));
        redirect('/dashboard/kyc');
    }

    $file = $_FILES['kyc_photo'] ?? null;
    if (!is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || empty($file['tmp_name'])) {
        flash('error', __('Please upload a clear picture before submitting.'));
        redirect('/dashboard/kyc');
    }
    $size = (int) ($file['size'] ?? 0);
    if ($size <= 0 || $size > 5 * 1024 * 1024) {
        flash('error', __('Picture must be under 5 MB.'));
        redirect('/dashboard/kyc');
    }
    $tmp = (string) $file['tmp_name'];
    $mime = '';
    if (function_exists('finfo_open')) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        if ($finfo) {
            $mime = (string) finfo_file($finfo, $tmp);
            finfo_close($finfo);
        }
    }
    if ($mime === '' && function_exists('getimagesize')) {
        $info = @getimagesize($tmp);
        $mime = is_array($info) ? (string) ($info['mime'] ?? '') : '';
    }
    if (!in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
        flash('error', __('Invalid image format. Please upload a PNG, JPG, or WEBP picture.'));
        redirect('/dashboard/kyc');
    }
    $rawBytes = file_get_contents($tmp);
    if ($rawBytes === false || $rawBytes === '') {
        flash('error', __('Unable to read the uploaded picture. Please try again.'));
        redirect('/dashboard/kyc');
    }
    $photoB64 = base64_encode($rawBytes);

    $now = date('Y-m-d H:i:s');
    Database::query(
        'INSERT INTO kycs (user_id, kyc_type, document_type, document_number, phone, full_address, photo_data, photo_mime, notes, status, created_at, updated_at)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 1, ?, ?)',
        [$user['id'], 'identity', 'Photo Verification', $phone, $phone, $address, $photoB64, $mime, $notes, $now, $now]
    );
    $newKycId = Database::lastId();
    Database::query('UPDATE users SET identity_verify = 1, phone = ?, updated_at = ? WHERE id = ?', [$phone, $now, $user['id']]);
    Mailer::send(
        (int) $user['id'], $user['email'], $user['firstname'],
        'Verification Submitted',
        'We received your verification details.',
        'Your simple verification (photo, address & phone number) is now under review by our team.',
        ['Phone' => $phone, 'Address' => $address, 'Status' => 'Under Review']
    );
    Mailer::notifyAdmin(
        'New KYC Submission — @' . $user['username'],
        'A client submitted verification (photo, address & phone).',
        'Please review in the Admin Panel.',
        [
            'Client' => $user['firstname'] . ' ' . $user['lastname'] . ' (@' . $user['username'] . ')',
            'Phone' => $phone,
            'Address' => $address,
            'View Photo' => abs_url('/kyc/photo/' . $newKycId),
            'Review KYC' => abs_url('/admin/kyc'),
        ]
    );
    flash('success', __('Verification submitted! Our team will review your details shortly.'));
    redirect('/dashboard/kyc');
}

if ($method === 'GET' && ($m = $match('/kyc/photo/{id}', $path))) {
    $admin = current_admin();
    $user = current_user();
    if (!$admin && !$user) {
        http_response_code(403);
        exit('Forbidden');
    }
    $kyc = Database::fetch('SELECT id, user_id, photo_data, photo_mime FROM kycs WHERE id = ?', [(int) $m['id']]);
    if (!$kyc || empty($kyc['photo_data'])) {
        http_response_code(404);
        exit('Not found');
    }
    if (!$admin && (int) $kyc['user_id'] !== (int) $user['id']) {
        http_response_code(403);
        exit('Forbidden');
    }
    $mime = in_array($kyc['photo_mime'], ['image/jpeg', 'image/png', 'image/webp'], true)
        ? $kyc['photo_mime']
        : 'image/png';
    $binary = base64_decode((string) $kyc['photo_data'], true);
    if ($binary === false) {
        http_response_code(404);
        exit('Not found');
    }
    header('Content-Type: ' . $mime);
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: private, max-age=86400');
    echo $binary;
    exit;
}

if ($method === 'GET' && $path === '/dashboard/support') {
    $user = require_user();
    $tickets = Database::fetchAll('SELECT * FROM tickets WHERE user_id = ? ORDER BY id DESC', [$user['id']]);
    view('user/support', ['title' => 'Support Tickets', 'user' => $user, 'tickets' => $tickets], 'layouts/user');
    exit;
}

if ($method === 'POST' && $path === '/dashboard/support') {
    verify_csrf();
    $user = require_user();
    $subject = trim((string) ($_POST['subject'] ?? ''));
    $priority = in_array($_POST['priority'] ?? 'Normal', ['Normal', 'High', 'Urgent'], true) ? $_POST['priority'] : 'Normal';
    $message = trim((string) ($_POST['message'] ?? ''));
    if ($subject === '' || $message === '') {
        flash('error', 'Please enter both a subject and message.');
        redirect('/dashboard/support');
    }
    $now = date('Y-m-d H:i:s');
    $code = 'TKT-' . random_int(10000, 99999);
    Database::query(
        'INSERT INTO tickets (user_id, ticket_code, subject, priority, status, last_reply, created_at) VALUES (?, ?, ?, ?, 0, ?, ?)',
        [$user['id'], $code, $subject, $priority, $now, $now]
    );
    $tid = Database::lastId();
    Database::query(
        'INSERT INTO ticket_messages (ticket_id, sender_type, sender_name, message, created_at) VALUES (?, ?, ?, ?, ?)',
        [$tid, 'user', $user['firstname'] . ' ' . $user['lastname'], $message, $now]
    );
    Mailer::send(
        (int) $user['id'], $user['email'], $user['firstname'],
        'Support Ticket Opened — ' . $code,
        'Our support desk has received your inquiry.',
        'We have logged your support ticket and will respond shortly.',
        ['Ticket Code' => $code, 'Subject' => $subject, 'Priority' => $priority]
    );
    Mailer::notifyAdmin(
        'New Support Ticket — ' . $code . ' (' . $priority . ')',
        'A client opened a new support ticket.',
        $message,
        [
            'Client' => $user['firstname'] . ' ' . $user['lastname'] . ' (@' . $user['username'] . ')',
            'Email' => $user['email'],
            'Ticket Code' => $code,
            'Subject' => $subject,
            'Open Ticket' => abs_url('/admin/tickets/' . $tid),
        ]
    );
    flash('success', 'Support ticket ' . $code . ' created.');
    redirect('/dashboard/support/' . $tid);
}

if ($method === 'GET' && ($m = $match('/dashboard/support/{id}', $path))) {
    $user = require_user();
    $ticket = Database::fetch('SELECT * FROM tickets WHERE id = ? AND user_id = ?', [(int) $m['id'], $user['id']]);
    if (!$ticket) {
        flash('error', 'Ticket not found.');
        redirect('/dashboard/support');
    }
    $messages = Database::fetchAll('SELECT * FROM ticket_messages WHERE ticket_id = ? ORDER BY id ASC', [$ticket['id']]);
    view('user/ticket-view', ['title' => 'Ticket ' . $ticket['ticket_code'], 'user' => $user, 'ticket' => $ticket, 'messages' => $messages], 'layouts/user');
    exit;
}

if ($method === 'POST' && ($m = $match('/dashboard/support/{id}/reply', $path))) {
    verify_csrf();
    $user = require_user();
    $ticket = Database::fetch('SELECT * FROM tickets WHERE id = ? AND user_id = ?', [(int) $m['id'], $user['id']]);
    $message = trim((string) ($_POST['message'] ?? ''));
    if ($ticket && $message !== '' && (int) $ticket['status'] !== 3) {
        $now = date('Y-m-d H:i:s');
        Database::query('INSERT INTO ticket_messages (ticket_id, sender_type, sender_name, message, created_at) VALUES (?, ?, ?, ?, ?)', [$ticket['id'], 'user', $user['firstname'] . ' ' . $user['lastname'], $message, $now]);
        Database::query('UPDATE tickets SET status = 2, last_reply = ? WHERE id = ?', [$now, $ticket['id']]);
        flash('success', 'Reply added to ticket.');
    }
    redirect('/dashboard/support/' . (int) $m['id']);
}

if ($method === 'GET' && $path === '/dashboard/settings') {
    $user = require_user();
    view('user/settings', ['title' => 'Account Settings', 'user' => $user], 'layouts/user');
    exit;
}

if ($method === 'POST' && $path === '/dashboard/settings/profile') {
    verify_csrf();
    $user = require_user();
    Database::query(
        'UPDATE users SET firstname = ?, lastname = ?, phone = ?, country = ?, wallet_trc20 = ?, wallet_btc = ?, wallet_eth = ?, updated_at = ? WHERE id = ?',
        [
            trim((string) ($_POST['firstname'] ?? $user['firstname'])),
            trim((string) ($_POST['lastname'] ?? $user['lastname'])),
            trim((string) ($_POST['phone'] ?? '')),
            trim((string) ($_POST['country'] ?? '')),
            trim((string) ($_POST['wallet_trc20'] ?? '')),
            trim((string) ($_POST['wallet_btc'] ?? '')),
            trim((string) ($_POST['wallet_eth'] ?? '')),
            date('Y-m-d H:i:s'),
            $user['id'],
        ]
    );
    flash('success', 'Profile and payout wallets updated.');
    redirect('/dashboard/settings');
}

if ($method === 'POST' && $path === '/dashboard/settings/password') {
    verify_csrf();
    $user = require_user();
    $current = (string) ($_POST['current_password'] ?? '');
    $new = (string) ($_POST['new_password'] ?? '');
    $confirm = (string) ($_POST['new_password_confirmation'] ?? '');
    if (!password_verify($current, $user['password'])) {
        flash('error', 'Current password is incorrect.');
        redirect('/dashboard/settings');
    }
    if (strlen($new) < 8 || $new !== $confirm) {
        flash('error', 'New password must be at least 8 characters and match confirmation.');
        redirect('/dashboard/settings');
    }
    Database::query('UPDATE users SET password = ?, updated_at = ? WHERE id = ?', [password_hash($new, PASSWORD_DEFAULT), date('Y-m-d H:i:s'), $user['id']]);
    flash('success', 'Your password has been updated.');
    redirect('/dashboard/settings');
}

if ($method === 'GET' && $path === '/dashboard/security') {
    $user = require_user();
    if (empty($_SESSION['pending_totp_secret'])) {
        $_SESSION['pending_totp_secret'] = totp_generate_secret();
    }
    view('user/security', ['title' => '2FA Security', 'user' => $user, 'pendingSecret' => $_SESSION['pending_totp_secret']], 'layouts/user');
    exit;
}

if ($method === 'POST' && $path === '/dashboard/security/enable') {
    verify_csrf();
    $user = require_user();
    $secret = (string) ($_SESSION['pending_totp_secret'] ?? '');
    $code = trim((string) ($_POST['code'] ?? ''));
    if ($secret === '' || !totp_verify($secret, $code)) {
        flash('error', 'Invalid 6-digit authenticator code. Please try again.');
        redirect('/dashboard/security');
    }
    Database::query('UPDATE users SET two_fa = 1, two_fa_secret = ?, updated_at = ? WHERE id = ?', [$secret, date('Y-m-d H:i:s'), $user['id']]);
    unset($_SESSION['pending_totp_secret']);
    flash('success', 'Two-Factor Authentication is now active on your account.');
    redirect('/dashboard/security');
}

if ($method === 'POST' && $path === '/dashboard/security/disable') {
    verify_csrf();
    $user = require_user();
    $code = trim((string) ($_POST['code'] ?? ''));
    if (!totp_verify((string) $user['two_fa_secret'], $code)) {
        flash('error', 'Invalid 6-digit code. 2FA remains enabled.');
        redirect('/dashboard/security');
    }
    Database::query("UPDATE users SET two_fa = 0, two_fa_secret = '', updated_at = ? WHERE id = ?", [date('Y-m-d H:i:s'), $user['id']]);
    flash('success', 'Two-Factor Authentication has been disabled.');
    redirect('/dashboard/security');
}

// ---------------- ADMIN ROUTES ----------------

if ($method === 'GET' && $path === '/admin/login') {
    if (current_admin()) redirect('/admin');
    if (current_user()) redirect('/dashboard');
    view('auth/admin-login', ['title' => 'Admin Console Sign In'], 'layouts/auth');
    exit;
}

if ($method === 'POST' && $path === '/admin/login') {
    verify_csrf();
    if (current_user() && !current_admin()) {
        redirect('/dashboard');
    }
    $login = trim((string) ($_POST['login'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $admin = Database::fetch(
        'SELECT * FROM admins WHERE LOWER(username) = LOWER(?) OR LOWER(email) = LOWER(?)',
        [$login, $login]
    );
    if (!$admin || !password_verify($password, $admin['password'])) {
        save_old($_POST);
        flash('error', 'Invalid administrator credentials.');
        redirect('/admin/login');
    }
    session_regenerate_id(true);
    $_SESSION['admin_id'] = (int) $admin['id'];
    Database::query('UPDATE admins SET last_login = ? WHERE id = ?', [date('Y-m-d H:i:s'), $admin['id']]);
    flash('success', 'Signed in to the TrustedFundsLtd Admin Console.');
    redirect('/admin');
}

if ($method === 'GET' && $path === '/admin/logout') {
    unset($_SESSION['admin_id']);
    redirect('/admin/login');
}

if ($method === 'GET' && $path === '/admin') {
    require_admin();
    $stats = [
        'total_users' => (int) (Database::scalar('SELECT COUNT(*) FROM users') ?? 0),
        'active_capital' => (float) (Database::scalar('SELECT COALESCE(SUM(amount),0) FROM investments WHERE status = 1') ?? 0),
        'active_investments' => (int) (Database::scalar('SELECT COUNT(*) FROM investments WHERE status = 1') ?? 0),
        'total_deposits' => (float) (Database::scalar('SELECT COALESCE(SUM(amount),0) FROM funds WHERE status = 2') ?? 0),
        'pending_deposits' => (int) (Database::scalar('SELECT COUNT(*) FROM funds WHERE status = 1') ?? 0),
        'total_payouts' => (float) (Database::scalar('SELECT COALESCE(SUM(amount),0) FROM payout_logs WHERE status = 2') ?? 0),
        'pending_payouts' => (int) (Database::scalar('SELECT COUNT(*) FROM payout_logs WHERE status = 1') ?? 0),
        'pending_kyc' => (int) (Database::scalar('SELECT COUNT(*) FROM kycs WHERE status = 1') ?? 0),
        'open_tickets' => (int) (Database::scalar('SELECT COUNT(*) FROM tickets WHERE status IN (0,2)') ?? 0),
    ];
    $pendingDeposits = Database::fetchAll(
        'SELECT f.*, u.username, g.name AS gateway_name FROM funds f JOIN users u ON u.id = f.user_id JOIN gateways g ON g.id = f.gateway_id WHERE f.status = 1 ORDER BY f.id DESC LIMIT 6'
    );
    $pendingPayouts = Database::fetchAll(
        'SELECT p.*, u.username, m.name AS method_name FROM payout_logs p JOIN users u ON u.id = p.user_id JOIN payout_methods m ON m.id = p.method_id WHERE p.status = 1 ORDER BY p.id DESC LIMIT 6'
    );
    $recentActivities = Database::fetchAll(
        'SELECT t.*, u.username FROM transactions t JOIN users u ON u.id = t.user_id ORDER BY t.id DESC LIMIT 12'
    );
    view('admin/dashboard', ['title' => 'Admin Overview', 'stats' => $stats, 'pendingDeposits' => $pendingDeposits, 'pendingPayouts' => $pendingPayouts, 'recentActivities' => $recentActivities], 'layouts/admin');
    exit;
}

if ($method === 'POST' && $path === '/admin/run-yields') {
    verify_csrf();
    require_admin();
    $count = process_due_yields();
    flash($count > 0 ? 'success' : 'info', $count > 0 ? "Processed {$count} due yield payout cycle(s)." : 'No investments are currently due.');
    redirect($_SERVER['HTTP_REFERER'] ?? '/admin');
}

if ($method === 'GET' && $path === '/admin/users') {
    require_admin();
    $search = trim((string) ($_GET['q'] ?? ''));
    if ($search !== '') {
        $like = '%' . $search . '%';
        $users = Database::fetchAll('SELECT * FROM users WHERE username LIKE ? OR email LIKE ? OR firstname LIKE ? OR lastname LIKE ? ORDER BY id DESC', [$like, $like, $like, $like]);
    } else {
        $users = Database::fetchAll('SELECT * FROM users ORDER BY id DESC');
    }
    view('admin/users', ['title' => 'Clients & Balances', 'users' => $users, 'search' => $search], 'layouts/admin');
    exit;
}

if ($method === 'GET' && ($m = $match('/admin/users/{id}', $path))) {
    require_admin();
    $client = Database::fetch('SELECT * FROM users WHERE id = ?', [(int) $m['id']]);
    if (!$client) redirect('/admin/users');
    $txns = Database::fetchAll('SELECT * FROM transactions WHERE user_id = ? ORDER BY id DESC LIMIT 40', [$client['id']]);
    view('admin/user-detail', ['title' => 'Client: @' . $client['username'], 'client' => $client, 'txns' => $txns], 'layouts/admin');
    exit;
}

if ($method === 'POST' && ($m = $match('/admin/users/{id}/update', $path))) {
    verify_csrf();
    require_admin();
    $client = Database::fetch('SELECT * FROM users WHERE id = ?', [(int) $m['id']]);
    if ($client) {
        $now = date('Y-m-d H:i:s');
        $newPass = (string) ($_POST['new_password'] ?? '');
        Database::query(
            'UPDATE users SET firstname = ?, lastname = ?, email = ?, country = ?, identity_verify = ?, updated_at = ? WHERE id = ?',
            [
                trim((string) ($_POST['firstname'] ?? $client['firstname'])),
                trim((string) ($_POST['lastname'] ?? $client['lastname'])),
                strtolower(trim((string) ($_POST['email'] ?? $client['email']))),
                trim((string) ($_POST['country'] ?? $client['country'])),
                (int) ($_POST['identity_verify'] ?? $client['identity_verify']),
                $now,
                $client['id'],
            ]
        );
        if (strlen($newPass) >= 8) {
            Database::query('UPDATE users SET password = ? WHERE id = ?', [password_hash($newPass, PASSWORD_DEFAULT), $client['id']]);
        }
        flash('success', 'Client profile updated.');
    }
    redirect('/admin/users/' . (int) $m['id']);
}

if ($method === 'POST' && ($m = $match('/admin/users/{id}/email', $path))) {
    verify_csrf();
    require_admin();
    $client = Database::fetch('SELECT * FROM users WHERE id = ?', [(int) $m['id']]);
    $subject = trim((string) ($_POST['subject'] ?? ''));
    $msg = trim((string) ($_POST['message'] ?? ''));
    if ($client && $subject !== '' && $msg !== '') {
        Mailer::send((int) $client['id'], $client['email'], $client['firstname'], $subject, "It's nice reaching you again.", $msg);
        flash('success', 'Email sent/logged to ' . $client['email']);
    }
    redirect('/admin/users/' . (int) $m['id']);
}

if ($method === 'POST' && ($m = $match('/admin/users/{id}/impersonate', $path))) {
    verify_csrf();
    require_admin();
    $client = Database::fetch('SELECT * FROM users WHERE id = ?', [(int) $m['id']]);
    if ($client) {
        $_SESSION['user_id'] = (int) $client['id'];
        $_SESSION['impersonating_admin'] = true;
        flash('info', 'Signed in as @' . $client['username'] . ' (Admin Impersonation).');
        redirect('/dashboard');
    }
    redirect('/admin/users');
}

if ($method === 'POST' && $path === '/admin/impersonate/exit') {
    verify_csrf();
    require_admin();
    unset($_SESSION['user_id'], $_SESSION['impersonating_admin']);
    flash('success', 'Returned to the Admin Console.');
    redirect('/admin/users');
}

if ($method === 'POST' && ($m = $match('/admin/users/{id}/balance', $path))) {
    verify_csrf();
    require_admin();
    $user = Database::fetch('SELECT * FROM users WHERE id = ?', [(int) $m['id']]);
    $amount = round((float) ($_POST['amount'] ?? 0), 2);
    $wallet = match ($_POST['wallet_type'] ?? 'deposit') {
        'main', 'yield' => 'main',
        'referral' => 'referral',
        default => 'deposit',
    };
    $dir = ($_POST['direction'] ?? 'credit') === 'debit' ? 'debit' : 'credit';
    if ($user && $amount > 0) {
        $col = match ($wallet) {
            'main' => 'interest_balance',
            'referral' => 'referral_balance',
            default => 'balance',
        };
        $newBal = $dir === 'credit'
            ? round((float) $user[$col] + $amount, 2)
            : round(max(0, (float) $user[$col] - $amount), 2);
        Database::query("UPDATE users SET {$col} = ?, updated_at = ? WHERE id = ?", [$newBal, date('Y-m-d H:i:s'), $user['id']]);
        record_transaction((int) $user['id'], $amount, 0, $newBal, $dir === 'credit' ? '+' : '-', $wallet, 'Admin balance adjustment (' . $dir . ')');
        flash('success', sprintf('Updated @%s %s wallet to %s.', $user['username'], $wallet, money($newBal)));
    }
    redirect('/admin/users');
}

if ($method === 'POST' && ($m = $match('/admin/users/{id}/toggle', $path))) {
    verify_csrf();
    require_admin();
    $user = Database::fetch('SELECT id, status FROM users WHERE id = ?', [(int) $m['id']]);
    if ($user) {
        $next = (int) $user['status'] === 1 ? 0 : 1;
        Database::query('UPDATE users SET status = ?, updated_at = ? WHERE id = ?', [$next, date('Y-m-d H:i:s'), $user['id']]);
        flash('success', 'Client status updated.');
    }
    redirect('/admin/users');
}

if ($method === 'POST' && ($m = $match('/admin/users/{id}/delete', $path))) {
    verify_csrf();
    require_admin();
    $uid = (int) $m['id'];
    $target = Database::fetch('SELECT id, username, email FROM users WHERE id = ?', [$uid]);
    if ($target) {
        Database::transaction(function () use ($uid): void {
            Database::query('UPDATE users SET referral_id = NULL WHERE referral_id = ?', [$uid]);
            Database::query('DELETE FROM ticket_messages WHERE ticket_id IN (SELECT id FROM tickets WHERE user_id = ?)', [$uid]);
            Database::query('DELETE FROM tickets WHERE user_id = ?', [$uid]);
            Database::query('DELETE FROM kycs WHERE user_id = ?', [$uid]);
            Database::query('DELETE FROM investments WHERE user_id = ?', [$uid]);
            Database::query('DELETE FROM funds WHERE user_id = ?', [$uid]);
            Database::query('DELETE FROM payout_logs WHERE user_id = ?', [$uid]);
            Database::query('DELETE FROM money_transfers WHERE sender_id = ? OR receiver_id = ?', [$uid, $uid]);
            Database::query('DELETE FROM referral_bonuses WHERE from_user_id = ? OR to_user_id = ?', [$uid, $uid]);
            Database::query('DELETE FROM transactions WHERE user_id = ?', [$uid]);
            Database::query('DELETE FROM email_logs WHERE user_id = ?', [$uid]);
            Database::query('DELETE FROM users WHERE id = ?', [$uid]);
        });
        if (!empty($_SESSION['user_id']) && (int) $_SESSION['user_id'] === $uid) {
            unset($_SESSION['user_id'], $_SESSION['impersonating_admin']);
        }
        flash('success', 'Deleted client account @' . $target['username'] . ' (' . $target['email'] . ') and all related records.');
    } else {
        flash('error', 'Client account not found.');
    }
    redirect('/admin/users');
}

if ($method === 'GET' && $path === '/admin/deposits') {
    require_admin();
    $deposits = Database::fetchAll(
        'SELECT f.*, u.username, g.name AS gateway_name FROM funds f JOIN users u ON u.id = f.user_id JOIN gateways g ON g.id = f.gateway_id ORDER BY f.id DESC'
    );
    view('admin/deposits', ['title' => 'Manage Deposits', 'deposits' => $deposits], 'layouts/admin');
    exit;
}

if ($method === 'POST' && ($m = $match('/admin/deposits/{id}/action', $path))) {
    verify_csrf();
    require_admin();
    $action = $_POST['action'] ?? '';
    $feedback = trim((string) ($_POST['feedback'] ?? ''));
    $fund = Database::fetch('SELECT f.*, g.name AS gateway_name FROM funds f JOIN gateways g ON g.id = f.gateway_id WHERE f.id = ?', [(int) $m['id']]);
    if ($fund && (int) $fund['status'] === 1 && in_array($action, ['approve', 'reject'], true)) {
        Database::transaction(function () use ($fund, $action, $feedback): void {
            $now = date('Y-m-d H:i:s');
            $user = Database::fetch('SELECT * FROM users WHERE id = ?', [(int) $fund['user_id']]);
            if ($action === 'approve') {
                $newBal = round((float) $user['balance'] + (float) $fund['amount'], 2);
                $newDep = round((float) $user['total_deposit'] + (float) $fund['amount'], 2);
                Database::query('UPDATE users SET balance = ?, total_deposit = ?, updated_at = ? WHERE id = ?', [$newBal, $newDep, $now, $user['id']]);
                Database::query('UPDATE funds SET status = 2, feedback = ?, updated_at = ? WHERE id = ?', [$feedback ?: 'Approved by admin', $now, $fund['id']]);
                record_transaction((int) $user['id'], (float) $fund['amount'], 0, $newBal, '+', 'deposit', 'Deposit approved via ' . $fund['gateway_name'], $fund['trx_id']);
                distribute_referral_bonus((int) $user['id'], (float) $fund['amount'], 'deposit');
                Mailer::send(
                    (int) $user['id'], $user['email'], $user['firstname'],
                    'Deposit Approved — ' . $fund['trx_id'],
                    "It's nice reaching you again.",
                    'Your deposit has been verified and credited to your Deposit Wallet.',
                    ['Transaction ID' => $fund['trx_id'], 'Amount' => money($fund['amount']), 'Transaction Status' => 'Approved']
                );
            } else {
                Database::query('UPDATE funds SET status = 3, feedback = ?, updated_at = ? WHERE id = ?', [$feedback ?: 'Rejected by admin', $now, $fund['id']]);
                Mailer::send(
                    (int) $user['id'], $user['email'], $user['firstname'],
                    'Deposit Declined — ' . $fund['trx_id'],
                    "It's nice reaching you again.",
                    'We could not verify your deposit submission. Please contact our desk for assistance.',
                    ['Transaction ID' => $fund['trx_id'], 'Amount' => money($fund['amount']), 'Transaction Status' => 'Rejected']
                );
            }
        });
        flash('success', 'Deposit marked as ' . ($action === 'approve' ? 'approved and credited.' : 'rejected.'));
    }
    redirect($_SERVER['HTTP_REFERER'] ?? '/admin/deposits');
}

if ($method === 'GET' && $path === '/admin/payouts') {
    require_admin();
    $payouts = Database::fetchAll(
        'SELECT p.*, u.username, m.name AS method_name FROM payout_logs p JOIN users u ON u.id = p.user_id JOIN payout_methods m ON m.id = p.method_id ORDER BY p.id DESC'
    );
    view('admin/payouts', ['title' => 'Manage Payouts', 'payouts' => $payouts], 'layouts/admin');
    exit;
}

if ($method === 'POST' && ($m = $match('/admin/payouts/{id}/action', $path))) {
    verify_csrf();
    require_admin();
    $action = $_POST['action'] ?? '';
    $feedback = trim((string) ($_POST['feedback'] ?? ''));
    $payout = Database::fetch('SELECT p.*, m.name AS method_name FROM payout_logs p JOIN payout_methods m ON m.id = p.method_id WHERE p.id = ?', [(int) $m['id']]);
    if ($payout && (int) $payout['status'] === 1 && in_array($action, ['approve', 'reject'], true)) {
        Database::transaction(function () use ($payout, $action, $feedback): void {
            $now = date('Y-m-d H:i:s');
            $user = Database::fetch('SELECT * FROM users WHERE id = ?', [(int) $payout['user_id']]);
            if ($action === 'approve') {
                Database::query('UPDATE payout_logs SET status = 2, feedback = ?, updated_at = ? WHERE id = ?', [$feedback ?: 'Paid by treasury desk', $now, $payout['id']]);
                Mailer::send(
                    (int) $user['id'], $user['email'], $user['firstname'],
                    'Withdrawal Approved — ' . $payout['trx_id'],
                    "It's nice reaching you again.",
                    'Your withdrawal request has been approved and dispatched, below are the details of your transaction.',
                    ['Transaction ID' => $payout['trx_id'], 'Amount' => money($payout['amount']), 'Net Payout' => money($payout['net_amount']), 'Transaction Status' => 'Approved']
                );
            } else {
                $col = match ($payout['wallet_type']) {
                    'referral' => 'referral_balance',
                    'deposit' => 'balance',
                    default => 'interest_balance',
                };
                $refunded = round((float) $user[$col] + (float) $payout['amount'], 2);
                Database::query("UPDATE users SET {$col} = ?, updated_at = ? WHERE id = ?", [$refunded, $now, $user['id']]);
                Database::query('UPDATE payout_logs SET status = 3, feedback = ?, updated_at = ? WHERE id = ?', [$feedback ?: 'Rejected and refunded', $now, $payout['id']]);
                record_transaction((int) $user['id'], (float) $payout['amount'], 0, $refunded, '+', $payout['wallet_type'], 'Refund for rejected payout ' . $payout['trx_id']);
                Mailer::send(
                    (int) $user['id'], $user['email'], $user['firstname'],
                    'Withdrawal Rejected & Refunded — ' . $payout['trx_id'],
                    "It's nice reaching you again.",
                    'Your withdrawal request could not be completed and the full amount has been returned to your wallet.',
                    ['Transaction ID' => $payout['trx_id'], 'Amount' => money($payout['amount']), 'Transaction Status' => 'Rejected & Refunded']
                );
            }
        });
        flash('success', $action === 'approve' ? 'Payout approved.' : 'Payout rejected and balance refunded to client.');
    }
    redirect($_SERVER['HTTP_REFERER'] ?? '/admin/payouts');
}

if ($method === 'GET' && $path === '/admin/plans') {
    require_admin();
    $plans = Database::fetchAll('SELECT * FROM plans ORDER BY minimum_amount ASC');
    view('admin/plans', ['title' => 'Manage Trading Plans', 'plans' => $plans], 'layouts/admin');
    exit;
}

if ($method === 'POST' && $path === '/admin/plans') {
    verify_csrf();
    require_admin();
    $hours = max(1, (int) ($_POST['interval_hours'] ?? 24));
    $label = match ($hours) { 1 => 'Hourly', 168 => 'Weekly', 720 => 'Monthly', default => 'Daily' };
    Database::query(
        'INSERT INTO plans (name, badge, strategy_tag, description, minimum_amount, maximum_amount, profit_rate, interval_label, interval_hours, maturity, is_capital_back, is_lifetime, featured, status, created_at)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0, ?, 1, ?)',
        [
            trim((string) ($_POST['name'] ?? '')),
            trim((string) ($_POST['badge'] ?? '')),
            trim((string) ($_POST['strategy_tag'] ?? 'Multi-Asset')),
            trim((string) ($_POST['description'] ?? '')),
            (float) ($_POST['minimum_amount'] ?? 100),
            (float) ($_POST['maximum_amount'] ?? 50000),
            (float) ($_POST['profit_rate'] ?? 1.0),
            $label,
            $hours,
            max(1, (int) ($_POST['maturity'] ?? 20)),
            isset($_POST['is_capital_back']) ? 1 : 0,
            isset($_POST['featured']) ? 1 : 0,
            date('Y-m-d H:i:s'),
        ]
    );
    flash('success', 'New strategy plan created.');
    redirect('/admin/plans');
}

if ($method === 'POST' && ($m = $match('/admin/plans/{id}/toggle', $path))) {
    verify_csrf();
    require_admin();
    $p = Database::fetch('SELECT id, status FROM plans WHERE id = ?', [(int) $m['id']]);
    if ($p) {
        Database::query('UPDATE plans SET status = ? WHERE id = ?', [(int) $p['status'] === 1 ? 0 : 1, $p['id']]);
        flash('success', 'Plan status updated.');
    }
    redirect('/admin/plans');
}

if ($method === 'GET' && $path === '/admin/investments') {
    require_admin();
    $investments = Database::fetchAll(
        'SELECT i.*, u.username, p.name AS plan_name FROM investments i JOIN users u ON u.id = i.user_id JOIN plans p ON p.id = i.plan_id ORDER BY i.id DESC'
    );
    view('admin/investments', ['title' => 'Active Allocations', 'investments' => $investments], 'layouts/admin');
    exit;
}

if ($method === 'GET' && $path === '/admin/kyc') {
    require_admin();
    $submissions = Database::fetchAll('SELECT k.*, u.username, u.email FROM kycs k JOIN users u ON u.id = k.user_id ORDER BY k.id DESC');
    view('admin/kyc', ['title' => 'KYC Reviews', 'submissions' => $submissions], 'layouts/admin');
    exit;
}

if ($method === 'POST' && ($m = $match('/admin/kyc/{id}/action', $path))) {
    verify_csrf();
    require_admin();
    $action = $_POST['action'] ?? '';
    $feedback = trim((string) ($_POST['feedback'] ?? ''));
    $kyc = Database::fetch('SELECT * FROM kycs WHERE id = ?', [(int) $m['id']]);
    if ($kyc && (int) $kyc['status'] === 1 && in_array($action, ['approve', 'reject'], true)) {
        $next = $action === 'approve' ? 2 : 3;
        $now = date('Y-m-d H:i:s');
        Database::query('UPDATE kycs SET status = ?, feedback = ?, updated_at = ? WHERE id = ?', [$next, $feedback, $now, $kyc['id']]);
        $col = $kyc['kyc_type'] === 'address' ? 'address_verify' : 'identity_verify';
        Database::query("UPDATE users SET {$col} = ?, updated_at = ? WHERE id = ?", [$next, $now, $kyc['user_id']]);
        $kUser = Database::fetch('SELECT * FROM users WHERE id = ?', [(int) $kyc['user_id']]);
        if ($kUser) {
            Mailer::send(
                (int) $kUser['id'], $kUser['email'], $kUser['firstname'],
                'KYC Verification ' . ($action === 'approve' ? 'Approved' : 'Rejected'),
                "It's nice reaching you again.",
                $action === 'approve' ? 'Your KYC verification has been approved.' : 'Your KYC submission was rejected. Please re-submit clear documents.',
                ['Verification Type' => ucfirst($kyc['kyc_type']), 'Document' => $kyc['document_type'], 'Status' => $action === 'approve' ? 'Verified' : 'Rejected']
            );
        }
        flash('success', 'KYC submission ' . ($action === 'approve' ? 'approved.' : 'rejected.'));
    }
    redirect('/admin/kyc');
}

if ($method === 'GET' && $path === '/admin/tickets') {
    require_admin();
    $tickets = Database::fetchAll('SELECT t.*, u.username FROM tickets t JOIN users u ON u.id = t.user_id ORDER BY t.id DESC');
    view('admin/tickets', ['title' => 'Support Tickets', 'tickets' => $tickets], 'layouts/admin');
    exit;
}

if ($method === 'GET' && ($m = $match('/admin/tickets/{id}', $path))) {
    require_admin();
    $ticket = Database::fetch('SELECT t.*, u.username FROM tickets t JOIN users u ON u.id = t.user_id WHERE t.id = ?', [(int) $m['id']]);
    if (!$ticket) redirect('/admin/tickets');
    $messages = Database::fetchAll('SELECT * FROM ticket_messages WHERE ticket_id = ? ORDER BY id ASC', [$ticket['id']]);
    view('admin/ticket-view', ['title' => 'Ticket ' . $ticket['ticket_code'], 'ticket' => $ticket, 'messages' => $messages], 'layouts/admin');
    exit;
}

if ($method === 'POST' && ($m = $match('/admin/tickets/{id}/reply', $path))) {
    verify_csrf();
    $admin = require_admin();
    $ticket = Database::fetch('SELECT * FROM tickets WHERE id = ?', [(int) $m['id']]);
    $message = trim((string) ($_POST['message'] ?? ''));
    $close = ($_POST['close'] ?? '0') === '1';
    if ($ticket && $message !== '') {
        $now = date('Y-m-d H:i:s');
        Database::query('INSERT INTO ticket_messages (ticket_id, sender_type, sender_name, message, created_at) VALUES (?, ?, ?, ?, ?)', [$ticket['id'], 'admin', $admin['name'], $message, $now]);
        Database::query('UPDATE tickets SET status = ?, last_reply = ? WHERE id = ?', [$close ? 3 : 1, $now, $ticket['id']]);
        $tUser = Database::fetch('SELECT * FROM users WHERE id = ?', [(int) $ticket['user_id']]);
        if ($tUser) {
            Mailer::send(
                (int) $tUser['id'], $tUser['email'], $tUser['firstname'],
                'Support Ticket Reply — ' . $ticket['ticket_code'],
                'Our support team replied to your ticket.',
                $message,
                ['Ticket Code' => $ticket['ticket_code'], 'Subject' => $ticket['subject'], 'Status' => $close ? 'Closed' : 'Answered']
            );
        }
        flash('success', $close ? 'Reply sent and ticket closed.' : 'Reply sent to client.');
    }
    redirect('/admin/tickets/' . (int) $m['id']);
}

if ($method === 'GET' && $path === '/admin/referrals') {
    require_admin();
    $levels = Database::fetchAll('SELECT * FROM referrals WHERE commission_type = ? ORDER BY level ASC', ['invest']);
    view('admin/referrals', ['title' => 'Referral Commission Tiers', 'levels' => $levels], 'layouts/admin');
    exit;
}

if ($method === 'POST' && $path === '/admin/referrals') {
    verify_csrf();
    require_admin();
    foreach (($_POST['levels'] ?? []) as $id => $pct) {
        Database::query('UPDATE referrals SET percent = ? WHERE id = ?', [max(0, (float) $pct), (int) $id]);
    }
    flash('success', 'Referral commission percentages saved.');
    redirect('/admin/referrals');
}

// ---------------- /mail WEBMAIL & RESEND RECEIVING WEBHOOK ----------------

if ($method === 'POST' && $path === '/mail/webhook') {
    $raw = file_get_contents('php://input');
    $payload = json_decode($raw ?: '', true);
    header('Content-Type: application/json');
    if (!is_array($payload)) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'Invalid JSON']);
        exit;
    }

    $data = is_array($payload['data'] ?? null) ? $payload['data'] : $payload;
    $emailId = (string) ($data['email_id'] ?? $data['id'] ?? '');
    $fromRaw = (string) ($data['from'] ?? 'unknown@sender.com');
    $fromName = '';
    $fromEmail = $fromRaw;
    if (preg_match('/^(.*?)<([^>]+)>/', $fromRaw, $m)) {
        $fromName = trim($m[1], " \"'");
        $fromEmail = trim($m[2]);
    }
    $toRaw = $data['to'] ?? setting('support_email', 'support@trustedfundsltd.com');
    $toEmail = is_array($toRaw) ? implode(', ', $toRaw) : (string) $toRaw;
    $subject = (string) ($data['subject'] ?? '(No Subject)');
    $text = (string) ($data['text'] ?? '');
    $html = (string) ($data['html'] ?? '');

    if ($emailId !== '' && $text === '' && $html === '') {
        $full = Mailer::fetchInboundEmail($emailId);
        if ($full) {
            $text = (string) ($full['text'] ?? '');
            $html = (string) ($full['html'] ?? '');
        }
    }

    $exists = $emailId !== '' ? (int) Database::scalar('SELECT COUNT(*) FROM inbound_emails WHERE resend_email_id = ?', [$emailId]) : 0;
    if ($exists === 0) {
        Database::query(
            'INSERT INTO inbound_emails (resend_email_id, from_email, from_name, to_email, subject, body_text, body_html, is_read, received_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, 0, ?)',
            [$emailId, $fromEmail, $fromName, $toEmail, $subject, $text, $html, date('Y-m-d H:i:s')]
        );
    }
    echo json_encode(['ok' => true, 'email_id' => $emailId]);
    exit;
}

if ($method === 'GET' && $path === '/mail') {
    require_admin();
    $tab = in_array($_GET['tab'] ?? 'inbox', ['inbox', 'sent', 'compose'], true) ? $_GET['tab'] : 'inbox';
    $inbox = Database::fetchAll('SELECT * FROM inbound_emails ORDER BY id DESC LIMIT 50');
    $sent = Database::fetchAll('SELECT * FROM email_logs ORDER BY id DESC LIMIT 50');
    $selId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

    $selectedInbox = null;
    foreach ($inbox as $in) {
        if ((int) $in['id'] === $selId) { $selectedInbox = $in; break; }
    }
    if (!$selectedInbox && $inbox) $selectedInbox = $inbox[0];

    $selectedSent = null;
    foreach ($sent as $s) {
        if ((int) $s['id'] === $selId) { $selectedSent = $s; break; }
    }
    if (!$selectedSent && $sent) $selectedSent = $sent[0];

    view('admin/mail', [
        'title' => 'Webmail (/mail)',
        'tab' => $tab,
        'inbox' => $inbox,
        'sent' => $sent,
        'selectedInbox' => $selectedInbox,
        'selectedSent' => $selectedSent,
        'replyTo' => trim((string) ($_GET['to'] ?? '')),
        'replyName' => trim((string) ($_GET['name'] ?? '')),
        'replySubject' => trim((string) ($_GET['subject'] ?? '')),
    ], 'layouts/admin');
    exit;
}

if ($method === 'POST' && $path === '/mail/send') {
    verify_csrf();
    require_admin();
    $toEmail = trim((string) ($_POST['to_email'] ?? ''));
    $toName = trim((string) ($_POST['to_name'] ?? 'Valued Client'));
    $subject = trim((string) ($_POST['subject'] ?? ''));
    $body = trim((string) ($_POST['body'] ?? ''));
    if (!filter_var($toEmail, FILTER_VALIDATE_EMAIL) || $subject === '' || $body === '') {
        flash('error', 'Please enter a valid recipient email, subject, and message.');
        redirect('/mail?tab=compose');
    }
    $id = Mailer::send(null, $toEmail, $toName, $subject, "It's nice reaching you again.", $body);
    flash('success', 'Email dispatched/logged to ' . $toEmail);
    redirect('/mail?tab=sent&id=' . $id);
}

if ($method === 'POST' && $path === '/mail/sync') {
    verify_csrf();
    require_admin();
    $items = Mailer::listInboundEmails();
    $added = 0;
    foreach ($items as $item) {
        $eid = (string) ($item['id'] ?? '');
        if ($eid === '') continue;
        $exists = (int) Database::scalar('SELECT COUNT(*) FROM inbound_emails WHERE resend_email_id = ?', [$eid]);
        if ($exists > 0) continue;
        $full = Mailer::fetchInboundEmail($eid) ?: $item;
        $fromRaw = (string) ($full['from'] ?? 'unknown@sender.com');
        $fromName = '';
        $fromEmail = $fromRaw;
        if (preg_match('/^(.*?)<([^>]+)>/', $fromRaw, $m)) {
            $fromName = trim($m[1], " \"'");
            $fromEmail = trim($m[2]);
        }
        $toRaw = $full['to'] ?? setting('support_email', 'support@trustedfundsltd.com');
        $toEmail = is_array($toRaw) ? implode(', ', $toRaw) : (string) $toRaw;
        Database::query(
            'INSERT INTO inbound_emails (resend_email_id, from_email, from_name, to_email, subject, body_text, body_html, is_read, received_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, 0, ?)',
            [$eid, $fromEmail, $fromName, $toEmail, (string) ($full['subject'] ?? '(No Subject)'), (string) ($full['text'] ?? ''), (string) ($full['html'] ?? ''), date('Y-m-d H:i:s')]
        );
        $added++;
    }
    flash($added > 0 ? 'success' : 'info', $added > 0 ? "Synced {$added} new inbound email(s) from Resend." : 'Inbox is up to date (or RESEND_API_KEY not yet set).');
    redirect('/mail?tab=inbox');
}

if ($method === 'GET' && $path === '/admin/emails') {
    require_admin();
    $settings = Database::fetch('SELECT * FROM settings WHERE id = 1') ?: [];
    $clients = Database::fetchAll('SELECT id, firstname, lastname, email FROM users ORDER BY id ASC');
    $emails = Database::fetchAll('SELECT * FROM email_logs ORDER BY id DESC LIMIT 40');
    $selectedId = isset($_GET['id']) ? (int) $_GET['id'] : (int) ($emails[0]['id'] ?? 0);
    $selected = null;
    foreach ($emails as $em) {
        if ((int) $em['id'] === $selectedId) {
            $selected = $em;
            break;
        }
    }
    if (!$selected && $emails) {
        $selected = $emails[0];
    }
    view('admin/emails', [
        'title' => 'Email Notifications & Banner',
        'settings' => $settings,
        'clients' => $clients,
        'emails' => $emails,
        'selected' => $selected,
    ], 'layouts/admin');
    exit;
}

if ($method === 'POST' && $path === '/admin/banner') {
    verify_csrf();
    require_admin();
    Database::query(
        'UPDATE settings SET banner_title = ?, banner_message = ?, banner_active = ?, updated_at = ? WHERE id = 1',
        [
            trim((string) ($_POST['banner_title'] ?? 'Notification')),
            trim((string) ($_POST['banner_message'] ?? '')),
            isset($_POST['banner_active']) ? 1 : 0,
            date('Y-m-d H:i:s'),
        ]
    );
    flash('success', 'Client Command Center notification banner updated.');
    redirect('/admin/emails');
}

if ($method === 'POST' && $path === '/admin/emails/test') {
    verify_csrf();
    require_admin();
    $client = Database::fetch('SELECT * FROM users WHERE id = ?', [(int) ($_POST['user_id'] ?? 0)]);
    if ($client) {
        $subject = trim((string) ($_POST['subject'] ?? 'Account Notification'));
        $amount = trim((string) ($_POST['amount'] ?? '$550.00'));
        $statusLabel = trim((string) ($_POST['status_label'] ?? 'Pending approval'));
        $trx = trx_code('TFL');
        $emailId = Mailer::send(
            (int) $client['id'],
            $client['email'],
            $client['firstname'],
            $subject . ' — ' . $trx,
            "It's nice reaching you again.",
            'Your transaction notification has been generated successfully, below are the details of your transaction.',
            [
                'Transaction ID' => $trx,
                'Amount' => $amount,
                'Transaction Status' => $statusLabel,
            ]
        );
        flash('success', 'Branded obsidian-and-gold email preview generated.');
        redirect('/admin/emails?id=' . $emailId);
    }
    redirect('/admin/emails');
}

if ($method === 'GET' && ($m = $match('/admin/receipt/{id}', $path))) {
    require_admin();
    $tx = Database::fetch('SELECT * FROM transactions WHERE id = ?', [(int) $m['id']]);
    if (!$tx) redirect('/admin');
    $owner = Database::fetch('SELECT * FROM users WHERE id = ?', [(int) $tx['user_id']]);
    view('shared/receipt', [
        'tx' => $tx,
        'owner' => $owner,
        'statusLabel' => 'Completed',
        'backUrl' => '/admin',
    ], null);
    exit;
}

if ($method === 'GET' && $path === '/admin/gateways') {
    require_admin();
    $gateways = Database::fetchAll('SELECT * FROM gateways ORDER BY id ASC');
    $methods = Database::fetchAll('SELECT * FROM payout_methods ORDER BY id ASC');
    view('admin/gateways', ['title' => 'Gateways & Payout Methods', 'gateways' => $gateways, 'methods' => $methods], 'layouts/admin');
    exit;
}

if ($method === 'POST' && $path === '/admin/gateways') {
    verify_csrf();
    require_admin();
    $name = trim((string) ($_POST['name'] ?? ''));
    $code = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $name)) . '-' . random_int(10, 99);
    Database::query(
        'INSERT INTO gateways (name, code, currency, network, wallet_address, min_amount, max_amount, fixed_charge, percent_charge, instructions, status) VALUES (?, ?, ?, ?, ?, ?, ?, 0, 0, ?, 1)',
        [$name, $code, strtoupper(trim((string) ($_POST['currency'] ?? 'USD'))), trim((string) ($_POST['network'] ?? '')), trim((string) ($_POST['wallet_address'] ?? '')), (float) ($_POST['min_amount'] ?? 50), (float) ($_POST['max_amount'] ?? 250000), trim((string) ($_POST['instructions'] ?? ''))]
    );
    flash('success', 'Deposit gateway added.');
    redirect('/admin/gateways');
}

if ($method === 'POST' && ($m = $match('/admin/gateways/{id}/update', $path))) {
    verify_csrf();
    require_admin();
    Database::query('UPDATE gateways SET wallet_address = ?, min_amount = ? WHERE id = ?', [trim((string) ($_POST['wallet_address'] ?? '')), (float) ($_POST['min_amount'] ?? 50), (int) $m['id']]);
    flash('success', 'Deposit gateway updated.');
    redirect('/admin/gateways');
}

if ($method === 'POST' && ($m = $match('/admin/gateways/{id}/toggle', $path))) {
    verify_csrf();
    require_admin();
    $g = Database::fetch('SELECT id, status FROM gateways WHERE id = ?', [(int) $m['id']]);
    if ($g) Database::query('UPDATE gateways SET status = ? WHERE id = ?', [(int) $g['status'] === 1 ? 0 : 1, $g['id']]);
    redirect('/admin/gateways');
}

if ($method === 'POST' && $path === '/admin/payout-methods') {
    verify_csrf();
    require_admin();
    Database::query(
        'INSERT INTO payout_methods (name, network, min_amount, max_amount, fixed_charge, percent_charge, processing_time, status) VALUES (?, ?, ?, ?, ?, ?, ?, 1)',
        [trim((string) ($_POST['name'] ?? '')), trim((string) ($_POST['network'] ?? '')), (float) ($_POST['min_amount'] ?? 50), (float) ($_POST['max_amount'] ?? 100000), (float) ($_POST['fixed_charge'] ?? 2), (float) ($_POST['percent_charge'] ?? 1), trim((string) ($_POST['processing_time'] ?? 'Within 2-12 hours'))]
    );
    flash('success', 'Payout method added.');
    redirect('/admin/gateways');
}

if ($method === 'POST' && ($m = $match('/admin/payout-methods/{id}/toggle', $path))) {
    verify_csrf();
    require_admin();
    $pm = Database::fetch('SELECT id, status FROM payout_methods WHERE id = ?', [(int) $m['id']]);
    if ($pm) Database::query('UPDATE payout_methods SET status = ? WHERE id = ?', [(int) $pm['status'] === 1 ? 0 : 1, $pm['id']]);
    redirect('/admin/gateways');
}

if ($method === 'GET' && $path === '/admin/rankings') {
    require_admin();
    $rankings = Database::fetchAll('SELECT * FROM rankings ORDER BY sort_order ASC, id ASC');
    view('admin/rankings', ['title' => 'Investor Tiers', 'rankings' => $rankings], 'layouts/admin');
    exit;
}

if ($method === 'POST' && $path === '/admin/rankings') {
    verify_csrf();
    require_admin();
    $nextOrder = (int) (Database::scalar('SELECT COALESCE(MAX(sort_order),0) + 1 FROM rankings') ?? 1);
    Database::query(
        'INSERT INTO rankings (rank_name, rank_label, min_invest, min_deposit, min_earning, bonus_reward, description, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1)',
        [trim((string) ($_POST['rank_name'] ?? '')), trim((string) ($_POST['rank_label'] ?? '')), (float) ($_POST['min_invest'] ?? 0), (float) ($_POST['min_deposit'] ?? 0), (float) ($_POST['min_earning'] ?? 0), (float) ($_POST['bonus_reward'] ?? 0), trim((string) ($_POST['description'] ?? '')), $nextOrder]
    );
    flash('success', 'Investor tier created.');
    redirect('/admin/rankings');
}

if ($method === 'POST' && ($m = $match('/admin/rankings/{id}/toggle', $path))) {
    verify_csrf();
    require_admin();
    $r = Database::fetch('SELECT id, status FROM rankings WHERE id = ?', [(int) $m['id']]);
    if ($r) Database::query('UPDATE rankings SET status = ? WHERE id = ?', [(int) $r['status'] === 1 ? 0 : 1, $r['id']]);
    redirect('/admin/rankings');
}

if ($method === 'GET' && $path === '/admin/transactions') {
    require_admin();
    $transactions = Database::fetchAll('SELECT t.*, u.username FROM transactions t JOIN users u ON u.id = t.user_id ORDER BY t.id DESC LIMIT 100');
    $bonuses = Database::fetchAll('SELECT b.*, fu.username AS from_username, tu.username AS to_username FROM referral_bonuses b JOIN users fu ON fu.id = b.from_user_id JOIN users tu ON tu.id = b.to_user_id ORDER BY b.id DESC LIMIT 60');
    view('admin/transactions', ['title' => 'Global Ledger & Commissions', 'transactions' => $transactions, 'bonuses' => $bonuses], 'layouts/admin');
    exit;
}

if ($method === 'GET' && $path === '/admin/blog') {
    require_admin();
    $posts = Database::fetchAll('SELECT * FROM blogs ORDER BY id DESC');
    view('admin/blog', ['title' => 'Blog & Insights', 'posts' => $posts], 'layouts/admin');
    exit;
}

if ($method === 'POST' && $path === '/admin/blog') {
    verify_csrf();
    require_admin();
    $title = trim((string) ($_POST['title'] ?? ''));
    $slug = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $title));
    Database::query(
        'INSERT INTO blogs (title, slug, category, image, excerpt, body, status, created_at) VALUES (?, ?, ?, ?, ?, ?, 1, ?)',
        [$title, $slug, trim((string) ($_POST['category'] ?? 'Market Insights')), '/assets/img/how-it-works.jpg', trim((string) ($_POST['excerpt'] ?? '')), trim((string) ($_POST['body'] ?? '')), date('Y-m-d H:i:s')]
    );
    flash('success', 'Article published.');
    redirect('/admin/blog');
}

if ($method === 'POST' && ($m = $match('/admin/blog/{id}/toggle', $path))) {
    verify_csrf();
    require_admin();
    $b = Database::fetch('SELECT id, status FROM blogs WHERE id = ?', [(int) $m['id']]);
    if ($b) Database::query('UPDATE blogs SET status = ? WHERE id = ?', [(int) $b['status'] === 1 ? 0 : 1, $b['id']]);
    redirect('/admin/blog');
}

if ($method === 'GET' && $path === '/admin/staff') {
    $currentAdmin = require_admin();
    $staff = Database::fetchAll('SELECT * FROM admins ORDER BY id ASC');
    view('admin/staff', ['title' => 'Admin Staff', 'staff' => $staff, 'currentAdmin' => $currentAdmin], 'layouts/admin');
    exit;
}

if ($method === 'POST' && $path === '/admin/staff') {
    verify_csrf();
    require_admin();
    $name = trim((string) ($_POST['name'] ?? ''));
    $username = preg_replace('/[^a-zA-Z0-9_]/', '', trim((string) ($_POST['username'] ?? '')));
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $role = in_array($_POST['role'] ?? 'manager', ['manager', 'support', 'superadmin'], true) ? $_POST['role'] : 'manager';
    $pass = (string) ($_POST['password'] ?? '');
    if ($name !== '' && strlen($username) >= 3 && filter_var($email, FILTER_VALIDATE_EMAIL) && strlen($pass) >= 8) {
        Database::query('INSERT INTO admins (name, username, email, password, role, status, created_at) VALUES (?, ?, ?, ?, ?, 1, ?)', [$name, $username, $email, password_hash($pass, PASSWORD_DEFAULT), $role, date('Y-m-d H:i:s')]);
        flash('success', 'Admin staff account created.');
    } else {
        flash('error', 'Provide valid name, username, email, and min 8-char password.');
    }
    redirect('/admin/staff');
}

if ($method === 'POST' && ($m = $match('/admin/staff/{id}/toggle', $path))) {
    verify_csrf();
    $currentAdmin = require_admin();
    if ((int) $m['id'] !== (int) $currentAdmin['id']) {
        $st = Database::fetch('SELECT id, status FROM admins WHERE id = ?', [(int) $m['id']]);
        if ($st) Database::query('UPDATE admins SET status = ? WHERE id = ?', [(int) $st['status'] === 1 ? 0 : 1, $st['id']]);
    }
    redirect('/admin/staff');
}

if ($method === 'POST' && $path === '/admin/emails/broadcast') {
    verify_csrf();
    require_admin();
    $subject = trim((string) ($_POST['subject'] ?? ''));
    $intro = trim((string) ($_POST['intro'] ?? ''));
    $body = trim((string) ($_POST['body'] ?? ''));
    if ($subject !== '' && $body !== '') {
        $clients = Database::fetchAll('SELECT id, firstname, email FROM users WHERE status = 1');
        foreach ($clients as $c) {
            Mailer::send((int) $c['id'], $c['email'], $c['firstname'], $subject, $intro, $body);
        }
        flash('success', sprintf('Broadcast sent/logged to %d active client(s).', count($clients)));
    }
    redirect('/admin/emails');
}

if ($method === 'GET' && $path === '/admin/messages') {
    require_admin();
    $messages = Database::fetchAll('SELECT * FROM contact_messages ORDER BY id DESC');
    $subscribers = Database::fetchAll('SELECT * FROM subscribers ORDER BY id DESC');
    view('admin/messages', ['title' => 'Inbox & Subscribers', 'messages' => $messages, 'subscribers' => $subscribers], 'layouts/admin');
    exit;
}

if ($method === 'GET' && $path === '/admin/settings') {
    require_admin();
    $settings = Database::fetch('SELECT * FROM settings WHERE id = 1');
    view('admin/settings', ['title' => 'Platform Settings', 'settings' => $settings], 'layouts/admin');
    exit;
}

if ($method === 'POST' && $path === '/admin/settings') {
    verify_csrf();
    require_admin();
    $langs = array_keys(available_languages());
    $defLang = (string) ($_POST['default_lang'] ?? 'auto');
    if ($defLang !== 'auto' && !in_array($defLang, $langs, true)) {
        $defLang = 'auto';
    }
    Database::query(
        'UPDATE settings SET site_title=?, site_domain=?, tagline=?, support_email=?, support_phone=?, office_address=?, currency=?, currency_symbol=?, min_transfer=?, max_transfer=?, transfer_charge=?, joining_bonus=?, payout_days=?, default_lang=?, joining_bonus_enabled=?, investment_commission=?, registration_enabled=?, updated_at=? WHERE id = 1',
        [
            trim((string) ($_POST['site_title'] ?? 'TrustedFundsLtd')),
            trim((string) ($_POST['site_domain'] ?? 'trustedfundsltd.com')),
            trim((string) ($_POST['tagline'] ?? '')),
            trim((string) ($_POST['support_email'] ?? 'support@trustedfundsltd.com')),
            trim((string) ($_POST['support_phone'] ?? '')),
            trim((string) ($_POST['office_address'] ?? '')),
            trim((string) ($_POST['currency'] ?? 'USD')),
            trim((string) ($_POST['currency_symbol'] ?? '$')),
            (float) ($_POST['min_transfer'] ?? 25),
            (float) ($_POST['max_transfer'] ?? 50000),
            (float) ($_POST['transfer_charge'] ?? 0.5),
            (float) ($_POST['joining_bonus'] ?? 0),
            trim((string) ($_POST['payout_days'] ?? 'Mon,Tue,Wed,Thu,Fri,Sat,Sun')),
            $defLang,
            isset($_POST['joining_bonus_enabled']) ? 1 : 0,
            isset($_POST['investment_commission']) ? 1 : 0,
            isset($_POST['registration_enabled']) ? 1 : 0,
            date('Y-m-d H:i:s'),
        ]
    );
    flash('success', 'Platform settings updated.');
    redirect('/admin/settings');
}

// 404 fallback
http_response_code(404);
view('public/legal', [
    'title' => 'Page Not Found',
    'heading' => '404 — Page Not Found',
    'sections' => [
        ['title' => 'We could not locate that route.', 'body' => 'Use the top navigation bar to return to the TrustedFundsLtd homepage or sign in to your dashboard.'],
    ],
], 'layouts/public');
