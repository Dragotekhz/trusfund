<section class="page-banner">
  <div class="container">
    <span class="eyebrow eyebrow-dark"><?= e(__('Investment Mandates')) ?></span>
    <h1><?= e(__('Trading Strategies & Allocation Tiers')) ?></h1>
    <p><?= e(__('Compare daily cycle rates, capital minimums, durations, and principal-return terms across all active mandates.')) ?></p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="slider-wrap" data-slider style="margin-bottom:48px;">
      <div class="slider-head">
        <span class="text-muted" style="font-size:13px; font-weight:600;"><?= e(__('Swipe or use arrows to compare strategies')) ?></span>
        <div class="slider-controls">
          <button type="button" class="slider-btn" data-slider-prev aria-label="<?= e(__('Previous')) ?>">&lsaquo;</button>
          <button type="button" class="slider-btn" data-slider-next aria-label="<?= e(__('Next')) ?>">&rsaquo;</button>
        </div>
      </div>
      <div class="slider-track">
        <?php foreach ($plans as $plan): ?>
          <div class="plan-card slider-slide <?= (int) $plan['featured'] === 1 ? 'featured' : '' ?>">
            <?php if ($plan['badge']): ?><span class="plan-badge"><?= e(__($plan['badge'])) ?></span><?php endif; ?>
            <span class="plan-tag"><?= e(__($plan['strategy_tag'])) ?></span>
            <h3 style="margin-top:6px;"><?= e(__($plan['name'])) ?></h3>
            <div class="plan-rate mono"><?= number_format((float) $plan['profit_rate'], 2) ?>% <span>/ <?= e(__($plan['interval_label'])) ?></span></div>
            <p class="plan-desc"><?= e(__($plan['description'])) ?></p>
            <ul class="plan-list">
              <li><span><?= e(__('Minimum')) ?></span><strong><?= money($plan['minimum_amount']) ?></strong></li>
              <li><span><?= e(__('Maximum')) ?></span><strong><?= money($plan['maximum_amount']) ?></strong></li>
              <li><span><?= e(__('Duration')) ?></span><strong><?= (int) $plan['maturity'] ?> <?= e(__($plan['interval_label'])) ?></strong></li>
              <li><span><?= e(__('Principal Back')) ?></span><strong><?= (int) $plan['is_capital_back'] === 1 ? e(__('Yes')) : e(__('No')) ?></strong></li>
              <li><span><?= e(__('Projected ROI')) ?></span><strong><?= number_format((float) $plan['profit_rate'] * (int) $plan['maturity'], 1) ?>%</strong></li>
            </ul>
            <a href="<?= current_user() ? '/dashboard/plans' : '/register' ?>" class="btn <?= (int) $plan['featured'] === 1 ? 'btn-primary' : 'btn-dark' ?> btn-block"><?= e(__('Allocate Now')) ?></a>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="slider-dots"></div>
    </div>

    <div class="calc-panel">
      <div>
        <span class="eyebrow eyebrow-dark"><?= e(__('Interactive Calculator')) ?></span>
        <h2 style="color:#fff;"><?= e(__('Model Any Strategy Allocation')) ?></h2>
        <p style="color:#94a3b8; margin-bottom:22px;"><?= e(__('Switch tiers and enter your planned deposit to preview cycle-by-cycle accruals.')) ?></p>
        <div data-yield-calc>
          <div class="form-row">
            <div class="form-group">
              <label class="form-label" for="calc-plan" style="color:#cbd5e1;"><?= e(__('Strategy')) ?></label>
              <select id="calc-plan" class="form-control form-control-dark">
                <?php foreach ($plans as $plan): ?>
                  <option value="<?= (int) $plan['id'] ?>" data-rate="<?= e($plan['profit_rate']) ?>" data-cycles="<?= (int) $plan['maturity'] ?>" data-min="<?= e($plan['minimum_amount']) ?>" data-max="<?= e($plan['maximum_amount']) ?>" data-interval="<?= e(__($plan['interval_label'])) ?>" data-capback="<?= (int) $plan['is_capital_back'] ?>" <?= (int) $plan['featured'] === 1 ? 'selected' : '' ?>>
                    <?= e(__($plan['name'])) ?> (<?= number_format((float) $plan['profit_rate'], 2) ?>%)
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group">
              <label class="form-label" for="calc-amount" style="color:#cbd5e1;"><?= e(__('Capital (USD)')) ?></label>
              <input id="calc-amount" type="number" class="form-control form-control-dark mono" value="5000" min="50" step="50">
              <input id="calc-range-slider" type="range" class="range-slider" min="250" max="50000" step="50" value="5000" aria-label="<?= e(__('Capital slider')) ?>">
            </div>
          </div>
          <div id="calc-range" style="font-size:12.5px; color:#94a3b8;"></div>
        </div>
      </div>
      <div class="calc-output">
        <div style="font-size:12px; text-transform:uppercase; color:#94a3b8;"><?= e(__('Projected Total Return')) ?></div>
        <div class="calc-big mono" id="calc-total-return">$0.00</div>
        <div style="margin-top:14px;">
          <div class="calc-row"><span><?= e(__('Yield per Cycle')) ?></span><strong class="mono text-accent" id="calc-daily">$0.00</strong></div>
          <div class="calc-row"><span><?= e(__('Total Accrued Yield')) ?></span><strong class="mono" id="calc-total-yield">$0.00</strong></div>
          <div class="calc-row"><span><?= e(__('Schedule')) ?></span><strong id="calc-duration">—</strong></div>
        </div>
      </div>
    </div>
  </div>
</section>
