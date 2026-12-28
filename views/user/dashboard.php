<?php
$refBal = (float) ($user['referral_balance'] ?? 0);
$netWorth = (float) $user['balance'] + (float) $user['interest_balance'] + $refBal + (float) $activeCapital;
$bannerActive = (int) setting('banner_active', 1) === 1;
$bannerTitle = (string) setting('banner_title', 'Notification');
$bannerMsg = (string) setting('banner_message', 'Welcome to your TrustedFundsLtd Command Center. All settlement desks are operational.');

$step1Done = ((float) ($user['total_deposit'] ?? 0) > 0 || (float) $user['balance'] > 0);
$step2Done = ((int) $activeCount > 0 || (float) ($user['total_invest'] ?? 0) > 0);
$step3Done = ((float) $user['interest_balance'] > 0 || $refBal > 0);
$completedSteps = ($step1Done ? 1 : 0) + ($step2Done ? 1 : 0) + ($step3Done ? 1 : 0);
?>

<?php if ($bannerActive): ?>
  <div class="cc-notify">
    <div class="cc-notify-dot" aria-hidden="true"></div>
    <div>
      <div class="cc-notify-title"><?= e(__($bannerTitle)) ?></div>
      <div class="cc-notify-msg"><?= e(__($bannerMsg)) ?></div>
    </div>
  </div>
<?php endif; ?>

<div class="cc-heading">
  <h1><?= e(__('Welcome,')) ?> <span><?= e($user['firstname'] ?? __('Investor')) ?></span></h1>
  <div class="cc-subtitle"><?= e(__('YOUR SIMPLE INVESTMENT DASHBOARD')) ?></div>
</div>

<!-- Net Worth & Plain-English Balances -->
<div class="cc-networth-card">
  <div class="cc-networth-watermark" aria-hidden="true">$</div>
  <span class="cc-nw-pill"><?= e(__('TOTAL ACCOUNT VALUE')) ?></span>
  <div class="cc-nw-amount mono"><?= money($netWorth) ?></div>
  <div class="cc-nw-sub">
    <span class="cc-green-dot"></span>
    <?= e(__('All wallets and active investments combined')) ?>
  </div>

  <div class="cc-nw-grid">
    <div class="cc-nw-stat">
      <span><?= e(__('WALLET BALANCE')) ?></span>
      <strong class="mono"><?= money($user['balance']) ?></strong>
      <small class="cc-stat-hint"><?= e(__('Ready to invest')) ?></small>
    </div>
    <div class="cc-nw-stat">
      <span><?= e(__('MAIN BALANCE')) ?></span>
      <strong class="mono"><?= money($user['interest_balance']) ?></strong>
      <small class="cc-stat-hint"><?= e(__('Profits · Withdrawable')) ?></small>
    </div>
    <div class="cc-nw-stat">
      <span><?= e(__('REFERRAL BALANCE')) ?></span>
      <strong class="mono"><?= money($refBal) ?></strong>
      <small class="cc-stat-hint"><?= e(__('Invite bonuses · Withdrawable')) ?></small>
    </div>
    <div class="cc-nw-stat">
      <span><?= e(__('ACTIVE INVESTMENT')) ?></span>
      <strong class="mono"><?= money($activeCapital) ?></strong>
      <small class="cc-stat-hint"><?= e(__('Currently earning')) ?></small>
    </div>
  </div>
</div>

<!-- One-Tap Quick Actions (Beginner-friendly mobile shortcuts) -->
<div class="qa-grid">
  <a href="/dashboard/deposit" class="qa-tile qa-tile--deposit">
    <img src="/assets/img/icons/deposit.png" alt="">
    <strong><?= e(__('Deposit Funds')) ?></strong>
    <span><?= e(__('Add crypto & upload proof')) ?></span>
  </a>
  <a href="/dashboard/plans" class="qa-tile qa-tile--invest">
    <img src="/assets/img/icons/invest.png" alt="">
    <strong><?= e(__('Invest in Plan')) ?></strong>
    <span><?= e(__('Start earning daily returns')) ?></span>
  </a>
  <a href="/dashboard/withdraw" class="qa-tile qa-tile--withdraw">
    <img src="/assets/img/icons/payout.png" alt="">
    <strong><?= e(__('Withdraw Funds')) ?></strong>
    <span><?= e(__('Send profits to your wallet')) ?></span>
  </a>
  <a href="/dashboard/referrals" class="qa-tile qa-tile--refer">
    <img src="/assets/img/icons/referral.png" alt="">
    <strong><?= e(__('Invite Friends')) ?></strong>
    <span><?= e(__('Earn 5-level bonuses')) ?></span>
  </a>
