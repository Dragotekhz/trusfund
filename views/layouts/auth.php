<!DOCTYPE html>
<html lang="<?= e(current_lang()) ?>" dir="<?= e(lang_dir()) ?>">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e(__($title ?? 'Account Access')) ?> — <?= e(setting('site_title', 'TrustedFundsLtd')) ?></title>
  <meta name="theme-color" content="#071324">
  <link rel="icon" type="image/jpeg" href="/assets/img/og-icon.jpg">
  <link rel="apple-touch-icon" href="/assets/img/og-icon.jpg">
  <meta property="og:type" content="website">
  <meta property="og:url" content="<?= e(abs_url(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/')) ?>">
  <meta property="og:title"
    content="<?= e(setting('site_title', 'TrustedFundsLtd')) ?> - <?= e(__('Invest in Crypto, Tech Stocks, Gold & Equities')) ?>">
  <meta property="og:image" content="<?= e(abs_url('/assets/img/og-icon.jpg')) ?>">
  <meta property="og:image:secure_url" content="<?= e(abs_url('/assets/img/og-icon.jpg')) ?>">
  <meta name="twitter:card" content="summary">
  <meta name="twitter:image" content="<?= e(abs_url('/assets/img/og-icon.jpg')) ?>">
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
        <span class="eyebrow eyebrow-dark"><span class="pulse-dot"></span>
          <?= e(__('Multi-Asset Execution Desk')) ?></span>
        <h1 style="font-size:2.4rem; color:#fff; margin-bottom:16px;">
          
          <?= e(__('Institutional-grade crypto & multi-asset portfolio management.')) ?></h1>
          <p style="color:#94a3b8; font-size:15.5px; max-width:440px;">
          <?= e(__('Monitor live allocations, track cycle payouts, manage multi-network funding, and review transparent audit logs from one unified workspace.')) ?>
        </p>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px; margin-top:28px; max-width:420px;">
          <div
            style="background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:14px; padding:16px;">
            <div style="color:#34d399; font-weight:800; font-size:22px; font-family:var(--font-display);">24/7</div>
            <div style="color:#94a3b8; font-size:12.5px;"><?= e(__('Digital Asset Markets')) ?></div>
          </div>
          <div
            style="background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radiu
              s:14px; padding:16px;">
            <div style="color:#ecc86e; font-weight:800; font-size:22px; font-family:var(--font-display);">
              <?= e(__('Instant')) ?></div>
            <div style="color:#94a3b8; font-size:12.5px;"><?= e(__('Email & PDF Receipts')) ?></div>
          </div>
        </div>
      </div>

      <div style="font-size:12.5px; color:#64748b;">
        &copy; <?= date('Y') ?> <?= e(setting('site_domain', 'trustedfundsltd.com')) ?> &middot;
        <?= e(__('Protected with bcrypt & CSRF controls')) ?>
      </div>
    </aside>

    <section class="auth-panel">
      <div style="width:100%; max-width:460px;">
          <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
          <a href="/" style="font-size:13px; color:var(--text-muted); font-weight:600;">&larr; <?= e(__('Home')) ?></a>
          <?= lang_switcher_html('light') ?>
          </div>
      <div class="auth-card">
            <?php foreach (pull_flashes() as $flash): ?>
                <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
          <?php endforeach; ?>
          <?= $content ?>
        </div>
      </div>
    </section>
  </div>
  <script src="/assets/js/app.js"></script>
</body>

</html>