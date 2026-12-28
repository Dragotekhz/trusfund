<div class="grid-2" style="align-items:start; margin-bottom:24px;">
  <div class="card">
    <h3 style="margin-bottom:6px;"><?= e(__('Internal Peer Transfer')) ?></h3>
    <p class="text-muted" style="font-size:13.5px; margin:0 0 18px;"><?= e(__('Send funds instantly from your Wallet Balance')) ?> (<?= money($user['balance']) ?>) <?= e(__('to another member.')) ?></p>

    <form action="/dashboard/transfer" method="post">
      <?= csrf_field() ?>
      <div class="form-group">
        <label class="form-label"><?= e(__('Recipient Username or Email')) ?></label>
        <input type="text" name="recipient" required class="form-control" placeholder="e.g. marcus_c">
      </div>
      <div class="form-group">
        <label class="form-label"><?= e(__('Amount (USD)')) ?></label>
        <input type="number" step="0.01" name="amount" required min="<?= e(setting('min_transfer')) ?>" max="<?= e(setting('max_transfer')) ?>" class="form-control mono" placeholder="100.00">
        <div class="text-muted" style="font-size:12px; margin-top:5px;">
          <?= e(__('Min')) ?> <?= money(setting('min_transfer')) ?> &middot; <?= e(__('Max')) ?> <?= money(setting('max_transfer')) ?> &middot; <?= e(__('Fee')) ?>: <?= number_format((float) setting('transfer_charge'), 2) ?>%
        </div>
      </div>
      <button type="submit" class="btn btn-primary btn-lg btn-block"><?= e(__('Send Instant Transfer')) ?></button>
    </form>
  </div>

  <div class="card">
    <h3 style="margin-bottom:14px;"><?= e(__('Transfer History')) ?></h3>
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th><?= e(__('Ref ID')) ?></th><th><?= e(__('Direction')) ?></th><th><?= e(__('Counterparty')) ?></th><th><?= e(__('Amount')) ?></th><th><?= e(__('Date')) ?></th></tr></thead>
        <tbody>
          <?php if (!$transfers): ?>
            <tr><td colspan="5" class="text-center text-muted"><?= e(__('No peer transfers yet.')) ?></td></tr>
          <?php else: foreach ($transfers as $t): $sent = (int) $t['sender_id'] === (int) $user['id']; ?>
            <tr>
              <td class="mono" style="font-size:12px;"><?= e($t['trx_id']) ?></td>
              <td><span class="badge <?= $sent ? 'badge-danger' : 'badge-success' ?>"><?= $sent ? e(__('Sent')) : e(__('Received')) ?></span></td>
              <td>@<?= e($sent ? $t['receiver_username'] : $t['sender_username']) ?></td>
              <td class="mono"><strong><?= money($t['amount']) ?></strong></td>
              <td class="text-muted"><?= e(time_ago($t['created_at'])) ?></td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
