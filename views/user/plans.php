<div class="card" style="margin-bottom:22px; display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:14px;">
  <div>
    <div class="text-muted" style="font-size:12.5px;"><?= e(__('Available Balances')) ?></div>
    <div style="display:flex; gap:24px; flex-wrap:wrap; margin-top:4px;">
      <span><?= e(__('Wallet Balance')) ?>: <strong class="mono"><?= money($user['balance']) ?></strong></span>
      <span><?= e(__('Main Balance')) ?>: <strong class="mono text-accent"><?= money($user['interest_balance']) ?></strong></span>
      <span><?= e(__('Referral Balance')) ?>: <strong class="mono"><?= money($user['referral_balance'] ?? 0) ?></strong></span>
    </div>
  </div>
  <a href="/dashboard/deposit" class="btn btn-primary btn-sm">+ <?= e(__('Add Funds')) ?></a>
</div>

<div class="slider-wrap" data-slider>
  <div class="slider-head">
    <span class="text-muted" style="font-size:13px; font-weight:600;"><?= e(__('Swipe or slide to pick an investment plan')) ?></span>
    <div class="slider-controls">
      <button type="button" class="slider-btn" data-slider-prev aria-label="<?= e(__('Previous')) ?>">&lsaquo;</button>
      <button type="button" class="slider-btn" data-slider-next aria-label="<?= e(__('Next')) ?>">&rsaquo;</button>
    </div>
  </div>
  <div class="slider-track">
    <?php foreach ($plans as $plan): $pid = (int) $plan['id']; ?>
      <div class="plan-card slider-slide <?= (int) $plan['featured'] === 1 ? 'featured' : '' ?>">
        <?php if ($plan['badge']): ?><span class="plan-badge"><?= e(__($plan['badge'])) ?></span><?php endif; ?>
        <span class="plan-tag"><?= e(__($plan['strategy_tag'])) ?></span>
        <h3 style="margin-top:6px;"><?= e(__($plan['name'])) ?></h3>
        <div class="plan-rate mono"><?= number_format((float) $plan['profit_rate'], 2) ?>% <span>/ <?= e(__($plan['interval_label'])) ?></span></div>
        <p class="plan-desc"><?= e(__($plan['description'])) ?></p>
        <ul class="plan-list">
          <li><span><?= e(__('Min')) ?></span><strong><?= money($plan['minimum_amount']) ?></strong></li>
          <li><span><?= e(__('Max')) ?></span><strong><?= money($plan['maximum_amount']) ?></strong></li>
          <li><span><?= e(__('Cycles')) ?></span><strong><?= (int) $plan['maturity'] ?></strong></li>
          <li><span><?= e(__('Principal Back')) ?></span><strong><?= (int) $plan['is_capital_back'] === 1 ? e(__('Yes')) : e(__('No')) ?></strong></li>
        </ul>

        <form action="/dashboard/plans/allocate" method="post" style="margin-top:auto;">
          <?= csrf_field() ?>
          <input type="hidden" name="plan_id" value="<?= $pid ?>">
          <div class="form-group" style="margin-bottom:10px;">
            <label class="form-label" style="font-size:12px;"><?= e(__('Funding Wallet')) ?></label>
            <select name="wallet_type" class="form-control" style="padding:8px 10px; font-size:13px;">
              <option value="deposit"><?= e(__('Wallet Balance')) ?> (<?= money($user['balance']) ?>)</option>
              <option value="main"><?= e(__('Main Balance')) ?> (<?= money($user['interest_balance']) ?>)</option>
              <option value="referral"><?= e(__('Referral Balance')) ?> (<?= money($user['referral_balance'] ?? 0) ?>)</option>
            </select>
          </div>
          <div class="form-group" style="margin-bottom:12px;">
            <label class="form-label" style="font-size:12px;"><?= e(__('Amount (USD)')) ?></label>
            <input id="plan-amt-<?= $pid ?>" type="number" step="0.01" name="amount" required min="<?= e($plan['minimum_amount']) ?>" max="<?= e($plan['maximum_amount']) ?>" value="<?= e($plan['minimum_amount']) ?>" class="form-control mono" style="padding:8px 10px; font-size:13.5px;">
            <input type="range" class="range-slider" min="<?= e($plan['minimum_amount']) ?>" max="<?= e($plan['maximum_amount']) ?>" step="50" value="<?= e($plan['minimum_amount']) ?>" data-sync-range="#plan-amt-<?= $pid ?>" aria-label="<?= e(__('Amount slider')) ?>">
          </div>
          <button type="submit" class="btn <?= (int) $plan['featured'] === 1 ? 'btn-primary' : 'btn-dark' ?> btn-block btn-sm"><?= e(__('Deploy Allocation')) ?></button>
        </form>
      </div>
    <?php endforeach; ?>
  </div>
  <div class="slider-dots"></div>
</div>
