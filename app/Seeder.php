<?php
declare(strict_types=1);

namespace App;

use PDO;

final class Seeder
{
    public static function migrateAndSeed(PDO $pdo): void
    {
        $schema = <<<SQL
CREATE TABLE IF NOT EXISTS settings (
    id INTEGER PRIMARY KEY,
    site_title TEXT NOT NULL,
    site_domain TEXT NOT NULL,
    tagline TEXT NOT NULL,
    support_email TEXT NOT NULL,
    support_phone TEXT DEFAULT '',
    office_address TEXT DEFAULT '',
    currency TEXT NOT NULL DEFAULT 'USD',
    currency_symbol TEXT NOT NULL DEFAULT '$',
    min_transfer REAL NOT NULL DEFAULT 25.00,
    max_transfer REAL NOT NULL DEFAULT 50000.00,
    transfer_charge REAL NOT NULL DEFAULT 0.50,
    joining_bonus REAL NOT NULL DEFAULT 15.00,
    joining_bonus_enabled INTEGER NOT NULL DEFAULT 1,
    investment_commission INTEGER NOT NULL DEFAULT 1,
    deposit_commission INTEGER NOT NULL DEFAULT 0,
    registration_enabled INTEGER NOT NULL DEFAULT 1,
    maintenance_mode INTEGER NOT NULL DEFAULT 0,
    payout_days TEXT NOT NULL DEFAULT 'Mon,Tue,Wed,Thu,Fri,Sat,Sun',
    banner_title TEXT NOT NULL DEFAULT 'Notification',
    banner_message TEXT NOT NULL DEFAULT 'Welcome to your TrustedFundsLtd Command Center. All multi-asset settlement desks are operating normally.',
    banner_active INTEGER NOT NULL DEFAULT 1,
    updated_at TEXT
);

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

CREATE TABLE IF NOT EXISTS admins (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    username TEXT NOT NULL UNIQUE,
    email TEXT NOT NULL UNIQUE,
    password TEXT NOT NULL,
    role TEXT NOT NULL DEFAULT 'superadmin',
    status INTEGER NOT NULL DEFAULT 1,
    last_login TEXT,
    created_at TEXT
);

CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    firstname TEXT NOT NULL,
    lastname TEXT NOT NULL,
    username TEXT NOT NULL UNIQUE,
    email TEXT NOT NULL UNIQUE,
    phone TEXT DEFAULT '',
    country TEXT DEFAULT 'United States',
    referral_id INTEGER DEFAULT NULL,
    balance REAL NOT NULL DEFAULT 0.00,
    interest_balance REAL NOT NULL DEFAULT 0.00,
    total_invest REAL NOT NULL DEFAULT 0.00,
    total_deposit REAL NOT NULL DEFAULT 0.00,
    total_interest_balance REAL NOT NULL DEFAULT 0.00,
    identity_verify INTEGER NOT NULL DEFAULT 0,
    address_verify INTEGER NOT NULL DEFAULT 0,
    status INTEGER NOT NULL DEFAULT 1,
    wallet_trc20 TEXT DEFAULT '',
    wallet_btc TEXT DEFAULT '',
    wallet_eth TEXT DEFAULT '',
    two_fa INTEGER NOT NULL DEFAULT 0,
    two_fa_secret TEXT DEFAULT '',
    password TEXT NOT NULL,
    last_login TEXT,
    created_at TEXT,
    updated_at TEXT
);

CREATE TABLE IF NOT EXISTS plans (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    badge TEXT DEFAULT '',
    strategy_tag TEXT DEFAULT 'Multi-Asset',
    description TEXT DEFAULT '',
    minimum_amount REAL NOT NULL DEFAULT 100.00,
    maximum_amount REAL NOT NULL DEFAULT 50000.00,
    profit_rate REAL NOT NULL DEFAULT 1.00,
    interval_label TEXT NOT NULL DEFAULT 'Daily',
    interval_hours INTEGER NOT NULL DEFAULT 24,
    maturity INTEGER NOT NULL DEFAULT 20,
    is_capital_back INTEGER NOT NULL DEFAULT 1,
    is_lifetime INTEGER NOT NULL DEFAULT 0,
    featured INTEGER NOT NULL DEFAULT 0,
    status INTEGER NOT NULL DEFAULT 1,
    created_at TEXT
);

CREATE TABLE IF NOT EXISTS investments (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    plan_id INTEGER NOT NULL,
    amount REAL NOT NULL,
    profit_rate REAL NOT NULL,
    profit_per_cycle REAL NOT NULL,
    interval_label TEXT NOT NULL,
    interval_hours INTEGER NOT NULL,
    maturity INTEGER NOT NULL,
    cycles_completed INTEGER NOT NULL DEFAULT 0,
    is_lifetime INTEGER NOT NULL DEFAULT 0,
    capital_back INTEGER NOT NULL DEFAULT 1,
    status INTEGER NOT NULL DEFAULT 1,
    trx_id TEXT NOT NULL,
    last_payout_at TEXT,
    next_payout_at TEXT NOT NULL,
    created_at TEXT,
    updated_at TEXT,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (plan_id) REFERENCES plans(id)
);

CREATE TABLE IF NOT EXISTS gateways (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    code TEXT NOT NULL UNIQUE,
    currency TEXT NOT NULL,
    network TEXT DEFAULT '',
    wallet_address TEXT NOT NULL,
    min_amount REAL NOT NULL DEFAULT 50.00,
    max_amount REAL NOT NULL DEFAULT 250000.00,
    fixed_charge REAL NOT NULL DEFAULT 0.00,
    percent_charge REAL NOT NULL DEFAULT 0.00,
    instructions TEXT DEFAULT '',
    status INTEGER NOT NULL DEFAULT 1
);

CREATE TABLE IF NOT EXISTS funds (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    gateway_id INTEGER NOT NULL,
    amount REAL NOT NULL,
    charge REAL NOT NULL DEFAULT 0.00,
    final_amount REAL NOT NULL,
    proof_note TEXT DEFAULT '',
    feedback TEXT DEFAULT '',
    trx_id TEXT NOT NULL,
    status INTEGER NOT NULL DEFAULT 1,
    created_at TEXT,
    updated_at TEXT,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (gateway_id) REFERENCES gateways(id)
);

CREATE TABLE IF NOT EXISTS payout_methods (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    network TEXT DEFAULT '',
    min_amount REAL NOT NULL DEFAULT 25.00,
    max_amount REAL NOT NULL DEFAULT 100000.00,
    fixed_charge REAL NOT NULL DEFAULT 2.00,
    percent_charge REAL NOT NULL DEFAULT 1.00,
    processing_time TEXT DEFAULT 'Within 2–12 hours',
    status INTEGER NOT NULL DEFAULT 1
);

CREATE TABLE IF NOT EXISTS payout_logs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    method_id INTEGER NOT NULL,
    wallet_type TEXT NOT NULL DEFAULT 'yield',
    destination TEXT NOT NULL,
    amount REAL NOT NULL,
    charge REAL NOT NULL DEFAULT 0.00,
    net_amount REAL NOT NULL,
    feedback TEXT DEFAULT '',
    trx_id TEXT NOT NULL,
    status INTEGER NOT NULL DEFAULT 1,
    created_at TEXT,
    updated_at TEXT,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (method_id) REFERENCES payout_methods(id)
);