</div>

<!-- Beginner 3-Step Getting Started Checklist -->
<?php if ($completedSteps < 3): ?>
<div class="card qs-card" style="margin-bottom:24px;">
  <div class="panel-header" style="margin-bottom:14px;">
    <div>
      <h3 style="color:#fff; margin-bottom:2px;"><?= e(__('Getting Started Guide')) ?></h3>
      <span class="text-muted" style="font-size:13px;"><?= e(__('Follow these 3 simple steps to start earning')) ?></span>
    </div>
    <span class="badge badge-info"><?= $completedSteps ?> / 3 <?= e(__('Done')) ?></span>
  </div>
  <div class="qs-grid">
    <a href="/dashboard/deposit" class="qs-step <?= $step1Done ? 'is-done' : '' ?>">
      <div class="qs-num"><?= $step1Done ? '&#10003;' : '1' ?></div>
      <div>
        <strong><?= e(__('Deposit Funds')) ?></strong>
        <p><?= e(__('Pick USDT, BTC, or ETH, copy the address, send funds, and upload your screenshot.')) ?></p>
      </div>
    </a>
    <a href="/dashboard/plans" class="qs-step <?= $step2Done ? 'is-done' : '' ?>">
      <div class="qs-num"><?= $step2Done ? '&#10003;' : '2' ?></div>
      <div>
        <strong><?= e(__('Choose an Investment Plan')) ?></strong>
        <p><?= e(__('Pick a plan that fits your budget and activate it from your Wallet Balance.')) ?></p>
      </div>
    </a>
    <a href="/dashboard/withdraw" class="qs-step <?= $step3Done ? 'is-done' : '' ?>">
      <div class="qs-num"><?= $step3Done ? '&#10003;' : '3' ?></div>
      <div>
        <strong><?= e(__('Track & Withdraw Profits')) ?></strong>
        <p><?= e(__('Daily returns go to your Main Balance. Withdraw anytime to your crypto wallet.')) ?></p>
      </div>
    </a>
  </div>
</div>
<?php endif; ?>

