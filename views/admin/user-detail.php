<div class="panel-header" style="margin-bottom:20px;">
  <div>
    <a href="/admin/users" class="text-muted" style="font-size:13px;">&larr; Back to Clients</a>
    <h2 style="margin:4px 0 0;"><?= e($client['firstname'] . ' ' . $client['lastname']) ?> (@<?= e($client['username']) ?>)</h2>
  </div>
  <div style="display:flex; gap:10px; flex-wrap:wrap;">
    <form action="/admin/users/<?= (int) $client['id'] ?>/impersonate" method="post" class="inline-form">
      <?= csrf_field() ?>
      <button type="submit" class="btn btn-primary btn-sm">Login as Client &rarr;</button>
    </form>
    <form action="/admin/users/<?= (int) $client['id'] ?>/toggle" method="post" class="inline-form">
      <?= csrf_field() ?>
      <button type="submit" class="btn btn-outline btn-sm"><?= (int) $client['status'] === 1 ? 'Suspend Account' : 'Activate Account' ?></button>
    </form>
    <form action="/admin/users/<?= (int) $client['id'] ?>/delete" method="post" class="inline-form" onsubmit="return confirm('Permanently delete @<?= e($client['username']) ?> and all their records?');">
      <?= csrf_field() ?>
      <button type="submit" class="btn btn-danger btn-sm">Delete Account</button>
    </form>
  </div>
</div>

<div class="kpi-grid">
  <div class="kpi-card highlight">
    <div class="kpi-label">Deposit Wallet</div>
    <div class="kpi-value mono"><?= money($client['balance']) ?></div>
  </div>
  <div class="kpi-card">
    <div class="kpi-label">Yield Wallet</div>
    <div class="kpi-value mono text-accent"><?= money($client['interest_balance']) ?></div>
  </div>
  <div class="kpi-card">
    <div class="kpi-label">Total Allocated</div>
    <div class="kpi-value mono"><?= money($client['total_invest']) ?></div>
  </div>
  <div class="kpi-card">
    <div class="kpi-label">Total Deposited</div>
    <div class="kpi-value mono"><?= money($client['total_deposit']) ?></div>
  </div>
</div>

<div class="grid-2" style="align-items:start; margin-bottom:24px;">
  <div class="card">
    <h3 style="margin-bottom:14px;">Edit Client Profile</h3>
    <form action="/admin/users/<?= (int) $client['id'] ?>/update" method="post">
      <?= csrf_field() ?>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">First Name</label>
          <input type="text" name="firstname" required class="form-control" value="<?= e($client['firstname']) ?>">
        </div>
        <div class="form-group">
          <label class="form-label">Last Name</label>
          <input type="text" name="lastname" required class="form-control" value="<?= e($client['lastname']) ?>">
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Email</label>
          <input type="email" name="email" required class="form-control" value="<?= e($client['email']) ?>">
        </div>
        <div class="form-group">
          <label class="form-label">Country</label>
          <input type="text" name="country" class="form-control" value="<?= e($client['country']) ?>">
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Identity KYC</label>
          <select name="identity_verify" class="form-control">
            <option value="0" <?= (int) $client['identity_verify'] === 0 ? 'selected' : '' ?>>Not Submitted</option>
            <option value="1" <?= (int) $client['identity_verify'] === 1 ? 'selected' : '' ?>>Pending</option>
            <option value="2" <?= (int) $client['identity_verify'] === 2 ? 'selected' : '' ?>>Verified</option>
            <option value="3" <?= (int) $client['identity_verify'] === 3 ? 'selected' : '' ?>>Rejected</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Reset Password (Optional)</label>
          <input type="password" name="new_password" class="form-control" placeholder="Leave blank to keep">
        </div>
      </div>
      <button type="submit" class="btn btn-primary">Save Client Details</button>
    </form>
  </div>

  <div style="display:grid; gap:18px;">
    <div class="card">
      <h3 style="margin-bottom:12px;">Adjust Wallet Balance</h3>
      <form action="/admin/users/<?= (int) $client['id'] ?>/balance" method="post">
        <?= csrf_field() ?>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Wallet</label>
            <select name="wallet_type" class="form-control">
              <option value="deposit">Wallet Balance</option>
              <option value="main">Main Balance</option>
              <option value="referral">Referral Balance</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Amount (USD)</label>
            <input type="number" step="0.01" min="0.01" name="amount" required class="form-control mono" placeholder="100.00">
          </div>
        </div>
        <div style="display:flex; gap:10px;">
          <button type="submit" name="direction" value="credit" class="btn btn-primary">Credit (+)</button>
          <button type="submit" name="direction" value="debit" class="btn btn-danger">Debit (-)</button>
        </div>
      </form>
    </div>

    <div class="card">
      <h3 style="margin-bottom:12px;">Send Direct Email (Resend)</h3>
      <form action="/admin/users/<?= (int) $client['id'] ?>/email" method="post">
        <?= csrf_field() ?>
        <div class="form-group">
          <label class="form-label">Subject</label>
          <input type="text" name="subject" required class="form-control" placeholder="Important Update on Your Portfolio">
        </div>
        <div class="form-group">
          <label class="form-label">Message</label>
          <textarea name="message" required class="form-control" style="min-height:80px;" placeholder="Write message..."></textarea>
        </div>
        <button type="submit" class="btn btn-dark">Send Branded Email</button>
      </form>
    </div>
  </div>
</div>

<div class="card">
  <div class="panel-header"><h3>Client Transactions &amp; Receipts (<?= count($txns) ?>)</h3></div>
  <div class="table-wrap">
    <table class="data-table">
      <thead><tr><th>Receipt</th><th>Remarks</th><th>Wallet</th><th>Amount</th><th>Balance</th><th>Date</th><th></th></tr></thead>
      <tbody>
        <?php if (!$txns): ?>
          <tr><td colspan="7" class="text-center text-muted">No transactions.</td></tr>
        <?php else: foreach ($txns as $t): ?>
          <tr>
            <td class="mono" style="font-size:12px;"><?= e(receipt_no($t['id'])) ?></td>
            <td><?= e($t['remarks']) ?></td>
            <td><span class="badge badge-neutral"><?= e(ucfirst($t['balance_type'])) ?></span></td>
            <td class="mono <?= $t['trx_type'] === '+' ? 'text-accent' : 'text-danger' ?>"><strong><?= e($t['trx_type']) ?><?= money($t['amount']) ?></strong></td>
            <td class="mono"><?= money($t['final_balance']) ?></td>
            <td class="text-muted"><?= e(time_ago($t['created_at'])) ?></td>
            <td><a href="/admin/receipt/<?= (int) $t['id'] ?>" class="btn btn-outline btn-sm">Receipt</a></td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
