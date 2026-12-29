<?php
$user = current_user();
$initial = $user ? strtoupper(substr($user['firstname'], 0, 1)) : 'C';
$emailCount = $user ? (int) \App\Database::scalar('SELECT COUNT(*) FROM email_logs WHERE user_id = ?', [$user['id']]) : 0;
?>
<!DOCTYPE html>
<html lang="<?= e(current_lang()) ?>" dir="<?= e(lang_dir()) ?>">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e(__($title ?? 'Command Center')) ?> — <?= e(setting('site_title', 'TrustedFundsLtd')) ?></title>
  <meta name="theme-color" content="#071324">
  <link rel="icon" type="image/jpeg" href="/assets/img/og-icon.jpg">
  <link rel="apple-touch-icon" href="/assets/img/og-icon.jpg">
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
            <span class="brand-sub" style="color:#a5b4fc;"><?= e(__('Command Center')) ?></span>
          </span>
        </a>
      </div>

      <div class="sidebar-label"><?= e(__('Overview')) ?></div>
      <nav class="sidebar-nav">
        <a href="/dashboard"
          class="<?= (parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) === '/dashboard') ? 'active' : '' ?>"><span
            class="nav-label"><img src="/assets/img/icons/growth.png" alt="" class="nav-icon-img">
            <?= e(__('Dashboard')) ?></span></a>
        <a href="/dashboard/plans" class="<?= active_nav('/dashboard/plans') ?>"><span class="nav-label"><img
              src="/assets/img/icons/invest.png" alt="" class="nav-icon-img">
            <?= e(__('Investment Plans')) ?></span></a>
        <a href="/dashboard/investments" class="<?= active_nav('/dashboard/investments') ?>"><span
            class="nav-label"><img src="/assets/img/icons/badge.png" alt="" class="nav-icon-img">
            <?= e(__('My Investments')) ?></span></a>
        <a href="/dashboard/notifications" class="<?= active_nav('/dashboard/notifications') ?>">
          <span class="nav-label"><img src="/assets/img/icons/support.png" alt="" class="nav-icon-img">
            <?= e(__('Notifications')) ?></span>
          <?php if ($emailCount > 0): ?><span class="badge badge-info"><?= $emailCount ?></span><?php endif; ?>
        </a>
      </nav>

      <div class="sidebar-label"><?= e(__('Money & Transfers')) ?></div>
      <nav class="sidebar-nav">
        <a href="/dashboard/deposit" class="<?= active_nav('/dashboard/deposit') ?>"><span class="nav-label"><img
              src="/assets/img/icons/deposit.png" alt="" class="nav-icon-img"> <?= e(__('Deposit Funds')) ?></span></a>
        <a href="/dashboard/withdraw" class="<?= active_nav('/dashboard/withdraw') ?>"><span class="nav-label"><img
              src="/assets/img/icons/payout.png" alt="" class="nav-icon-img"> <?= e(__('Withdraw Funds')) ?></span></a>
        <a href="/dashboard/transfer" class="<?= active_nav('/dashboard/transfer') ?>"><span class="nav-label"><img
              src="/assets/img/icons/transfer.png" alt="" class="nav-icon-img"> <?= e(__('Send to User')) ?></span></a>
        <a href="/dashboard/transactions" class="<?= active_nav('/dashboard/transactions') ?>"><span
            class="nav-label"><img src="/assets/img/icons/transaction.png" alt="" class="nav-icon-img">
            <?= e(__('Transactions & Receipts')) ?></span></a>
      </nav>

      <div class="sidebar-label"><?= e(__('Account & Rewards')) ?></div>
      <nav class="sidebar-nav">
        <a href="/dashboard/referrals" class="<?= active_nav('/dashboard/referrals') ?>"><span class="nav-label"><img
              src="/assets/img/icons/referral.png" alt="" class="nav-icon-img">
            <?= e(__('Referrals & Bonuses')) ?></span></a>
        <a href="/dashboard/kyc" class="<?= active_nav('/dashboard/kyc') ?>"><span class="nav-label"><img
              src="/assets/img/icons/padlock.png" alt="" class="nav-icon-img">
            <?= e(__('Identity Verification')) ?></span></a>
        <a href="/dashboard/security" class="<?= active_nav('/dashboard/security') ?>"><span class="nav-label"><img
              src="/assets/img/icons/padlock.png" alt="" class="nav-icon-img"> <?= e(__('2FA Security')) ?></span></a>
        <a href="/dashboard/support" class="<?= active_nav('/dashboard/support') ?>"><span class="nav-label"><img
              src="/assets/img/icons/support.png" alt="" class="nav-icon-img">
            <?= e(__('Support Tickets')) ?></span></a>
        <a href="/company-pdf" target="_blank"><span class="nav-label"><img src="/assets/img/icons/badge.png" alt=""
              class="nav-icon-img"> <?= e(__('Company PDF')) ?></span></a>
        <a href="/dashboard/settings" class="<?= active_nav('/dashboard/settings') ?>"><span class="nav-label"><img
              src="/assets/img/icons/users.png" alt="" class="nav-icon-img"> <?= e(__('Account Settings')) ?></span></a>
      </nav>

      <div class="sidebar-footer">
        <a href="/logout" class="btn btn-outline-light btn-sm btn-block"><?= e(__('Sign Out')) ?></a>
      </div>
    </aside>

  <div class="app-main">
    <header class="topbar cc-topbar">
      <a href="/dashboard" class="brand cc-topbar-brand">
        <span class="brand-mark cc-topbar-mark">TF</span>
        <span class="cc-topbar-brandtext">
          <span class="cc-brand-name"><?= e(strtoupper(setting('site_title', 'TRUSTEDFUNDS'))) ?></span>
          <span class="cc-brand-sub">CAPITAL</span>
        </span>
      </a>
      <div class="topbar-right cc-topbar-right">
        <?= lang_switcher_html('dark') ?>
        <a href="/dashboard/notifications" class="cc-bell-plain" title="<?= e(__('Notifications')) ?>" aria-label="<?= e(__('Notifications')) ?>">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
          <?php if ($emailCount > 0): ?><span class="cc-bell-dot"></span><?php endif; ?>
        </a>
        <a href="/dashboard/settings" class="cc-avatar" title="<?= e(($user['firstname'] ?? '') . ' ' . ($user['lastname'] ?? '')) ?>"><?= e($initial) ?></a>
        <button class="cc-menu-btn" type="button" data-sidebar-toggle aria-label="<?= e(__('Menu')) ?>">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        </button>
      </div>
    </header>

      <main class="app-content">
        <?php if (!empty($_SESSION['impersonating_admin']) && current_admin()): ?>
          <div class="alert alert-info"
            style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; background:rgba(37,99,235,0.18); border-color:rgba(96,165,250,0.4); color:#eff6ff;">
            <span>Viewing as client <strong>@<?= e($user['username'] ?? '') ?></strong> (Admin Impersonation Mode)</span>
            <form action="/admin/impersonate/exit" method="post" class="inline-form">
              <?= csrf_field() ?>
              <button type="submit" class="btn btn-primary btn-sm">Return to Admin Panel &rarr;</button>
            </form>
          </div>
        <?php endif; ?>
        <?php foreach (pull_flashes() as $flash): ?>
          <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php endforeach; ?>
        <?= $content ?>
      </main>
    </div>
  </div>
  <nav class="app-bottom-nav" aria-label="<?= e(__('App navigation')) ?>">
    <a href="/dashboard"
      class="<?= (parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) === '/dashboard') ? 'active' : '' ?>">
      <img src="/assets/img/icons/growth.png" alt="">
      <span><?= e(__('Home')) ?></span>
    </a>
    <a href="/dashboard/plans" class="<?= active_nav('/dashboard/plans') ?>">
      <img src="/assets/img/icons/invest.png" alt="">
      <span><?= e(__('Plans')) ?></span>
    </a>
    <a href="/dashboard/deposit" class="<?= active_nav('/dashboard/deposit') ?>">
      <img src="/assets/img/icons/deposit.png" alt="">
      <span><?= e(__('Deposit')) ?></span>
    </a>
    <a href="/dashboard/transactions" class="<?= active_nav('/dashboard/transactions') ?>">
      <img src="/assets/img/icons/transaction.png" alt="">
      <span><?= e(__('Receipts')) ?></span>
    </a>
    <a href="/dashboard/settings" class="<?= active_nav('/dashboard/settings') ?>">
      <img src="/assets/img/icons/users.png" alt="">
      <span><?= e(__('Account')) ?></span>
    </a>
  </nav>

  <script src="/assets/js/app.js"></script>
</body>

</html>