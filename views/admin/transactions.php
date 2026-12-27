<div class="card" style="margin-bottom:24px;">
  <div class="panel-header"><h3>Global Transaction Ledger (<?= count($transactions) ?>)</h3></div>
  <div class="table-wrap">
    <table class="data-table">
      <thead><tr><th>Receipt #</th><th>Client</th><th>Remarks</th><th>Wallet</th><th>Amount</th><th>Balance</th><th>Date</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($transactions as $t): ?>
          <tr>
            <td class="mono" style="font-size:12px;"><?= e(receipt_no($t['id'])) ?></td>
            <td><a href="/admin/users/<?= (int) $t['user_id'] ?>" class="text-accent"><strong>@<?= e($t['username']) ?></strong></a></td>
            <td><?= e($t['remarks']) ?></td>
            <td><span class="badge badge-neutral"><?= e(ucfirst($t['balance_type'])) ?></span></td>
            <td class="mono <?= $t['trx_type'] === '+' ? 'text-accent' : 'text-danger' ?>"><strong><?= e($t['trx_type']) ?><?= money($t['amount']) ?></strong></td>
            <td class="mono"><?= money($t['final_balance']) ?></td>
            <td class="text-muted"><?= e(time_ago($t['created_at'])) ?></td>
            <td><a href="/admin/receipt/<?= (int) $t['id'] ?>" class="btn btn-outline btn-sm">Receipt</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="card">
  <div class="panel-header"><h3>Referral Commission Log</h3></div>
  <div class="table-wrap">
    <table class="data-table">
      <thead><tr><th>Recipient</th><th>From</th><th>Level</th><th>Amount</th><th>Remarks</th><th>Date</th></tr></thead>
      <tbody>
        <?php if (!$bonuses): ?>
          <tr><td colspan="6" class="text-center text-muted">No referral commissions recorded yet.</td></tr>
        <?php else: foreach ($bonuses as $b): ?>
          <tr>
            <td><strong>@<?= e($b['to_username']) ?></strong></td>
            <td>@<?= e($b['from_username']) ?></td>
            <td><span class="badge badge-info">L<?= (int) $b['level'] ?></span></td>
            <td class="mono text-accent"><strong>+<?= money($b['amount']) ?></strong></td>
            <td><?= e($b['remarks']) ?></td>
            <td class="text-muted"><?= e(time_ago($b['created_at'])) ?></td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
