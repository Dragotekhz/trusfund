<div class="card">
  <div class="panel-header">
    <h3>Client Accounts (<?= count($users) ?>)</h3>
    <form method="get" action="/admin/users" class="inline-form">
      <input type="text" name="q" value="<?= e($search) ?>" placeholder="Search name, email, username..." class="form-control" style="padding:7px 12px; width:240px;">
      <button type="submit" class="btn btn-dark btn-sm">Search</button>
    </form>
  </div>
  <div class="table-wrap">
    <table class="data-table">
      <thead><tr><th>Client</th><th>Deposit Wallet</th><th>Yield Wallet</th><th>Allocated</th><th>KYC</th><th>Status</th><th>Manage</th></tr></thead>
      <tbody>
        <?php foreach ($users as $u): ?>
          <tr>
            <td><strong><?= e($u['firstname'] . ' ' . $u['lastname']) ?></strong><br><span class="text-muted" style="font-size:12px;">@<?= e($u['username']) ?> &middot; <?= e($u['email']) ?></span></td>
            <td class="mono"><?= money($u['balance']) ?></td>
            <td class="mono text-accent"><?= money($u['interest_balance']) ?></td>
            <td class="mono"><?= money($u['total_invest']) ?></td>
            <td><?= status_badge($u['identity_verify'], 'kyc') ?></td>
            <td><?= status_badge($u['status'], 'user') ?></td>
            <td>
              <form action="/admin/users/<?= (int) $u['id'] ?>/balance" method="post" class="inline-form" style="flex-wrap:wrap;">
                <?= csrf_field() ?>
                <select name="wallet_type" class="form-control" style="padding:5px 8px; width:88px; font-size:12px;">
                  <option value="deposit">Deposit</option>
                  <option value="yield">Yield</option>
                </select>
                <input type="number" step="0.01" name="amount" required placeholder="Amt" class="form-control mono" style="padding:5px 8px; width:82px; font-size:12px;">
                <button type="submit" name="direction" value="credit" class="btn btn-primary btn-sm">+</button>
                <button type="submit" name="direction" value="debit" class="btn btn-danger btn-sm">-</button>
              </form>
              <form action="/admin/users/<?= (int) $u['id'] ?>/toggle" method="post" class="inline-form" style="margin-left:4px;">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-outline btn-sm"><?= (int) $u['status'] === 1 ? 'Suspend' : 'Activate' ?></button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
