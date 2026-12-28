<!DOCTYPE html>
<html lang="<?= e(current_lang()) ?>" dir="<?= e(lang_dir()) ?>">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e(__($title ?? setting('site_title', 'TrustedFundsLtd'))) ?> — <?= e(setting('site_domain', 'trustedfundsltd.com')) ?></title>
  <meta name="description" content="<?= e(__('Invest in Bitcoin, Ethereum, S&P 500 tech stocks, gold, and NASDAQ blue-chip portfolios with transparent reporting and instant payouts.')) ?>">
  <meta name="theme-color" content="#071324">
  <link rel="icon" type="image/jpeg" href="/assets/img/og-icon.jpg">
  <link rel="apple-touch-icon" href="/assets/img/og-icon.jpg">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="<?= e(setting('site_title', 'TrustedFundsLtd')) ?>">
  <meta property="og:title" content="<?= e(setting('site_title', 'TrustedFundsLtd')) ?> - <?= e(__('Invest in Crypto, Tech Stocks, Gold & Equities')) ?>">
  <meta property="og:description" content="<?= e(__('Simple, transparent investment plans settled in USDT, Bitcoin, and Ethereum with instant receipts and tracking.')) ?>">
  <meta property="og:url" content="<?= e(abs_url(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/')) ?>">
  <meta property="og:image" content="<?= e(abs_url('/assets/img/og-icon.jpg')) ?>">
  <meta property="og:image:secure_url" content="<?= e(abs_url('/assets/img/og-icon.jpg')) ?>">
  <meta property="og:image:type" content="image/jpeg">
  <meta property="og:image:width" content="512">
  <meta property="og:image:height" content="512">
  <meta property="og:image:alt" content="<?= e(setting('site_title', 'TrustedFundsLtd')) ?>">
  <meta name="twitter:card" content="summary">
  <meta name="twitter:title" content="<?= e(setting('site_title', 'TrustedFundsLtd')) ?> - <?= e(__('Invest in Crypto, Tech Stocks, Gold & Equities')) ?>">
  <meta name="twitter:description" content="<?= e(__('Simple, transparent investment plans settled in USDT, Bitcoin, and Ethereum.')) ?>">
  <meta name="twitter:image" content="<?= e(abs_url('/assets/img/og-icon.jpg')) ?>">
  <link rel="stylesheet" href="/assets/css/app.css">
</head>

