<div class="card">
  <div class="panel-header"><h3>Deposit Requests</h3></div>
  <div class="table-wrap">
    <table class="data-table">
      <thead><tr><th>Ref ID</th><th>Client</th><th>Rail</th><th>Amount</th><th>Proof</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
        <?php if (!$deposits): ?>
          <tr><td colspan="7" class="text-center text-muted">No deposits found.</td></tr>
        <?php else: foreach ($deposits as $d): ?>
          <tr>
            <td class="mono" style="font-size:12px;"><?= e($d['trx_id']) ?></td>
            <td><strong>@<?= e($d['username']) ?></strong><br><span class="text-muted" style="font-size:11.5px;"><?= e(time_ago($d['created_at'])) ?></span></td>
            <td><?= e($d['gateway_name']) ?></td>
            <td class="mono"><strong><?= money($d['amount']) ?></strong></td>
            <td style="font-size:12.5px; max-width:240px;">
              <?= e($d['proof_note']) ?>
              <?php if (!empty($d['proof_image'])): ?>
                <div style="margin-top:6px;">
                  <a href="/deposits/proof/<?= (int) $d['id'] ?>" target="_blank" rel="noopener" style="display:inline-flex; align-items:center; gap:6px; padding:4px 8px; border-radius:8px; border:1px solid rgba(148,163,184,0.28); background:rgba(15,23,42,0.04); font-size:11.5px; font-weight:600;">
                    <img src="/deposits/proof/<?= (int) $d['id'] ?>" alt="Proof" style="width:26px; height:26px; object-fit:cover; border-radius:4px;">
                    <span>View Screenshot</span>
                  </a>
                </div>
              <?php endif; ?>
              <?php if ($d['feedback']): ?><br><span class="text-muted"><?= e($d['feedback']) ?></span><?php endif; ?>
            </td>
            <td><?= status_badge($d['status'], 'fund') ?></td>
            <td>
              <?php if ((int) $d['status'] === 1): ?>
                <form action="/admin/deposits/<?= (int) $d['id'] ?>/action" method="post" class="inline-form">
                  <?= csrf_field() ?>
                  <input type="text" name="feedback" placeholder="Note" class="form-control" style="padding:5px 8px; width:110px; font-size:12px;">
                  <button type="submit" name="action" value="approve" class="btn btn-primary btn-sm">Approve</button>
                  <button type="submit" name="action" value="reject" class="btn btn-danger btn-sm">Reject</button>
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
