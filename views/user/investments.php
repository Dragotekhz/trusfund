<div class="card">
  <div class="panel-header">
    <div>
      <h3><?= e(__('Active & Historical Allocations')) ?></h3>
      <span class="text-muted" style="font-size:13px;"><?= e(__('Accrued yields credit automatically when a cycle reaches its due timestamp.')) ?></span>
    </div>
    <div style="display:flex; gap:8px; flex-wrap:wrap;">
      <form action="/dashboard/investments/settle" method="post" class="inline-form">
        <?= csrf_field() ?>
        <button type="submit" class="btn btn-outline btn-sm"><?= e(__('Check & Settle Due Cycles')) ?></button>
      </form>
      <a href="/dashboard/plans" class="btn btn-primary btn-sm">+ <?= e(__('New Allocation')) ?></a>
    </div>
  </div>

  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr><th><?= e(__('Ref ID')) ?></th><th><?= e(__('Strategy')) ?></th><th><?= e(__('Capital')) ?></th><th><?= e(__('Yield / Cycle')) ?></th><th><?= e(__('Progress')) ?></th><th><?= e(__('Next Payout')) ?></th><th><?= e(__('Status')) ?></th></tr>
      </thead>
      <tbody>
        <?php if (!$investments): ?>
          <tr><td colspan="7" class="text-center text-muted"><?= e(__('You have not allocated to any strategy yet.')) ?></td></tr>
        <?php else: foreach ($investments as $inv):
          $pct = $inv['maturity'] > 0 ? min(100, round(($inv['cycles_completed'] / $inv['maturity']) * 100)) : 0;
        ?>
          <tr>
            <td class="mono" style="font-size:12.5px;"><?= e($inv['trx_id']) ?></td>
            <td><strong><?= e(__($inv['plan_name'])) ?></strong><br><span class="text-muted" style="font-size:12px;"><?= number_format((float) $inv['profit_rate'], 2) ?>% <?= e(__($inv['interval_label'])) ?></span></td>
            <td class="mono"><strong><?= money($inv['amount']) ?></strong></td>
            <td class="mono text-accent"><strong><?= money($inv['profit_per_cycle']) ?></strong></td>
            <td style="min-width:130px;">
              <div style="font-size:12px; margin-bottom:4px;" class="mono"><?= (int) $inv['cycles_completed'] ?> / <?= (int) $inv['maturity'] ?> <?= e(__('cycles')) ?> (<?= $pct ?>%)</div>
              <div class="progress"><span style="width:<?= $pct ?>%"></span></div>
            </td>
            <td class="text-muted" style="font-size:12.5px;"><?= (int) $inv['status'] === 1 ? e(date('M j, H:i', strtotime($inv['next_payout_at']))) : e(__('Completed')) ?></td>
            <td><?= status_badge($inv['status'], 'investment') ?></td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
