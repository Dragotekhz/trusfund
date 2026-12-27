<?php
$refBal = (float) ($user['referral_balance'] ?? 0);
$netWorth = (float) $user['balance'] + (float) $user['interest_balance'] + $refBal + (float) $activeCapital;
$bannerActive = (int) setting('banner_active', 1) === 1;
$bannerTitle = (string) setting('banner_title', 'Notification');
$bannerMsg = (string) setting('banner_message', 'Welcome to your TrustedFundsLtd Command Center. All settlement desks are operational.');
?>

<?php if ($bannerActive): ?>
  <div class="cc-notify">
    <div class="cc-notify-dot" aria-hidden="true">&#128276;</div>
    <div>
      <div class="cc-notify-title"><?= e($bannerTitle) ?></div>
      <div class="cc-notify-msg"><?= e($bannerMsg) ?></div>
    </div>
  </div>
<?php endif; ?>

<div class="cc-heading">
  <h1>Command <span>Center</span></h1>
  <div class="cc-subtitle">Real-Time Financial Telemetry</div>
</div>

<div class="cc-networth-card">
  <div class="cc-networth-watermark" aria-hidden="true">$</div>
  <span class="cc-nw-pill">Net Worth</span>
  <div class="cc-nw-amount mono"><?= money($netWorth) ?></div>
  <div class="cc-nw-sub">
    <span class="pulse-dot"></span>
    Aggregated Assets &middot; <?= e(account_code($user['id'])) ?>
  </div>

  <div class="cc-nw-grid">
    <div class="cc-nw-stat">
      <span>Wallet Balance</span>
      <strong class="mono"><?= money($user['balance']) ?></strong>
    </div>
    <div class="cc-nw-stat">
      <span>Main Balance</span>
      <strong class="mono"><?= money($user['interest_balance']) ?></strong>
    </div>
    <div class="cc-nw-stat">
      <span>Referral Balance</span>
      <strong class="mono"><?= money($refBal) ?></strong>
    </div>
    <div class="cc-nw-stat">
      <span>Running Active Investment</span>
      <strong class="mono"><?= money($activeCapital) ?></strong>
    </div>
  </div>
</div>

<div class="grid-2" style="margin-bottom:24px; align-items:start;">
  <div class="card">
    <div class="panel-header">
      <h3 style="color:#fff;">Portfolio Equity Trend</h3>
      <span class="badge badge-success"><?= (int) $activeCount ?> Active Mandate(s)</span>
    </div>
    <svg viewBox="0 0 500 170" style="width:100%; height:170px;" fill="none" xmlns="http://www.w3.org/2000/svg">
      <defs>
        <linearGradient id="ccArea" x1="0" y1="0" x2="0" y2="1">
          <stop offset="0%" stop-color="#818cf8" stop-opacity="0.34"/>
          <stop offset="100%" stop-color="#818cf8" stop-opacity="0"/>
        </linearGradient>
      </defs>
      <line x1="0" y1="40" x2="500" y2="40" stroke="rgba(148,163,184,0.14)" stroke-dasharray="4 4"/>
      <line x1="0" y1="90" x2="500" y2="90" stroke="rgba(148,163,184,0.14)" stroke-dasharray="4 4"/>
      <line x1="0" y1="140" x2="500" y2="140" stroke="rgba(148,163,184,0.14)" stroke-dasharray="4 4"/>
      <path d="M0 148 L60 136 L125 138 L190 112 L250 104 L315 80 L380 68 L440 42 L500 24 L500 170 L0 170 Z" fill="url(#ccArea)"/>
      <path d="M0 148 L60 136 L125 138 L190 112 L250 104 L315 80 L380 68 L440 42 L500 24" stroke="#818cf8" stroke-width="3" stroke-linecap="round"/>
      <circle cx="500" cy="24" r="5" fill="#34d399"/>
    </svg>
    <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:14px;">
      <a href="/dashboard/deposit" class="btn btn-primary btn-sm">Deposit Funds</a>
      <a href="/dashboard/plans" class="btn btn-dark btn-sm">Allocate Strategy</a>
      <a href="/dashboard/withdraw" class="btn btn-outline btn-sm">Request Payout</a>
    </div>
  </div>

  <div class="card" style="display:grid; gap:18px;">
    <div>
      <div class="panel-header" style="margin-bottom:8px;">
        <h3 style="color:#fff;">Partner Referral Link</h3>
        <span class="badge badge-info">5-Tier Program</span>
      </div>
      <div class="copy-box">
        <input id="ref-link" type="text" readonly value="<?= e(url('/register?ref=' . urlencode($user['username']))) ?>">
        <button type="button" class="btn btn-primary btn-sm" data-copy-target="#ref-link">Copy</button>
      </div>
    </div>

    <div>
      <div style="display:flex; justify-content:space-between; font-size:13.5px; margin-bottom:6px; color:#e2e8f0;">
        <strong>Tier Progress: <?= e($currentRank ? $currentRank['rank_label'] : 'Starter') ?></strong>
        <span class="mono text-muted"><?= (int) $rankProgress ?>%</span>
      </div>
      <div class="progress"><span style="width:<?= max(6, min(100, (int) $rankProgress)) ?>%"></span></div>
      <p class="text-muted" style="font-size:12.5px; margin:8px 0 0;">
        <?php if ($nextRank): ?>
          Next tier: <strong style="color:#fff;"><?= e($nextRank['rank_label']) ?></strong> at <?= money($nextRank['min_invest']) ?> total allocation.
        <?php else: ?>
          Top tier unlocked. Contact your desk advisor for bespoke mandates.
        <?php endif; ?>
      </p>
    </div>

    <div style="display:flex; justify-content:space-between; align-items:center; padding-top:12px; border-top:1px solid rgba(148,163,184,0.14); font-size:13.5px;">
      <span style="color:#cbd5e1;">Identity Verification (KYC)</span>
      <?= status_badge($user['identity_verify'], 'kyc') ?>
    </div>
  </div>
</div>

<div class="card">
  <div class="panel-header">
    <h3 style="color:#fff;">Recent Transactions &amp; Receipts</h3>
    <a href="/dashboard/transactions" class="btn btn-outline btn-sm">Full Ledger</a>
  </div>
  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr><th>Receipt #</th><th>Description</th><th>Wallet</th><th>Amount</th><th>Date</th><th>Receipt</th></tr>
      </thead>
      <tbody>
        <?php if (!$recentTxns): ?>
          <tr><td colspan="6" class="text-center text-muted">No transactions recorded yet.</td></tr>
        <?php else: foreach ($recentTxns as $t): ?>
          <tr>
            <td class="mono" style="font-size:12.5px; color:#a5b4fc;"><?= e(receipt_no($t['id'])) ?></td>
            <td><?= e($t['remarks']) ?></td>
            <td><span class="badge badge-neutral"><?= e(ucfirst($t['balance_type'])) ?></span></td>
            <td class="mono <?= $t['trx_type'] === '+' ? 'text-accent' : 'text-danger' ?>"><strong><?= e($t['trx_type']) ?><?= money($t['amount']) ?></strong></td>
            <td class="text-muted"><?= e(time_ago($t['created_at'])) ?></td>
            <td><a href="/dashboard/receipt/<?= (int) $t['id'] ?>" class="btn btn-outline btn-sm">Receipt</a></td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
