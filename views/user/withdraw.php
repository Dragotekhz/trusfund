<div class="grid-2" style="align-items:start; margin-bottom:24px;">
  <div class="card">
    <h3 style="margin-bottom:6px;"><?= e(__('Request a Payout')) ?></h3>
    <p class="text-muted" style="font-size:13.5px; margin:0 0 18px;"><?= e(__('Withdrawals are permitted strictly from your Main Balance or Referral Balance via USDT, Bitcoin, or Ethereum.')) ?></p>

    <form action="/dashboard/withdraw" method="post">
      <?= csrf_field() ?>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label"><?= e(__('Source Balance (Withdrawable Only)')) ?></label>
          <select name="wallet_type" class="form-control" required>
            <option value="main"><?= e(__('Main Balance')) ?> (<?= money($user['interest_balance']) ?>)</option>
            <option value="referral"><?= e(__('Referral Balance')) ?> (<?= money($user['referral_balance'] ?? 0) ?>)</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label"><?= e(__('Payout Method')) ?></label>
          <select name="method_id" class="form-control" required>
            <?php foreach ($methods as $m): ?>
              <option value="<?= (int) $m['id'] ?>"><?= e($m['name']) ?> (<?= e(__('Fee')) ?>: $<?= number_format((float) $m['fixed_charge'], 2) ?> + <?= number_format((float) $m['percent_charge'], 1) ?>%)</option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label"><?= e(__('Amount (USD)')) ?></label>
        <input type="number" step="0.01" name="amount" required min="1" class="form-control mono" placeholder="250.00">
      </div>

      <div class="form-group">
        <label class="form-label"><?= e(__('Destination Crypto Wallet Address')) ?></label>
        <input type="text" name="destination" required class="form-control mono" value="<?= e($user['wallet_trc20']) ?>" placeholder="<?= e(__('Enter your USDT (TRC20), BTC, or ETH wallet address')) ?>">
      </div>

      <button type="submit" class="btn btn-primary btn-lg btn-block"><?= e(__('Submit Withdrawal Request')) ?></button>
    </form>
  </div>

  <div class="card">
    <h3 style="margin-bottom:14px;"><?= e(__('Supported Payout Networks')) ?></h3>
    <div style="display:grid; gap:12px;">
      <?php foreach ($methods as $m):
        $mLower = strtolower($m['name']);
        $thumb = str_contains($mLower, 'bitcoin') ? 'btc.png' : (str_contains($mLower, 'eth') ? 'eth.png' : 'usdt.png');
      ?>
        <div style="padding:14px; border:1px solid rgba(148,163,184,0.16); border-radius:12px; display:flex; justify-content:space-between; align-items:center; gap:12px;">
          <div style="display:flex; align-items:center; gap:12px;">
            <img src="/assets/img/gateways/<?= e($thumb) ?>" alt="<?= e($m['name']) ?>" class="rail-thumb">
            <div>
              <strong><?= e($m['name']) ?></strong>
              <div class="text-muted" style="font-size:12px;"><?= e($m['network']) ?> &middot; <?= e(__($m['processing_time'])) ?></div>
            </div>
          </div>
          <div style="text-align:right; font-size:12px;" class="mono">
            <?= e(__('Min')) ?> <?= money($m['min_amount']) ?><br>
            <span class="text-muted">$<?= number_format((float) $m['fixed_charge'], 2) ?> + <?= number_format((float) $m['percent_charge'], 1) ?>%</span>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <p class="text-muted" style="font-size:12.5px; margin:14px 0 0;"><?= e(__('Active payout days')) ?>: <strong><?= e(setting('payout_days')) ?></strong></p>
  </div>
</div>

<div class="card">
  <div class="panel-header"><h3><?= e(__('Withdrawal History')) ?></h3></div>
  <div class="table-wrap">
    <table class="data-table">
      <thead><tr><th><?= e(__('Ref ID')) ?></th><th><?= e(__('Method')) ?></th><th><?= e(__('Destination')) ?></th><th><?= e(__('Gross')) ?></th><th><?= e(__('Fee')) ?></th><th><?= e(__('Net Payout')) ?></th><th><?= e(__('Status')) ?></th><th><?= e(__('Date')) ?></th></tr></thead>
      <tbody>
        <?php if (!$payouts): ?>
          <tr><td colspan="8" class="text-center text-muted"><?= e(__('No withdrawal requests submitted yet.')) ?></td></tr>
        <?php else: foreach ($payouts as $p): ?>
          <tr>
            <td class="mono" style="font-size:12.5px;"><?= e($p['trx_id']) ?></td>
            <td><?= e($p['method_name']) ?></td>
            <td class="mono" style="font-size:12px; max-width:180px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;"><?= e($p['destination']) ?></td>
            <td class="mono"><?= money($p['amount']) ?></td>
            <td class="mono text-muted"><?= money($p['charge']) ?></td>
            <td class="mono text-accent"><strong><?= money($p['net_amount']) ?></strong></td>
            <td><?= status_badge($p['status'], 'payout') ?></td>
            <td class="text-muted"><?= e(time_ago($p['created_at'])) ?></td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
