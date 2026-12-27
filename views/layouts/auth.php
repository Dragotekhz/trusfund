<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($title ?? 'Account Access') ?> — <?= e(setting('site_title', 'TrustedFundsLtd')) ?></title>
  <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body>
<div class="auth-page">
  <aside class="auth-visual auth-visual-bg">
    <a href="/" class="brand">
      <span class="brand-mark">TF</span>
      <span>
        <?= e(setting('site_title', 'TrustedFundsLtd')) ?>
        <span class="brand-sub"><?= e(setting('site_domain', 'trustedfundsltd.com')) ?></span>
      </span>
    </a>

    <div>
      <span class="eyebrow eyebrow-dark"><span class="pulse-dot"></span> Multi-Asset Execution Desk</span>
      <h1 style="font-size:2.4rem; color:#fff; margin-bottom:16px;">Institutional-grade crypto &amp; multi-asset portfolio management.</h1>
      <p style="color:#94a3b8; font-size:15.5px; max-width:440px;">
        Monitor live allocations, track cycle payouts, manage multi-network funding, and review transparent audit logs from one unified workspace.
      </p>
      <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px; margin-top:28px; max-width:420px;">
        <div style="background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:14px; padding:16px;">
          <div style="color:#34d399; font-weight:800; font-size:22px; font-family:var(--font-display);">24/7</div>
          <div style="color:#94a3b8; font-size:12.5px;">Digital Asset Markets</div>
        </div>
        <div style="background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:14px; padding:16px;">
          <div style="color:#22d3ee; font-weight:800; font-size:22px; font-family:var(--font-display);">5-Tier</div>
          <div style="color:#94a3b8; font-size:12.5px;">Partner Commissions</div>
        </div>
      </div>
    </div>

    <div style="font-size:12.5px; color:#64748b;">
      &copy; <?= date('Y') ?> <?= e(setting('site_domain', 'trustedfundsltd.com')) ?> &middot; Protected with bcrypt &amp; CSRF controls
    </div>
  </aside>

  <section class="auth-panel">
    <div class="auth-card">
      <?php foreach (pull_flashes() as $flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
      <?php endforeach; ?>
      <?= $content ?>
    </div>
  </section>
</div>
<script src="/assets/js/app.js"></script>
</body>
</html>
