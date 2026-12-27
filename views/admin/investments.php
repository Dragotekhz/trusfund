<div class="card">
  <div class="panel-header">
    <h3>All Client Strategy Allocations</h3>
    <form action="/admin/run-yields" method="post" class="inline-form">
      <?= csrf_field() ?>
      <button type="submit" class="btn btn-primary btn-sm">Run Due Yield Cycle</button>
    </form>
  </div>
  <div class="table-wrap">
    <table class="data-table">
      <thead><tr><th>Ref ID</th><th>Client</th><th>Strategy</th><th>Capital</th><th>Yield/Cycle</th><th>Progress</th><th>Next Payout</th><th>Status</th></tr></thead>
      <tbody>
        <?php foreach ($investments as $inv): ?>
          <tr>
            <td class="mono" style="font-size:12px;"><?= e($inv['trx_id']) ?></td>
            <td>@<?= e($inv['username']) ?></td>
            <td><?= e($inv['plan_name']) ?></td>
            <td class="mono"><strong><?= money($inv['amount']) ?></strong></td>
            <td class="mono text-accent"><?= money($inv['profit_per_cycle']) ?></td>
            <td class="mono"><?= (int) $inv['cycles_completed'] ?> / <?= (int) $inv['maturity'] ?></td>
            <td class="text-muted" style="font-size:12px;"><?= e(date('M j, H:i', strtotime($inv['next_payout_at']))) ?></td>
            <td><?= status_badge($inv['status'], 'investment') ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
