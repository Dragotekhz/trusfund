<div class="card" style="margin-bottom:24px; background:linear-gradient(135deg,#071324,#0d2038,#162246); color:#fff; border-color:rgba(236,200,110,0.28);">
  <span class="eyebrow eyebrow-dark"><?= e(__('Referral Program')) ?></span>
  <h3 style="color:#fff; font-size:1.5rem; margin-bottom:6px;"><?= e(__('Your Referral Link')) ?></h3>
  <p style="color:#cbd5e1; margin:0 0 16px; max-width:600px;">
    <?= e(__('Share your referral link with friends or clients. Whenever someone signs up with your link and makes an approved deposit, you automatically earn your referral bonus credited directly to your Referral Balance.')) ?>
  </p>
  <div class="copy-box" style="max-width:560px; background:rgba(255,255,255,0.06); border-color:rgba(255,255,255,0.16);">
    <input id="partner-link" type="text" readonly style="color:#fff;" value="<?= e(abs_url('/register?ref=' . urlencode($user['username']))) ?>">
    <button type="button" class="btn btn-primary btn-sm" data-copy-target="#partner-link" data-copied-label="<?= e(__('Copied!')) ?>"><?= e(__('Copy Link')) ?></button>
  </div>
</div>

<div class="grid-2" style="align-items:start;">
  <div class="card">
    <div class="panel-header"><h3><?= e(__('Referred Members')) ?> (<?= count($referrals) ?>)</h3></div>
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th><?= e(__('Member')) ?></th><th><?= e(__('Deposited')) ?></th><th><?= e(__('Joined')) ?></th></tr></thead>
        <tbody>
          <?php if (!$referrals): ?>
            <tr><td colspan="3" class="text-center text-muted"><?= e(__('No referrals yet. Share your link to start building your network.')) ?></td></tr>
          <?php else: foreach ($referrals as $r): ?>
            <tr>
              <td><strong><?= e($r['firstname'] . ' ' . $r['lastname']) ?></strong><br><span class="text-muted" style="font-size:12px;">@<?= e($r['username']) ?></span></td>
              <td class="mono"><?= money($r['total_deposit'] ?? 0) ?></td>
              <td class="text-muted"><?= e(date('M j, Y', strtotime($r['created_at']))) ?></td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="card">
    <div class="panel-header"><h3><?= e(__('Commission History')) ?></h3></div>
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th><?= e(__('From')) ?></th><th><?= e(__('Amount')) ?></th><th><?= e(__('Date')) ?></th></tr></thead>
        <tbody>
          <?php if (!$bonuses): ?>
            <tr><td colspan="3" class="text-center text-muted"><?= e(__('No referral commissions earned yet.')) ?></td></tr>
          <?php else: foreach ($bonuses as $b): ?>
            <tr>
              <td>@<?= e($b['from_username']) ?></td>
              <td class="mono text-accent"><strong>+<?= money($b['amount']) ?></strong></td>
              <td class="text-muted"><?= e(time_ago($b['created_at'])) ?></td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