<body class="has-bottom-nav">

  <div class="ticker-bar" aria-label="<?= e(__('Live market snapshots')) ?>">
    <div class="ticker-track">
      <?php
      $tickers = [
        ['BTC/USD', '$96,420.50', '+2.84%', true],
        ['ETH/USD', '$3,418.20', '+3.12%', true],
        ['SOL/USD', '$214.65', '+5.41%', true],
        ['XRP/USD', '$2.38', '-0.62%', false],
        ['EUR/USD', '1.0894', '+0.19%', true],
        ['XAU/USD', '$2,684.10', '+0.74%', true],
        ['SPX500', '5,942.30', '+0.48%', true],
        ['BNB/USD', '$682.90', '+1.55%', true],
      ];
      foreach (array_merge($tickers, $tickers) as [$sym, $price, $chg, $up]): ?>
        <span class="ticker-item">
          <span class="ticker-sym"><?= e($sym) ?></span>
          <span class="mono"><?= e($price) ?></span>
          <span class="<?= $up ? 'ticker-up' : 'ticker-down' ?>"><?= e($chg) ?></span>
        </span>
      <?php endforeach; ?>
    </div>
  </div>

  <header class="site-header">
    <div class="container nav-inner">
      <a href="/" class="brand">
        <span class="brand-mark">TF</span>
        <span>
          <?= e(setting('site_title', 'TrustedFundsLtd')) ?>
          <span class="brand-sub"><?= e(setting('site_domain', 'trustedfundsltd.com')) ?></span>
        </span>
      </a>

      <nav class="nav-links">
        <a href="/" class="<?= active_nav('/') ?>"><?= e(__('Home')) ?></a>
        <a href="/markets" class="<?= active_nav('/markets') ?>"><?= e(__('Markets')) ?></a>
        <a href="/plans" class="<?= active_nav('/plans') ?>"><?= e(__('Investment Plans')) ?></a>
        <a href="/blog" class="<?= active_nav('/blog') ?>"><?= e(__('Insights')) ?></a>
        <a href="/about" class="<?= active_nav('/about') ?>"><?= e(__('About')) ?></a>
        <a href="/faq" class="<?= active_nav('/faq') ?>"><?= e(__('FAQ')) ?></a>
        <a href="/contact" class="<?= active_nav('/contact') ?>"><?= e(__('Contact')) ?></a>
      </nav>

      <div class="nav-actions">
        <?= lang_switcher_html('dark') ?>
        <?php if (current_user()): ?>
          <a href="/dashboard" class="btn btn-primary btn-sm"><?= e(__('Open Dashboard')) ?></a>
        <?php else: ?>
          <a href="/login" class="btn btn-outline-light btn-sm"><?= e(__('Sign In')) ?></a>
          <a href="/register" class="btn btn-primary btn-sm"><?= e(__('Get Started')) ?></a>
        <?php endif; ?>
      </div>

      <div class="nav-mobile-tools">
        <?= lang_switcher_html('dark') ?>
        <button class="mobile-toggle" type="button" data-mobile-toggle
          aria-label="<?= e(__('Toggle navigation')) ?>">&#9776;</button>
      </div>
    </div>
  </header>

  <?php foreach (pull_flashes() as $flash): ?>
    <div class="container" style="padding-top:16px;">
      <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
    </div>
  <?php endforeach; ?>

  <main>
    <?= $content ?>
  </main>

  <footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div>
          <a href="/" class="brand" style="margin-bottom:14px;">
            <span class="brand-mark">TF</span>
            <span>
              <?= e(setting('site_title', 'TrustedFundsLtd')) ?>
              <span class="brand-sub"><?= e(setting('site_domain', 'trustedfundsltd.com')) ?></span>
            </span>
          </a>
          <p style="font-size:14px; max-width:340px; margin:12px 0 18px;">
            <?= e(__('Multi-asset trading and digital asset allocation infrastructure engineered for transparent reporting, disciplined risk controls, and global settlement.')) ?>
          </p>
          <p style="font-size:13px; color:#cbd5e1; margin:0;">
            <?= e(setting('office_address')) ?><br>
            <a href="mailto:<?= e(setting('support_email')) ?>"
              class="text-accent"><?= e(setting('support_email')) ?></a>
            &middot; <?= e(setting('support_phone')) ?>
          </p>
        </div>

        <div>
          <h4><?= e(__('Platform')) ?></h4>
          <ul class="footer-links">
            <li><a href="/markets"><?= e(__('Multi-Asset Markets')) ?></a></li>
            <li><a href="/plans"><?= e(__('Investment Plans')) ?></a></li>
            <li><a href="/blog"><?= e(__('Market Insights')) ?></a></li>
            <li><a href="/company-pdf"><?= e(__('Company PDF')) ?></a></li>
            <li><a href="/about"><?= e(__('About & Custody')) ?></a></li>
            <li><a href="/faq"><?= e(__('Knowledge Base')) ?></a></li>
          </ul>
        </div>

        <div>
          <h4><?= e(__('Account')) ?></h4>
          <ul class="footer-links">
            <li><a href="/login"><?= e(__('Client Sign In')) ?></a></li>
            <li><a href="/register"><?= e(__('Create Account')) ?></a></li>
            <li><a href="/forgot-password"><?= e(__('Reset Password')) ?></a></li>
            <li><a href="/contact"><?= e(__('Contact Desk')) ?></a></li>
          </ul>
        </div>

        <div>
          <h4><?= e(__('Market Briefings')) ?></h4>
          <p style="font-size:13.5px; margin:0 0 12px;">
            <?= e(__('Receive weekly crypto, macro, and liquidity notes from our research desk.')) ?>
          </p>
          <form action="/subscribe" method="post" style="display:flex; gap:8px;">
            <?= csrf_field() ?>
            <input type="email" name="email" required placeholder="you@domain.com"
              class="form-control form-control-dark" style="padding:10px 12px; font-size:13.5px;">
            <button class="btn btn-primary btn-sm" type="submit"><?= e(__('Join')) ?></button>
          </form>
          <p style="font-size:12px; margin-top:12px;">
            <a href="/terms" style="text-decoration:underline;"><?= e(__('Terms of Service')) ?></a> &middot;
            <a href="/privacy" style="text-decoration:underline;"><?= e(__('Privacy Policy')) ?></a>
          </p>
        </div>
      </div>

      <div class="risk-note">
        <strong><?= e(__('Risk Disclosure')) ?>:</strong>
        <?= e(__('Digital assets, derivatives, foreign exchange, and commodity markets carry substantial volatility and risk of loss. Simulated market prices, illustrative strategy calculators, and demo balances are provided for informational and evaluation purposes only and do not constitute investment advice or guaranteed returns.')) ?>
      </div>

      <div class="footer-bottom">
        <span>&copy; <?= date('Y') ?> <?= e(setting('site_title', 'TrustedFundsLtd')) ?>
          (<?= e(setting('site_domain', 'trustedfundsltd.com')) ?>). <?= e(__('All rights reserved.')) ?></span>
        <span><?= e(__('Global Multi-Asset Execution & Portfolio Custody')) ?></span>
      </div>
    </div>
  </footer>

  <nav class="app-bottom-nav public-bottom-nav" aria-label="<?= e(__('Mobile navigation')) ?>">
    <a href="/" class="<?= active_nav('/') ?>">
      <span class="nav-glyph">&#8962;</span>
      <span><?= e(__('Home')) ?></span>
    </a>
    <a href="/markets" class="<?= active_nav('/markets') ?>">
      <img src="/assets/img/icons/growth.png" alt="">
      <span><?= e(__('Markets')) ?></span>
    </a>
    <a href="/plans" class="<?= active_nav('/plans') ?>">
      <img src="/assets/img/icons/invest.png" alt="">
      <span><?= e(__('Plans')) ?></span>
    </a>
    <a href="<?= current_user() ? '/dashboard' : '/login' ?>" class="<?= active_nav('/login') ?>">
      <img src="/assets/img/icons/users.png" alt="">
      <span><?= e(current_user() ? __('Dashboard') : __('Sign In')) ?></span>
    </a>
  </nav>

  <script src="/assets/js/app.js"></script>
</body>

</html>