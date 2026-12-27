<div class="grid-2" style="align-items:start; margin-bottom:24px;">
  <div class="card">
    <h3 style="margin-bottom:6px;">Internal Peer Transfer</h3>
    <p class="text-muted" style="font-size:13.5px; margin:0 0 18px;">Send funds instantly from your Deposit Wallet (<?= money($user['balance']) ?>) to another <?= e(setting('site_title')) ?> member.</p>

    <form action="/dashboard/transfer" method="post">
      <?= csrf_field() ?>
      <div class="form-group">
        <label class="form-label">Recipient Username or Email</label>
        <input type="text" name="recipient" required class="form-control" placeholder="e.g. marcus_c">
      </div>
      <div class="form-group">
        <label class="form-label">Amount (USD)</label>
        <input type="number" step="0.01" name="amount" required min="<?= e(setting('min_transfer')) ?>" max="<?= e(setting('max_transfer')) ?>" class="form-control mono" placeholder="100.00">
        <div class="text-muted" style="font-size:12px; margin-top:5px;">
          Min <?= money(setting('min_transfer')) ?> &middot; Max <?= money(setting('max_transfer')) ?> &middot; Fee: <?= number_format((float) setting('transfer_charge'), 2) ?>%
        </div>
      </div>
      <button type="submit" class="btn btn-primary btn-lg btn-block">Send Instant Transfer</button>
    </form>
  </div>

  <div class="card">
    <h3 style="margin-bottom:14px;">Transfer History</h3>
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th>Ref ID</th><th>Direction</th><th>Counterparty</th><th>Amount</th><th>Date</th></tr></thead>
        <tbody>
          <?php if (!$transfers): ?>
            <tr><td colspan="5" class="text-center text-muted">No peer transfers yet.</td></tr>
          <?php else: foreach ($transfers as $t): $sent = (int) $t['sender_id'] === (int) $user['id']; ?>
            <tr>
              <td class="mono" style="font-size:12px;"><?= e($t['trx_id']) ?></td>
              <td><span class="badge <?= $sent ? 'badge-danger' : 'badge-success' ?>"><?= $sent ? 'Sent' : 'Received' ?></span></td>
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
