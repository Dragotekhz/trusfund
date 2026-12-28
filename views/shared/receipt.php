<?php
$rctNo = receipt_no($tx['id']);
$acctId = account_code($owner['id']);
$category = tx_category_label($tx['remarks']);
$sign = $tx['trx_type'] === '-' ? '-' : '+';
$statusClass = match ($statusLabel) {
    'Pending' => 'receipt-status-pending',
    'Rejected' => 'receipt-status-bad',
    default => 'receipt-status-ok',
};
$currency = setting('currency', 'USD');
$siteTitle = setting('site_title', 'TrustedFundsLtd');
$supportEmail = setting('support_email', 'support@trustedfundsltd.com');
?>
<!DOCTYPE html>
<html lang="<?= e(current_lang()) ?>" dir="<?= e(lang_dir()) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Receipt <?= e($rctNo) ?> — <?= e($siteTitle) ?></title>
  <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body class="receipt-page">

  <div class="receipt-toolbar">
    <a href="<?= e($backUrl) ?>" class="receipt-back">&larr; <?= e(__('Back')) ?></a>
    <button type="button" class="receipt-print-btn" onclick="window.print()">&#128424; <?= e(__('Print / save as PDF')) ?></button>
  </div>

  <article class="receipt-card">
    <header class="receipt-header">
      <div class="receipt-brand-pill">
        <span class="receipt-brand-icon">TF</span>
        <span><?= e($siteTitle) ?></span>
      </div>
      <div class="receipt-meta">
        TRANSACTION<br>RECEIPT
        <strong><?= e($rctNo) ?></strong>
      </div>
    </header>

    <div class="receipt-hero">
      <div class="receipt-amount"><?= e($sign) ?><?= money($tx['amount']) ?></div>
      <span class="receipt-status <?= e($statusClass) ?>"><?= e($statusLabel) ?></span>
    </div>

    <div class="receipt-rows">
      <div class="receipt-row">
        <span>Receipt no.</span>
        <strong class="mono"><?= e($rctNo) ?></strong>
      </div>
      <div class="receipt-row">
        <span>Reference ID</span>
        <strong class="mono"><?= e($tx['trx_id']) ?></strong>
      </div>
      <div class="receipt-row">
        <span>Date</span>
        <strong><?= e(date('j M Y, H:i', strtotime($tx['created_at'] ?: 'now'))) ?></strong>
      </div>
      <div class="receipt-row">
        <span>Transaction</span>
        <strong><?= e($category) ?></strong>
      </div>
      <div class="receipt-row">
        <span>Account holder</span>
        <strong><?= e($owner['firstname'] . ' ' . $owner['lastname']) ?></strong>
      </div>
      <div class="receipt-row">
        <span>Account ID</span>
        <strong class="mono"><?= e($acctId) ?></strong>
      </div>
      <div class="receipt-row">
        <span>Details</span>
        <strong><?= e($tx['remarks']) ?> (<?= number_format((float) $tx['amount'], 2) ?> <?= e($currency) ?>)</strong>
      </div>
      <?php if ((float) $tx['charge'] > 0): ?>
        <div class="receipt-row">
          <span>Fee / Charge</span>
          <strong class="mono"><?= money($tx['charge']) ?></strong>
        </div>
      <?php endif; ?>
    </div>

    <div class="receipt-total">
      <span>Total</span>
      <span class="mono"><?= money((float) $tx['amount'] + (float) $tx['charge']) ?></span>
    </div>

    <footer class="receipt-footer">
      Issued by <?= e($siteTitle) ?> &middot; <?= e($supportEmail) ?>. This receipt is a record of the transaction shown and is generated automatically. Capital at risk on investments.
    </footer>
  </article>

</body>
</html>
