<?php
$pendingDep = (int) \App\Database::scalar('SELECT COUNT(*) FROM funds WHERE status = 1');
$pendingPay = (int) \App\Database::scalar('SELECT COUNT(*) FROM payout_logs WHERE status = 1');
$pendingKyc = (int) \App\Database::scalar('SELECT COUNT(*) FROM kycs WHERE status = 1');
$openTickets = (int) \App\Database::scalar('SELECT COUNT(*) FROM tickets WHERE status IN (0,2)');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($title ?? 'Admin Console') ?> — <?= e(setting('site_title', 'TrustedFundsLtd')) ?></title>
  <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body>
<div class="app-shell">
  <aside class="sidebar" style="background:#040d14;">
    <div class="sidebar-brand">
      <a href="/admin" class="brand">
        <span class="brand-mark" style="background:linear-gradient(135deg,#f59e0b,#ef4444); color:#fff;">AD</span>
        <span>
          <?= e(setting('site_title', 'TrustedFundsLtd')) ?>
          <span class="brand-sub" style="color:#fbbf24;">Admin Console</span>
        </span>
      </a>
    </div>

    <div class="sidebar-label">Operations</div>
    <nav class="sidebar-nav">
      <a href="/admin" class="<?= parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) === '/admin' ? 'active' : '' ?>">Overview</a>
      <a href="/admin/users" class="<?= active_nav('/admin/users') ?>">Clients &amp; Balances</a>
      <a href="/admin/deposits" class="<?= active_nav('/admin/deposits') ?>">
        <span>Deposits</span>
        <?php if ($pendingDep > 0): ?><span class="badge badge-pending"><?= $pendingDep ?></span><?php endif; ?>
      </a>
      <a href="/admin/payouts" class="<?= active_nav('/admin/payouts') ?>">
        <span>Payout Requests</span>
        <?php if ($pendingPay > 0): ?><span class="badge badge-pending"><?= $pendingPay ?></span><?php endif; ?>
      </a>
    </nav>

    <div class="sidebar-label">Strategies &amp; Growth</div>
    <nav class="sidebar-nav">
      <a href="/admin/plans" class="<?= active_nav('/admin/plans') ?>">Trading Plans</a>
      <a href="/admin/investments" class="<?= active_nav('/admin/investments') ?>">Active Allocations</a>
      <a href="/admin/gateways" class="<?= active_nav('/admin/gateways') ?>">Gateways &amp; Payouts</a>
      <a href="/admin/rankings" class="<?= active_nav('/admin/rankings') ?>">Investor Tiers</a>
      <a href="/admin/referrals" class="<?= active_nav('/admin/referrals') ?>">Referral Tiers</a>
      <a href="/admin/transactions" class="<?= active_nav('/admin/transactions') ?>">Ledger &amp; Commissions</a>
    </nav>

    <div class="sidebar-label">Compliance &amp; Desk</div>
    <nav class="sidebar-nav">
      <a href="/admin/kyc" class="<?= active_nav('/admin/kyc') ?>">
        <span>KYC Reviews</span>
        <?php if ($pendingKyc > 0): ?><span class="badge badge-pending"><?= $pendingKyc ?></span><?php endif; ?>
      </a>
      <a href="/admin/tickets" class="<?= active_nav('/admin/tickets') ?>">
        <span>Support Tickets</span>
        <?php if ($openTickets > 0): ?><span class="badge badge-info"><?= $openTickets ?></span><?php endif; ?>
      </a>
      <a href="/admin/blog" class="<?= active_nav('/admin/blog') ?>">Blog &amp; Insights</a>
      <a href="/mail" class="<?= active_nav('/mail') ?>">Webmail (/mail)</a>
      <a href="/admin/emails" class="<?= active_nav('/admin/emails') ?>">Emails &amp; Banner</a>
      <a href="/admin/messages" class="<?= active_nav('/admin/messages') ?>">Inbox &amp; Subscribers</a>
      <a href="/admin/staff" class="<?= active_nav('/admin/staff') ?>">Admin Staff</a>
      <a href="/admin/settings" class="<?= active_nav('/admin/settings') ?>">Platform Settings</a>
    </nav>

    <div class="sidebar-footer" style="display:grid; gap:8px;">
      <a href="/" class="btn btn-outline-light btn-sm btn-block">View Public Site</a>
      <a href="/admin/logout" class="btn btn-danger btn-sm btn-block">Admin Sign Out</a>
    </div>
  </aside>

  <div class="app-main">
    <header class="topbar">
      <div style="display:flex; align-items:center; gap:12px;">
        <button class="sidebar-toggle" type="button" data-sidebar-toggle aria-label="Menu">&#9776;</button>
        <div class="topbar-title"><?= e($title ?? 'Admin Overview') ?></div>
      </div>
      <div class="topbar-right">
        <form action="/admin/run-yields" method="post" class="inline-form">
          <?= csrf_field() ?>
          <button type="submit" class="btn btn-outline btn-sm">Run Due Yield Cycle</button>
        </form>
        <div class="avatar" style="background:linear-gradient(135deg,#f59e0b,#ef4444); color:#fff;">SA</div>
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
<script src="/assets/js/app.js"></script>
</body>
</html>
