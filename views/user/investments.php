<div class="card">
  <div class="panel-header">
    <div>
      <h3>Active &amp; Historical Allocations</h3>
      <span class="text-muted" style="font-size:13px;">Accrued yields credit automatically when a cycle reaches its due timestamp.</span>
    </div>
    <div style="display:flex; gap:8px; flex-wrap:wrap;">
      <form action="/dashboard/investments/settle" method="post" class="inline-form">
        <?= csrf_field() ?>
        <button type="submit" class="btn btn-outline btn-sm">Check &amp; Settle Due Cycles</button>
      </form>
      <a href="/dashboard/plans" class="btn btn-primary btn-sm">+ New Allocation</a>
    </div>
  </div>

  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr><th>Ref ID</th><th>Strategy</th><th>Capital</th><th>Yield / Cycle</th><th>Progress</th><th>Next Payout</th><th>Status</th></tr>
      </thead>
      <tbody>
        <?php if (!$investments): ?>
          <tr><td colspan="7" class="text-center text-muted">You have not allocated to any strategy yet.</td></tr>
        <?php else: foreach ($investments as $inv):
          $pct = $inv['maturity'] > 0 ? min(100, round(($inv['cycles_completed'] / $inv['maturity']) * 100)) : 0;
        ?>
          <tr>
            <td class="mono" style="font-size:12.5px;"><?= e($inv['trx_id']) ?></td>
            <td><strong><?= e($inv['plan_name']) ?></strong><br><span class="text-muted" style="font-size:12px;"><?= number_format((float) $inv['profit_rate'], 2) ?>% <?= e($inv['interval_label']) ?></span></td>
            <td class="mono"><strong><?= money($inv['amount']) ?></strong></td>
            <td class="mono text-accent"><strong><?= money($inv['profit_per_cycle']) ?></strong></td>
            <td style="min-width:130px;">
              <div style="font-size:12px; margin-bottom:4px;" class="mono"><?= (int) $inv['cycles_completed'] ?> / <?= (int) $inv['maturity'] ?> cycles (<?= $pct ?>%)</div>
              <div class="progress"><span style="width:<?= $pct ?>%"></span></div>
            </td>
            <td class="text-muted" style="font-size:12.5px;"><?= (int) $inv['status'] === 1 ? e(date('M j, H:i', strtotime($inv['next_payout_at']))) : 'Completed' ?></td>
            <td><?= status_badge($inv['status'], 'investment') ?></td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
