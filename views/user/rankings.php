<div class="card" style="margin-bottom:24px;">
  <h3 style="margin-bottom:4px;"><?= e(__('Your Investor Tier Progression')) ?></h3>
  <p class="text-muted" style="margin:0;"><?= e(__('Total Allocated')) ?>: <strong class="mono"><?= money($user['total_invest']) ?></strong> &middot; <?= e(__('Total Deposited')) ?>: <strong class="mono"><?= money($user['total_deposit']) ?></strong> &middot; <?= e(__('Total Earned')) ?>: <strong class="mono text-accent"><?= money($user['total_interest_balance']) ?></strong></p>
</div>

<div class="slider-wrap" data-slider>
  <div class="slider-head">
    <span class="text-muted" style="font-size:13px; font-weight:600;"><?= e(__('Swipe or slide through Investor Tiers')) ?></span>
    <div class="slider-controls">
      <button type="button" class="slider-btn" data-slider-prev aria-label="<?= e(__('Previous')) ?>">&lsaquo;</button>
      <button type="button" class="slider-btn" data-slider-next aria-label="<?= e(__('Next')) ?>">&rsaquo;</button>
    </div>
  </div>
  <div class="slider-track">
  <?php foreach ($rankings as $idx => $rank):
    $unlocked = ((float) $user['total_invest'] >= (float) $rank['min_invest'] && (float) $user['total_deposit'] >= (float) $rank['min_deposit']);
    $pct = (float) $rank['min_invest'] > 0 ? min(100, round(((float) $user['total_invest'] / (float) $rank['min_invest']) * 100)) : 100;
    $medal = $idx >= 3 ? 'gold.png' : ($idx >= 1 ? 'silver.png' : 'bronze.png');
  ?>
    <div class="card slider-slide-3" style="<?= $unlocked ? 'border-color:var(--accent); box-shadow:0 12px 30px rgba(0,192,135,0.12);' : '' ?>">
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
        <div style="display:flex; align-items:center; gap:10px;">
          <img src="/assets/img/ranks/<?= e($medal) ?>" alt="<?= e(__($rank['rank_label'])) ?>" class="rank-medal">
          <span class="badge <?= $unlocked ? 'badge-success' : 'badge-neutral' ?>"><?= e(__($rank['rank_name'])) ?></span>
        </div>
        <strong class="mono text-accent">+<?= money($rank['bonus_reward']) ?> <?= e(__('Bonus')) ?></strong>
      </div>
      <h3><?= e(__($rank['rank_label'])) ?></h3>
      <p class="text-muted" style="font-size:13.5px; margin:0 0 14px;"><?= e(__($rank['description'])) ?></p>
      <div style="font-size:12.5px; display:grid; gap:6px; margin-bottom:12px;">
        <div style="display:flex; justify-content:space-between;"><span><?= e(__('Min. Allocated')) ?></span><strong class="mono"><?= money($rank['min_invest']) ?></strong></div>
        <div style="display:flex; justify-content:space-between;"><span><?= e(__('Min. Deposited')) ?></span><strong class="mono"><?= money($rank['min_deposit']) ?></strong></div>
        <div style="display:flex; justify-content:space-between;"><span><?= e(__('Min. Earnings')) ?></span><strong class="mono"><?= money($rank['min_earning']) ?></strong></div>
      </div>
      <div class="progress"><span style="width:<?= $pct ?>%"></span></div>
      <div class="text-muted" style="font-size:12px; margin-top:6px;"><?= $unlocked ? e(__('Unlocked')) : $pct . '% ' . e(__('allocation requirement met')) ?></div>
    </div>
  <?php endforeach; ?>
  </div>
  <div class="slider-dots"></div>
</div>
