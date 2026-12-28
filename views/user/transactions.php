<div class="card">
  <div class="panel-header">
    <h3 style="color:#fff;"><?= e(__('Transaction Ledger & Receipts')) ?></h3>
    <div class="pill-tabs" style="margin:0;">
      <a href="/dashboard/transactions" class="pill-tab <?= $filter === '' ? 'active' : '' ?>"><?= e(__('All')) ?></a>
      <a href="/dashboard/transactions?type=deposit" class="pill-tab <?= $filter === 'deposit' ? 'active' : '' ?>"><?= e(__('Wallet Balance')) ?></a>
      <a href="/dashboard/transactions?type=main" class="pill-tab <?= $filter === 'main' ? 'active' : '' ?>"><?= e(__('Main Balance')) ?></a>
      <a href="/dashboard/transactions?type=referral" class="pill-tab <?= $filter === 'referral' ? 'active' : '' ?>"><?= e(__('Referral Balance')) ?></a>
    </div>
  </div>
  <div class="table-wrap">
    <table class="data-table">
      <thead><tr><th><?= e(__('Receipt #')) ?></th><th><?= e(__('Description')) ?></th><th><?= e(__('Wallet')) ?></th><th><?= e(__('Amount')) ?></th><th><?= e(__('Charge')) ?></th><th><?= e(__('Balance After')) ?></th><th><?= e(__('Date')) ?></th><th></th></tr></thead>
      <tbody>
        <?php if (!$transactions): ?>
          <tr><td colspan="8" class="text-center text-muted"><?= e(__('No matching ledger records found.')) ?></td></tr>
        <?php else: foreach ($transactions as $t): ?>
          <tr>
            <td class="mono" style="font-size:12px; color:#a5b4fc;"><?= e(receipt_no($t['id'])) ?></td>
            <td><?= e($t['remarks']) ?></td>
            <td><span class="badge badge-neutral"><?= e(__(ucfirst($t['balance_type']))) ?></span></td>
            <td class="mono <?= $t['trx_type'] === '+' ? 'text-accent' : 'text-danger' ?>"><strong><?= e($t['trx_type']) ?><?= money($t['amount']) ?></strong></td>
            <td class="mono text-muted"><?= money($t['charge']) ?></td>
            <td class="mono"><?= money($t['final_balance']) ?></td>
            <td class="text-muted"><?= e(date('M j, Y H:i', strtotime($t['created_at']))) ?></td>
            <td><a href="/dashboard/receipt/<?= (int) $t['id'] ?>" class="btn btn-outline btn-sm"><?= e(__('Receipt')) ?></a></td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
