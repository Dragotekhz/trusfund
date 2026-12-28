<?php
$siteTitle = setting('site_title', 'TrustedFundsLtd');
$siteDomain = setting('site_domain', 'trustedfundsltd.com');
$supportEmail = setting('support_email', 'support@trustedfundsltd.com');
$supportPhone = setting('support_phone', '+1 (938) 321-7599');
$officeAddress = setting('office_address', '30 St Mary Axe, Bishopsgate, London EC3A 8EP, United Kingdom');
?>
<!DOCTYPE html>
<html lang="<?= e(current_lang()) ?>" dir="<?= e(lang_dir()) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Company Profile &amp; Investment Mandate PDF — <?= e($siteTitle) ?></title>
  <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body class="receipt-page">

  <div class="receipt-toolbar" style="max-width:780px;">
    <a href="/" class="receipt-back">&larr; <?= e(__('Back to')) ?> <?= e($siteTitle) ?></a>
    <button type="button" class="receipt-print-btn" onclick="window.print()">&#128424; <?= e(__('Download / Print Company PDF')) ?></button>
  </div>

  <article class="receipt-card" style="max-width:780px;">
    <header class="receipt-header" style="padding:30px 32px;">
      <div class="receipt-brand-pill">
        <span class="receipt-brand-icon">TF</span>
        <span><?= e($siteTitle) ?></span>
      </div>
      <div class="receipt-meta">
        OFFICIAL COMPANY<br>MANDATE DOCUMENT
        <strong><?= e(strtoupper($siteDomain)) ?></strong>
      </div>
    </header>

    <div style="padding:30px 32px;">
      <h2 style="font-size:1.55rem; color:#0d2b4c; margin-bottom:8px;">Company Overview &amp; Multi-Asset Portfolio Mandate</h2>
      <p style="color:#475569; font-size:14.5px; margin:0 0 22px;">
        <strong><?= e($siteTitle) ?></strong> operates structured digital asset, agricultural commodity, real estate yield, precious metals (Gold), and long-term treasury savings mandates settled in <strong>USDT, Bitcoin (BTC), and Ethereum (ETH)</strong>.
      </p>

      <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:12px; margin-bottom:26px;">
        <div style="padding:14px; border-radius:12px; background:#f8fafc; border:1px solid #e2e8f0;">
          <div style="font-size:11.5px; color:#64748b; font-weight:700; text-transform:uppercase;">Settlement Currencies</div>
          <strong style="color:#0d2b4c; font-size:14px;">USDT &middot; Bitcoin &middot; Ethereum</strong>
        </div>
        <div style="padding:14px; border-radius:12px; background:#f8fafc; border:1px solid #e2e8f0;">
          <div style="font-size:11.5px; color:#64748b; font-weight:700; text-transform:uppercase;">Client Desk Phone</div>
          <strong style="color:#0d2b4c; font-size:14px;"><?= e($supportPhone) ?></strong>
        </div>
        <div style="padding:14px; border-radius:12px; background:#f8fafc; border:1px solid #e2e8f0;">
          <div style="font-size:11.5px; color:#64748b; font-weight:700; text-transform:uppercase;">Operations Email</div>
          <strong style="color:#0d2b4c; font-size:13.5px;"><?= e($supportEmail) ?></strong>
        </div>
      </div>

      <h3 style="font-size:1.15rem; color:#0d2b4c; margin-bottom:12px;">Approved Investment Plans</h3>
      <div class="table-wrap" style="margin-bottom:24px;">
        <table class="data-table">
          <thead>
            <tr><th>Plan Name</th><th>Allocation Range</th><th>Daily Return</th><th>Reading / Duration</th><th>Principal Return</th></tr>
          </thead>
          <tbody>
            <?php foreach ($plans as $p): ?>
              <tr>
                <td><strong><?= e($p['name']) ?></strong></td>
                <td class="mono"><?= money($p['minimum_amount']) ?> – <?= money($p['maximum_amount']) ?></td>
                <td class="mono text-accent"><strong><?= number_format((float) $p['profit_rate'], 2) ?>% Daily</strong></td>
                <td><?= (int) $p['maturity'] ?> Days</td>
                <td><?= (int) $p['is_capital_back'] === 1 ? 'Included' : 'No' ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <h3 style="font-size:1.15rem; color:#0d2b4c; margin-bottom:10px;">Withdrawal &amp; Commission Policy</h3>
      <ul style="padding-left:18px; color:#475569; font-size:14px; display:grid; gap:6px; margin:0 0 22px;">
        <li>Client withdrawals are processed strictly from <strong>Main Balance</strong> and <strong>Referral Balance</strong> via USDT, Bitcoin, or Ethereum.</li>
        <li>Every deposit, withdrawal, investment allocation, daily ROI credit, and referral commission triggers an automatic email notification and printable transaction receipt.</li>
        <li>Registered Office: <?= e($officeAddress) ?>.</li>
      </ul>
    </div>

    <footer class="receipt-footer" style="border-top:1px solid #e2e8f0; background:#f8fafc;">
      Issued by <?= e($siteTitle) ?> (<?= e($siteDomain) ?>) &middot; <?= e($supportPhone) ?> &middot; <?= e($supportEmail) ?>. Generated <?= date('j M Y') ?>.
    </footer>
  </article>

</body>
</html>
