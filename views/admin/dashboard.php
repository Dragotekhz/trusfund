<div class="kpi-grid">
  <div class="kpi-card highlight">
    <div class="kpi-label">Total Active Capital</div>
    <div class="kpi-value mono"><?= money($stats['active_capital']) ?></div>
    <div class="kpi-sub"><?= (int) $stats['active_investments'] ?> active strategy position(s)</div>
  </div>
  <div class="kpi-card">
    <div class="kpi-label">Approved Deposits</div>
    <div class="kpi-value mono text-accent"><?= money($stats['total_deposits']) ?></div>
    <div class="kpi-sub"><?= (int) $stats['pending_deposits'] ?> pending review</div>
  </div>
  <div class="kpi-card">
    <div class="kpi-label">Settled Payouts</div>
    <div class="kpi-value mono"><?= money($stats['total_payouts']) ?></div>
    <div class="kpi-sub"><?= (int) $stats['pending_payouts'] ?> pending approval</div>
  </div>
  <div class="kpi-card">
    <div class="kpi-label">Registered Clients</div>
    <div class="kpi-value mono"><?= (int) $stats['total_users'] ?></div>
    <div class="kpi-sub"><?= (int) $stats['pending_kyc'] ?> KYC &middot; <?= (int) $stats['open_tickets'] ?> open tickets</div>
  </div>
</div>

<div class="grid-2" style="align-items:start;">
  <div class="card">
    <div class="panel-header">
      <h3>Pending Deposit Queue</h3>
      <a href="/admin/deposits" class="btn btn-outline btn-sm">Manage All</a>
    </div>
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th>Client</th><th>Rail</th><th>Amount</th><th>Action</th></tr></thead>
        <tbody>
          <?php if (!$pendingDeposits): ?>
            <tr><td colspan="4" class="text-center text-muted">No pending deposits.</td></tr>
          <?php else: foreach ($pendingDeposits as $d): ?>
            <tr>
              <td><strong>@<?= e($d['username']) ?></strong><br><span class="mono text-muted" style="font-size:11.5px;"><?= e($d['trx_id']) ?></span></td>
              <td><?= e($d['gateway_name']) ?></td>
              <td class="mono"><strong><?= money($d['amount']) ?></strong></td>
              <td>
                <form action="/admin/deposits/<?= (int) $d['id'] ?>/action" method="post" class="inline-form">
                  <?= csrf_field() ?>
                  <button type="submit" name="action" value="approve" class="btn btn-primary btn-sm">Approve</button>
                  <button type="submit" name="action" value="reject" class="btn btn-danger btn-sm">Reject</button>
                </form>
              </td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="card">
    <div class="panel-header">
      <h3>Pending Payout Queue</h3>
      <a href="/admin/payouts" class="btn btn-outline btn-sm">Manage All</a>
    </div>
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th>Client</th><th>Rail</th><th>Net Payout</th><th>Action</th></tr></thead>
        <tbody>
          <?php if (!$pendingPayouts): ?>
            <tr><td colspan="4" class="text-center text-muted">No pending payouts.</td></tr>
          <?php else: foreach ($pendingPayouts as $p): ?>
            <tr>
              <td><strong>@<?= e($p['username']) ?></strong><br><span class="mono text-muted" style="font-size:11.5px;"><?= e($p['trx_id']) ?></span></td>
              <td><?= e($p['method_name']) ?></td>
              <td class="mono text-accent"><strong><?= money($p['net_amount']) ?></strong></td>
              <td>
                <form action="/admin/payouts/<?= (int) $p['id'] ?>/action" method="post" class="inline-form">
                  <?= csrf_field() ?>
                  <button type="submit" name="action" value="approve" class="btn btn-primary btn-sm">Approve</button>
                  <button type="submit" name="action" value="reject" class="btn btn-danger btn-sm">Reject</button>
                </form>
              </td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
