<?php
$user = current_user();
$initial = $user ? strtoupper(substr($user['firstname'], 0, 1)) : 'C';
$emailCount = $user ? (int) \App\Database::scalar('SELECT COUNT(*) FROM email_logs WHERE user_id = ?', [$user['id']]) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($title ?? 'Command Center') ?> — <?= e(setting('site_title', 'TrustedFundsLtd')) ?></title>
  <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body class="has-bottom-nav">
<div class="app-shell cc-shell">
  <aside class="sidebar">
    <div class="sidebar-brand">
      <a href="/dashboard" class="brand">
        <span class="brand-mark" style="background:linear-gradient(135deg,#ef4444,#9333ea); color:#fff;">TF</span>
        <span>
          <?= e(setting('site_title', 'TrustedFundsLtd')) ?>
          <span class="brand-sub" style="color:#a5b4fc;">Command Center</span>
        </span>
      </a>
    </div>

    <div class="sidebar-label">Telemetry</div>
    <nav class="sidebar-nav">
      <a href="/dashboard" class="<?= (parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) === '/dashboard') ? 'active' : '' ?>"><span class="nav-label"><img src="/assets/img/icons/growth.png" alt="" class="nav-icon-img"> Command Center</span></a>
      <a href="/dashboard/plans" class="<?= active_nav('/dashboard/plans') ?>"><span class="nav-label"><img src="/assets/img/icons/invest.png" alt="" class="nav-icon-img"> Trading Strategies</span></a>
      <a href="/dashboard/investments" class="<?= active_nav('/dashboard/investments') ?>"><span class="nav-label"><img src="/assets/img/icons/badge.png" alt="" class="nav-icon-img"> Active Allocations</span></a>
      <a href="/dashboard/notifications" class="<?= active_nav('/dashboard/notifications') ?>">
        <span class="nav-label"><img src="/assets/img/icons/support.png" alt="" class="nav-icon-img"> Notifications</span>
        <?php if ($emailCount > 0): ?><span class="badge badge-info"><?= $emailCount ?></span><?php endif; ?>
      </a>
    </nav>

    <div class="sidebar-label">Treasury</div>
    <nav class="sidebar-nav">
      <a href="/dashboard/deposit" class="<?= active_nav('/dashboard/deposit') ?>"><span class="nav-label"><img src="/assets/img/icons/deposit.png" alt="" class="nav-icon-img"> Deposit Funds</span></a>
      <a href="/dashboard/withdraw" class="<?= active_nav('/dashboard/withdraw') ?>"><span class="nav-label"><img src="/assets/img/icons/payout.png" alt="" class="nav-icon-img"> Withdraw Payout</span></a>
      <a href="/dashboard/transfer" class="<?= active_nav('/dashboard/transfer') ?>"><span class="nav-label"><img src="/assets/img/icons/transfer.png" alt="" class="nav-icon-img"> Internal Transfer</span></a>
      <a href="/dashboard/transactions" class="<?= active_nav('/dashboard/transactions') ?>"><span class="nav-label"><img src="/assets/img/icons/transaction.png" alt="" class="nav-icon-img"> Ledger &amp; Receipts</span></a>
    </nav>

    <div class="sidebar-label">Growth &amp; Security</div>
    <nav class="sidebar-nav">
      <a href="/dashboard/referrals" class="<?= active_nav('/dashboard/referrals') ?>"><span class="nav-label"><img src="/assets/img/icons/referral.png" alt="" class="nav-icon-img"> Partner Referrals</span></a>
      <a href="/dashboard/rankings" class="<?= active_nav('/dashboard/rankings') ?>"><span class="nav-label"><img src="/assets/img/icons/handshake.png" alt="" class="nav-icon-img"> Investor Tiers</span></a>
      <a href="/dashboard/kyc" class="<?= active_nav('/dashboard/kyc') ?>"><span class="nav-label"><img src="/assets/img/icons/padlock.png" alt="" class="nav-icon-img"> Identity Verification</span></a>
      <a href="/dashboard/security" class="<?= active_nav('/dashboard/security') ?>"><span class="nav-label"><img src="/assets/img/icons/padlock.png" alt="" class="nav-icon-img"> 2FA Security</span></a>
      <a href="/dashboard/support" class="<?= active_nav('/dashboard/support') ?>"><span class="nav-label"><img src="/assets/img/icons/support.png" alt="" class="nav-icon-img"> Support Tickets</span></a>
      <a href="/company-pdf" target="_blank"><span class="nav-label"><img src="/assets/img/icons/badge.png" alt="" class="nav-icon-img"> Company PDF</span></a>
      <a href="/dashboard/settings" class="<?= active_nav('/dashboard/settings') ?>"><span class="nav-label"><img src="/assets/img/icons/users.png" alt="" class="nav-icon-img"> Account Settings</span></a>
    </nav>

    <div class="sidebar-footer">
      <a href="/logout" class="btn btn-outline-light btn-sm btn-block">Sign Out</a>
    </div>
  </aside>

  <div class="app-main">
    <header class="topbar">
      <div style="display:flex; align-items:center; gap:12px;">
        <button class="sidebar-toggle" type="button" data-sidebar-toggle aria-label="Menu">&#9776;</button>
        <div class="topbar-title"><?= e($title ?? 'Command Center') ?></div>
      </div>
      <div class="topbar-right">
        <a href="/dashboard/notifications" class="cc-bell" title="Email &amp; Account Notifications" aria-label="Notifications">
          &#128276;
          <?php if ($emailCount > 0): ?><span class="cc-bell-dot"></span><?php endif; ?>
        </a>
        <a href="/dashboard/settings" class="cc-avatar" title="<?= e(($user['firstname'] ?? '') . ' ' . ($user['lastname'] ?? '')) ?>"><?= e($initial) ?></a>
      </div>
    </header>

    <main class="app-content">
      <?php foreach (pull_flashes() as $flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
      <?php endforeach; ?>
      <?= $content ?>
    </main>
  </div>
</div>
<nav class="app-bottom-nav" aria-label="App navigation">
  <a href="/dashboard" class="<?= (parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) === '/dashboard') ? 'active' : '' ?>">
    <img src="/assets/img/icons/growth.png" alt="">
    <span>Home</span>
  </a>
  <a href="/dashboard/plans" class="<?= active_nav('/dashboard/plans') ?>">
    <img src="/assets/img/icons/invest.png" alt="">
    <span>Strategies</span>
  </a>
  <a href="/dashboard/deposit" class="<?= active_nav('/dashboard/deposit') ?>">
    <img src="/assets/img/icons/deposit.png" alt="">
    <span>Deposit</span>
  </a>
  <a href="/dashboard/transactions" class="<?= active_nav('/dashboard/transactions') ?>">
    <img src="/assets/img/icons/transaction.png" alt="">
    <span>Receipts</span>
  </a>
  <a href="/dashboard/settings" class="<?= active_nav('/dashboard/settings') ?>">
    <img src="/assets/img/icons/users.png" alt="">
    <span>Account</span>
  </a>
</nav>

<script src="/assets/js/app.js"></script>
</body>
</html>
