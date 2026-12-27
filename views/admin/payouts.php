<div class="card">
  <div class="panel-header"><h3>Payout Requests</h3></div>
  <div class="table-wrap">
    <table class="data-table">
      <thead><tr><th>Ref ID</th><th>Client</th><th>Method &amp; Destination</th><th>Gross</th><th>Net</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
        <?php if (!$payouts): ?>
          <tr><td colspan="7" class="text-center text-muted">No payout requests found.</td></tr>
        <?php else: foreach ($payouts as $p): ?>
          <tr>
            <td class="mono" style="font-size:12px;"><?= e($p['trx_id']) ?></td>
            <td><strong>@<?= e($p['username']) ?></strong><br><span class="text-muted" style="font-size:11.5px;"><?= e(ucfirst($p['wallet_type'])) ?> wallet</span></td>
            <td><strong><?= e($p['method_name']) ?></strong><br><span class="mono text-muted" style="font-size:11.5px;"><?= e($p['destination']) ?></span></td>
            <td class="mono"><?= money($p['amount']) ?></td>
            <td class="mono text-accent"><strong><?= money($p['net_amount']) ?></strong></td>
            <td><?= status_badge($p['status'], 'payout') ?></td>
            <td>
              <?php if ((int) $p['status'] === 1): ?>
                <form action="/admin/payouts/<?= (int) $p['id'] ?>/action" method="post" class="inline-form">
                  <?= csrf_field() ?>
                  <input type="text" name="feedback" placeholder="Note" class="form-control" style="padding:5px 8px; width:110px; font-size:12px;">
                  <button type="submit" name="action" value="approve" class="btn btn-primary btn-sm">Approve</button>
                  <button type="submit" name="action" value="reject" class="btn btn-danger btn-sm">Reject &amp; Refund</button>
                </form>
              <?php else: ?>
                <span class="text-muted" style="font-size:12px;">Processed</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