CREATE TABLE IF NOT EXISTS money_transfers (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    sender_id INTEGER NOT NULL,
    receiver_id INTEGER NOT NULL,
    amount REAL NOT NULL,
    charge REAL NOT NULL DEFAULT 0.00,
    trx_id TEXT NOT NULL,
    created_at TEXT
);

CREATE TABLE IF NOT EXISTS transactions (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    amount REAL NOT NULL,
    charge REAL NOT NULL DEFAULT 0.00,
    final_balance REAL NOT NULL,
    trx_type TEXT NOT NULL,
    balance_type TEXT NOT NULL,
    remarks TEXT NOT NULL,
    trx_id TEXT NOT NULL,
    created_at TEXT,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE IF NOT EXISTS referrals (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    commission_type TEXT NOT NULL DEFAULT 'invest',
    level INTEGER NOT NULL,
    percent REAL NOT NULL
);

CREATE TABLE IF NOT EXISTS referral_bonuses (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    from_user_id INTEGER NOT NULL,
    to_user_id INTEGER NOT NULL,
    level INTEGER NOT NULL,
    amount REAL NOT NULL,
    main_balance REAL NOT NULL,
    trx_id TEXT NOT NULL,
    type TEXT NOT NULL,
    remarks TEXT NOT NULL,
    created_at TEXT
);

CREATE TABLE IF NOT EXISTS rankings (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    rank_name TEXT NOT NULL,
    rank_label TEXT NOT NULL,
    min_invest REAL NOT NULL DEFAULT 0,
    min_deposit REAL NOT NULL DEFAULT 0,
    min_earning REAL NOT NULL DEFAULT 0,
    bonus_reward REAL NOT NULL DEFAULT 0,
    description TEXT DEFAULT '',
    sort_order INTEGER NOT NULL DEFAULT 1,
    status INTEGER NOT NULL DEFAULT 1
);

CREATE TABLE IF NOT EXISTS kycs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    kyc_type TEXT NOT NULL,
    document_type TEXT NOT NULL,
    document_number TEXT NOT NULL,
    full_address TEXT DEFAULT '',
    notes TEXT DEFAULT '',
    status INTEGER NOT NULL DEFAULT 1,
    feedback TEXT DEFAULT '',
    created_at TEXT,
    updated_at TEXT,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE IF NOT EXISTS tickets (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    ticket_code TEXT NOT NULL UNIQUE,
    subject TEXT NOT NULL,
    priority TEXT NOT NULL DEFAULT 'Normal',
    status INTEGER NOT NULL DEFAULT 0,
    last_reply TEXT,
    created_at TEXT,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE IF NOT EXISTS ticket_messages (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    ticket_id INTEGER NOT NULL,
    sender_type TEXT NOT NULL,
    sender_name TEXT NOT NULL,
    message TEXT NOT NULL,
    created_at TEXT,
    FOREIGN KEY (ticket_id) REFERENCES tickets(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS contact_messages (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    email TEXT NOT NULL,
    subject TEXT NOT NULL,
    message TEXT NOT NULL,
    created_at TEXT
);

CREATE TABLE IF NOT EXISTS subscribers (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    email TEXT NOT NULL UNIQUE,
    created_at TEXT
);

CREATE TABLE IF NOT EXISTS faqs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    category TEXT NOT NULL DEFAULT 'General',
    question TEXT NOT NULL,
    answer TEXT NOT NULL,
    sort_order INTEGER NOT NULL DEFAULT 1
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
SQL;

        $pdo->exec($schema);
        self::seedData($pdo);
    }

    public static function seedData(PDO $pdo): void
    {
        $now = date('Y-m-d H:i:s');

        // Settings
        $pdo->prepare(
            'INSERT INTO settings (id, site_title, site_domain, tagline, support_email, support_phone, office_address, currency, currency_symbol, min_transfer, max_transfer, transfer_charge, joining_bonus, joining_bonus_enabled, investment_commission, deposit_commission, registration_enabled, maintenance_mode, payout_days, updated_at)
             VALUES (1, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        )->execute([
            'TrustedFundsLtd',
            'trustedfundsltd.com',
            'Institutional Crypto & Multi-Asset Trading Infrastructure',
            'support@trustedfundsltd.com',
            '+44 20 7946 0821',
            '30 St Mary Axe, Bishopsgate, London EC3A 8EP, United Kingdom',
            'USD',
            '$',
            25.00,
            50000.00,
            0.50,
            15.00,
            1,
            1,
            0,
            1,
            0,
            'Mon,Tue,Wed,Thu,Fri,Sat,Sun',
            $now,
        ]);

        // Admin account (shared test password with demo user)
        $sharedPass = password_hash('Trusted@2026!', PASSWORD_DEFAULT);
        $pdo->prepare(
            'INSERT INTO admins (name, username, email, password, role, status, last_login, created_at)
             VALUES (?, ?, ?, ?, ?, 1, ?, ?)'
        )->execute([
            'Platform Administrator',
            'admin',
            'admin@trustedfundsltd.com',
            $sharedPass,
            'superadmin',
            $now,
            $now,
        ]);

        // Demo users
        $userPass = $sharedPass;
        $pdo->prepare(
            'INSERT INTO users (firstname, lastname, username, email, phone, country, balance, interest_balance, total_invest, total_deposit, total_interest_balance, identity_verify, address_verify, status, wallet_trc20, password, last_login, created_at, updated_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1, ?, ?, ?, ?, ?)'
        )->execute([
            'Elena', 'Mercer', 'elena_m', 'demo@trustedfundsltd.com', '+44 7700 900142', 'United Kingdom',
            4250.00, 1680.50, 12500.00, 16750.00, 3420.50, 2, 2, 'TNa8xDemoWalletTRC20Placeholder99', $userPass,
            $now, date('Y-m-d H:i:s', strtotime('-45 days')), $now,
        ]);
        $demoUserId = (int) $pdo->lastInsertId();

        $pdo->prepare(
            'INSERT INTO users (firstname, lastname, username, email, phone, country, referral_id, balance, interest_balance, total_invest, total_deposit, total_interest_balance, identity_verify, address_verify, status, password, last_login, created_at, updated_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1, ?, ?, ?, ?)'
        )->execute([
            'Marcus', 'Chen', 'marcus_c', 'marcus@example.com', '+1 415 555 0198', 'United States', $demoUserId,
            1800.00, 420.00, 5000.00, 6800.00, 910.00, 2, 0, $userPass,
            date('Y-m-d H:i:s', strtotime('-2 days')), date('Y-m-d H:i:s', strtotime('-28 days')), $now,
        ]);
        $marcusId = (int) $pdo->lastInsertId();

        $pdo->prepare(
            'INSERT INTO users (firstname, lastname, username, email, phone, country, referral_id, balance, interest_balance, total_invest, total_deposit, total_interest_balance, identity_verify, address_verify, status, password, last_login, created_at, updated_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1, ?, ?, ?, ?)'
        )->execute([
            'Amara', 'Okafor', 'amara_o', 'amara@example.com', '+44 7700 900419', 'United Kingdom', $marcusId,
            640.00, 95.00, 2500.00, 3140.00, 195.00, 1, 0, $userPass,
            date('Y-m-d H:i:s', strtotime('-5 hours')), date('Y-m-d H:i:s', strtotime('-14 days')), $now,
        ]);
        $amaraId = (int) $pdo->lastInsertId();

        // Trading / Allocation Plans (overhauled from Matrix's manage_plans)
        $plans = [
            ['Starter Access', 'Entry Tier', 'Spot Crypto', 'Diversified exposure to BTC, ETH, and blue-chip stablecoin liquidity pools with daily settlement tracking.', 250, 2499, 1.15, 'Daily', 24, 20, 1, 0, 0],
            ['Core Momentum', 'Most Popular', 'Multi-Asset', 'Algorithmic momentum allocation spanning major crypto pairs, FX majors, and liquid commodity ETFs.', 2500, 14999, 1.65, 'Daily', 24, 25, 1, 0, 1],
            ['Institutional Pro', 'High Conviction', 'Arbitrage & Perps', 'Cross-venue crypto basis capture and market-neutral delta hedging engineered for consistent cash flow.', 15000, 74999, 2.20, 'Daily', 24, 30, 1, 0, 0],
            ['Apex Vault', 'Private Desk', 'Dedicated Mandate', 'Bespoke multi-asset desk mandate with dedicated relationship coverage, custom reporting, and priority liquidity.', 75000, 500000, 2.85, 'Daily', 24, 40, 1, 0, 0],
        ];
        $stmtPlan = $pdo->prepare(
            'INSERT INTO plans (name, badge, strategy_tag, description, minimum_amount, maximum_amount, profit_rate, interval_label, interval_hours, maturity, is_capital_back, is_lifetime, featured, status, created_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1, ?)'
        );
        foreach ($plans as $p) {
            $stmtPlan->execute([...$p, $now]);
        }

        // Gateways (local test placeholder addresses clearly labeled)
        $gateways = [
            ['USDT (TRC20)', 'usdt-trc20', 'USDT', 'TRON (TRC20)', 'TXDemoTrustedFundsTRC20TestAddr0001', 50, 250000, 0, 0, 'Send only USDT on the TRON (TRC20) network. Paste your transaction hash below after broadcasting.'],
            ['USDT (ERC20)', 'usdt-erc20', 'USDT', 'Ethereum (ERC20)', '0xDemoTrustedFundsERC20TestAddr0000000002', 100, 250000, 0, 0, 'Send only USDT on the Ethereum (ERC20) network. Confirmations typically complete within 5 minutes.'],
            ['Bitcoin (BTC)', 'btc', 'BTC', 'Bitcoin Mainnet', 'bc1qdemotrustedfundsltdtestaddress000003', 100, 500000, 0, 0, 'Send exact USD equivalent in BTC. Deposits are credited after 2 network confirmations.'],
            ['Ethereum (ETH)', 'eth', 'ETH', 'Ethereum Mainnet', '0xDemoTrustedFundsETHTestAddr000000000004', 100, 500000, 0, 0, 'Native ETH transfers only. Avoid sending unsupported tokens to this address.'],
            ['Bank Wire (USD/EUR)', 'wire', 'USD', 'SWIFT / SEPA', 'TrustedFundsLtd Client Settlement — Request invoice ref via Support', 1000, 500000, 15, 0, 'Include your account username in the wire reference line for fastest reconciliation.'],
        ];
        $stmtGw = $pdo->prepare(
            'INSERT INTO gateways (name, code, currency, network, wallet_address, min_amount, max_amount, fixed_charge, percent_charge, instructions, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)'
        );
        foreach ($gateways as $gw) {
            $stmtGw->execute($gw);
        }

        // Payout methods
        $methods = [
            ['USDT (TRC20)', 'TRON (TRC20)', 25, 100000, 2.00, 1.00, 'Within 1–6 hours'],
            ['Bitcoin (BTC)', 'Bitcoin Mainnet', 50, 250000, 3.00, 1.00, 'Within 2–12 hours'],
            ['Ethereum (ETH)', 'Ethereum Mainnet', 50, 250000, 4.00, 1.00, 'Within 2–12 hours'],
            ['Bank Wire Transfer', 'SWIFT / SEPA', 250, 250000, 15.00, 0.50, '1–3 business days'],
        ];
        $stmtPm = $pdo->prepare(
            'INSERT INTO payout_methods (name, network, min_amount, max_amount, fixed_charge, percent_charge, processing_time, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, 1)'
        );
        foreach ($methods as $m) {
            $stmtPm->execute($m);
        }

        // Referral levels (5-tier matching Matrix structure)
        $refs = [
            ['invest', 1, 5.0],
            ['invest', 2, 3.0],
            ['invest', 3, 2.0],
            ['invest', 4, 1.0],
            ['invest', 5, 0.5],
        ];
        $stmtRef = $pdo->prepare('INSERT INTO referrals (commission_type, level, percent) VALUES (?, ?, ?)');
        foreach ($refs as $r) {
            $stmtRef->execute($r);
        }

        // Rankings / Investor Tiers
        $ranks = [
            ['Tier 1', 'Navigator', 1000, 500, 150, 50, 'Unlocked upon reaching $1,000 in active allocation volume.', 1],
            ['Tier 2', 'Strategist', 10000, 2500, 1200, 250, 'Priority desk support and quarterly macro briefings.', 2],
            ['Tier 3', 'Vanguard', 25000, 10000, 4500, 750, 'Dedicated account specialist and reduced payout fees.', 3],
            ['Tier 4', 'Executive', 75000, 25000, 15000, 2000, 'Access to institutional liquidity windows and custom mandates.', 4],
            ['Tier 5', 'Apex Partner', 200000, 75000, 45000, 5000, 'Private desk governance, bespoke reporting, and global summit invites.', 5],
        ];
        $stmtRank = $pdo->prepare(
            'INSERT INTO rankings (rank_name, rank_label, min_invest, min_deposit, min_earning, bonus_reward, description, sort_order, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1)'
        );
        foreach ($ranks as $rk) {
            $stmtRank->execute($rk);
        }

        // Sample active investments
        $stmtInv = $pdo->prepare(
            'INSERT INTO investments (user_id, plan_id, amount, profit_rate, profit_per_cycle, interval_label, interval_hours, maturity, cycles_completed, is_lifetime, capital_back, status, trx_id, last_payout_at, next_payout_at, created_at, updated_at)
             VALUES (?, ?, ?, ?, ?, ?, 24, ?, ?, 0, 1, 1, ?, ?, ?, ?, ?)'
        );
        $stmtInv->execute([
            $demoUserId, 2, 10000.00, 1.65, 165.00, 'Daily', 25, 12,
            'TFLINV9A82C1', date('Y-m-d H:i:s', strtotime('-1 day')), date('Y-m-d H:i:s', strtotime('-1 hour')),
            date('Y-m-d H:i:s', strtotime('-12 days')), $now,
        ]);
        $stmtInv->execute([
            $demoUserId, 1, 2500.00, 1.15, 28.75, 'Daily', 20, 7,
            'TFLINV4D10B7', date('Y-m-d H:i:s', strtotime('-1 day')), date('Y-m-d H:i:s', strtotime('+12 hours')),
            date('Y-m-d H:i:s', strtotime('-7 days')), $now,
        ]);
        $stmtInv->execute([
            $marcusId, 2, 5000.00, 1.65, 82.50, 'Daily', 25, 8,
            'TFLINV7E21F4', date('Y-m-d H:i:s', strtotime('-1 day')), date('Y-m-d H:i:s', strtotime('+5 hours')),
            date('Y-m-d H:i:s', strtotime('-8 days')), $now,
        ]);

        // Sample deposits (1 approved, 1 pending so admin queue looks alive)
        $stmtFund = $pdo->prepare(
            'INSERT INTO funds (user_id, gateway_id, amount, charge, final_amount, proof_note, feedback, trx_id, status, created_at, updated_at)
             VALUES (?, ?, ?, 0, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmtFund->execute([$demoUserId, 1, 10000, 10000, 'TXID: 8f9a...c41b (USDT TRC20)', 'Confirmed on-chain', 'TFLDEP77A102', 2, date('Y-m-d H:i:s', strtotime('-13 days')), date('Y-m-d H:i:s', strtotime('-13 days'))]);
        $stmtFund->execute([$demoUserId, 3, 6750, 6750, 'TXID: 3d2e...a891 (BTC)', 'Verified 3 confirmations', 'TFLDEP77A198', 2, date('Y-m-d H:i:s', strtotime('-8 days')), date('Y-m-d H:i:s', strtotime('-8 days'))]);
        $stmtFund->execute([$marcusId, 1, 1800, 1800, 'TXID: 551c...e902 (USDT TRC20)', '', 'TFLDEP88B204', 1, date('Y-m-d H:i:s', strtotime('-6 hours')), $now]);

        // Sample payouts (1 approved, 1 pending)
        $stmtPay = $pdo->prepare(
            'INSERT INTO payout_logs (user_id, method_id, wallet_type, destination, amount, charge, net_amount, feedback, trx_id, status, created_at, updated_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmtPay->execute([$demoUserId, 1, 'yield', 'TNa8xDemoWalletTRC20Placeholder99', 850, 10.50, 839.50, 'Dispatched via TRON settlement desk', 'TFLPAY3319A', 2, date('Y-m-d H:i:s', strtotime('-4 days')), date('Y-m-d H:i:s', strtotime('-4 days'))]);
        $stmtPay->execute([$marcusId, 2, 'yield', 'bc1qmarcusdemoexampleaddress0009', 350, 6.50, 343.50, '', 'TFLPAY4490B', 1, date('Y-m-d H:i:s', strtotime('-2 hours')), $now]);

        // Sample transactions
        $txns = [
            [$demoUserId, 10000.00, 0, 14250.00, '+', 'deposit', 'Deposit approved via USDT (TRC20)', 'TFLDEP77A102', '-13 days'],
            [$demoUserId, 10000.00, 0, 4250.00, '-', 'deposit', 'Allocated to Core Momentum strategy', 'TFLINV9A82C1', '-12 days'],
            [$demoUserId, 165.00, 0, 1515.50, '+', 'yield', 'Cycle 11 yield payout from Core Momentum', 'TFLCYC1011A', '-2 days'],
            [$demoUserId, 165.00, 0, 1680.50, '+', 'yield', 'Cycle 12 yield payout from Core Momentum', 'TFLCYC1012A', '-1 day'],
            [$demoUserId, 250.00, 0, 1930.50, '+', 'yield', 'Level 1 referral bonus (5%) from marcus_c', 'TFLREF8821A', '-8 days'],
            [$demoUserId, 850.00, 10.50, 1680.50, '-', 'yield', 'Withdrawal approved via USDT (TRC20)', 'TFLPAY3319A', '-4 days'],
        ];
        $stmtTx = $pdo->prepare(
            'INSERT INTO transactions (user_id, amount, charge, final_balance, trx_type, balance_type, remarks, trx_id, created_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        foreach ($txns as $t) {
            $stmtTx->execute([$t[0], $t[1], $t[2], $t[3], $t[4], $t[5], $t[6], $t[7], date('Y-m-d H:i:s', strtotime($t[8]))]);
        }

        // Sample KYC submission for admin review
        $pdo->prepare(
            'INSERT INTO kycs (user_id, kyc_type, document_type, document_number, full_address, notes, status, created_at, updated_at)
             VALUES (?, ?, ?, ?, ?, ?, 1, ?, ?)'
        )->execute([
            $amaraId, 'identity', 'Passport', 'P-UK-4829104', '14 Canary Wharf, London E14 5AB',
            'Submitted high-resolution passport bio page for tier verification.',
            date('Y-m-d H:i:s', strtotime('-1 day')), $now,
        ]);

        // Sample support ticket
        $pdo->prepare(
            'INSERT INTO tickets (user_id, ticket_code, subject, priority, status, last_reply, created_at)
             VALUES (?, ?, ?, ?, 0, ?, ?)'
        )->execute([$demoUserId, 'TKT-20418', 'Question about Core Momentum rollover schedule', 'Normal', date('Y-m-d H:i:s', strtotime('-3 hours')), date('Y-m-d H:i:s', strtotime('-3 hours'))]);
        $ticketId = (int) $pdo->lastInsertId();
        $pdo->prepare(
            'INSERT INTO ticket_messages (ticket_id, sender_type, sender_name, message, created_at)
             VALUES (?, ?, ?, ?, ?)'
        )->execute([$ticketId, 'user', 'Elena Mercer', 'Hello team, when my current Core Momentum cycle completes, can I automatically roll the returned principal into Institutional Pro?', date('Y-m-d H:i:s', strtotime('-3 hours'))]);

        // FAQs (100% original crypto & multi-asset copy)
        $faqs = [
            ['Getting Started', 'How does TrustedFundsLtd allocate across crypto and multi-asset markets?', 'TrustedFundsLtd operates disciplined trading mandates spanning spot digital assets, perpetual futures basis capture, FX majors, and liquid commodities. Clients choose a structured strategy tier matching their capital horizon and risk tolerance.'],
            ['Deposits & Funding', 'Which deposit methods and networks are supported?', 'You can fund your account using USDT (TRC20), USDT (ERC20), Bitcoin (BTC), Ethereum (ETH), or institutional Bank Wire (SWIFT/SEPA). Always double-check the selected blockchain network before broadcasting a transfer.'],
            ['Returns & Payouts', 'How are daily yields credited and withdrawn?', 'Accrued yields are credited directly to your Yield Wallet at the end of each cycle based on your active strategy schedule. You may withdraw available Yield Wallet balances at any time, subject to method minimums and verification status.'],
            ['Security & Custody', 'How are client accounts and credentials protected?', 'Every session uses hardened CSRF validation, bcrypt password hashing, strict prepared queries, and manual treasury approval controls for withdrawals. Optional identity verification (KYC) adds an extra safeguard for high-volume mandates.'],
            ['Affiliate Program', 'How does the 5-level partner commission program work?', 'Share your unique referral link from the dashboard. Whenever a referred partner allocates to a strategy, you earn tiered commissions across up to five levels: 5%, 3%, 2%, 1%, and 0.5% paid straight to your Yield Wallet.'],
            ['Risk Disclosure', 'Are digital asset and multi-asset strategies risk-free?', 'No. Trading cryptocurrencies, derivatives, foreign exchange, and commodities involves market risk and potential loss of capital. Historical performance and projected calculators are illustrative only and do not guarantee future results.'],
        ];
        $stmtFaq = $pdo->prepare('INSERT INTO faqs (category, question, answer, sort_order) VALUES (?, ?, ?, ?)');
        foreach ($faqs as $idx => $f) {
            $stmtFaq->execute([$f[0], $f[1], $f[2], $idx + 1]);
        }
    }
}