<div class="grid-2" style="margin-bottom:24px; align-items:start;">
  <div class="card">
    <div class="panel-header">
      <h3 style="color:#fff;"><?= e(__('Portfolio Equity Trend')) ?></h3>
      <span class="badge badge-success"><?= (int) $activeCount ?> <?= e(__('Active Plan(s)')) ?></span>
    </div>
    <svg viewBox="0 0 500 170" style="width:100%; height:170px;" fill="none" xmlns="http://www.w3.org/2000/svg">
      <defs>
        <linearGradient id="ccArea" x1="0" y1="0" x2="0" y2="1">
          <stop offset="0%" stop-color="#60a5fa" stop-opacity="0.34"/>
          <stop offset="100%" stop-color="#00b884" stop-opacity="0"/>
        </linearGradient>
      </defs>
      <line x1="0" y1="40" x2="500" y2="40" stroke="rgba(148,163,184,0.14)" stroke-dasharray="4 4"/>
      <line x1="0" y1="90" x2="500" y2="90" stroke="rgba(148,163,184,0.14)" stroke-dasharray="4 4"/>
      <line x1="0" y1="140" x2="500" y2="140" stroke="rgba(148,163,184,0.14)" stroke-dasharray="4 4"/>
      <path d="M0 148 L60 136 L125 138 L190 112 L250 104 L315 80 L380 68 L440 42 L500 24 L500 170 L0 170 Z" fill="url(#ccArea)"/>
      <path d="M0 148 L60 136 L125 138 L190 112 L250 104 L315 80 L380 68 L440 42 L500 24" stroke="#34d399" stroke-width="3" stroke-linecap="round"/>
      <circle cx="500" cy="24" r="5" fill="#ecc86e"/>
    </svg>
    <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:14px;">
      <a href="/dashboard/deposit" class="btn btn-primary btn-sm"><?= e(__('Deposit Funds')) ?></a>
      <a href="/dashboard/plans" class="btn btn-dark btn-sm"><?= e(__('Choose a Plan')) ?></a>
      <a href="/dashboard/withdraw" class="btn btn-outline btn-sm"><?= e(__('Withdraw Funds')) ?></a>
    </div>
  </div>

  <div class="card" style="display:grid; gap:18px;">
    <div>
      <div class="panel-header" style="margin-bottom:8px;">
        <h3 style="color:#fff;"><?= e(__('Referral Link')) ?></h3>
        <span class="badge badge-info"><?= e(__('5-Tier Program')) ?></span>
      </div>
      <div class="copy-box">
        <input id="ref-link" type="text" readonly value="<?= e(url('/register?ref=' . urlencode($user['username']))) ?>">
        <button type="button" class="btn btn-primary btn-sm" data-copy-target="#ref-link" data-copied-label="<?= e(__('Copied!')) ?>"><?= e(__('Copy')) ?></button>
      </div>
      <p class="text-muted" style="font-size:12px; margin:8px 0 0;">
        <?= e(__('Share this link to earn bonuses across 5 referral levels when friends invest.')) ?>
      </p>
    </div>

    <div>
      <div style="display:flex; justify-content:space-between; font-size:13.5px; margin-bottom:6px; color:#e2e8f0;">
        <strong><?= e(__('Account Rank')) ?>: <?= e(__($currentRank ? $currentRank['rank_label'] : 'Starter')) ?></strong>
        <span class="mono text-muted"><?= (int) $rankProgress ?>%</span>
      </div>
      <div class="progress"><span style="width:<?= max(6, min(100, (int) $rankProgress)) ?>%"></span></div>
      <p class="text-muted" style="font-size:12.5px; margin:8px 0 0;">
        <?php if ($nextRank): ?>
          <?= e(__('Next rank')) ?>: <strong style="color:#fff;"><?= e(__($nextRank['rank_label'])) ?></strong> (<?= money($nextRank['min_invest']) ?>)
        <?php else: ?>
          <?= e(__('Top tier unlocked. Contact your desk advisor for bespoke mandates.')) ?>
        <?php endif; ?>
      </p>
    </div>

    <div style="display:flex; justify-content:space-between; align-items:center; padding-top:12px; border-top:1px solid rgba(148,163,184,0.14); font-size:13.5px;">
      <span style="color:#cbd5e1;"><?= e(__('Identity Verification (KYC)')) ?></span>
      <a href="/dashboard/kyc"><?= status_badge($user['identity_verify'], 'kyc') ?></a>
    </div>
  </div>
</div>

<div class="card">
  <div class="panel-header">
    <h3 style="color:#fff;"><?= e(__('Recent Transactions & Receipts')) ?></h3>
    <a href="/dashboard/transactions" class="btn btn-outline btn-sm"><?= e(__('Full Ledger')) ?></a>
  </div>
  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr><th><?= e(__('Receipt #')) ?></th><th><?= e(__('Description')) ?></th><th><?= e(__('Wallet')) ?></th><th><?= e(__('Amount')) ?></th><th><?= e(__('Date')) ?></th><th><?= e(__('Receipt')) ?></th></tr>
      </thead>
      <tbody>
        <?php if (!$recentTxns): ?>
          <tr><td colspan="6" class="text-center text-muted"><?= e(__('No transactions recorded yet.')) ?></td></tr>
        <?php else: foreach ($recentTxns as $t): ?>
          <tr>
            <td class="mono" style="font-size:12.5px; color:#a5b4fc;"><?= e(receipt_no($t['id'])) ?></td>
            <td><?= e($t['remarks']) ?></td>
            <td><span class="badge badge-neutral"><?= e(__(ucfirst($t['balance_type']))) ?></span></td>
            <td class="mono <?= $t['trx_type'] === '+' ? 'text-accent' : 'text-danger' ?>"><strong><?= e($t['trx_type']) ?><?= money($t['amount']) ?></strong></td>
            <td class="text-muted"><?= e(time_ago($t['created_at'])) ?></td>
            <td><a href="/dashboard/receipt/<?= (int) $t['id'] ?>" class="btn btn-outline btn-sm"><?= e(__('Receipt')) ?></a></td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
