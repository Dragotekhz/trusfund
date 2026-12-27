<div class="card">
  <div class="panel-header"><h3>KYC Verification Submissions</h3></div>
  <div class="table-wrap">
    <table class="data-table">
      <thead><tr><th>Client</th><th>Type &amp; Document</th><th>Address / Notes</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
        <?php if (!$submissions): ?>
          <tr><td colspan="5" class="text-center text-muted">No KYC submissions.</td></tr>
        <?php else: foreach ($submissions as $s): ?>
          <tr>
            <td><strong>@<?= e($s['username']) ?></strong><br><span class="text-muted" style="font-size:12px;"><?= e($s['email']) ?></span></td>
            <td><?= e(ucfirst($s['kyc_type'])) ?> &middot; <strong><?= e($s['document_type']) ?></strong><br><span class="mono text-muted" style="font-size:12px;"><?= e($s['document_number']) ?></span></td>
            <td style="font-size:12.5px; max-width:240px;"><?= e($s['full_address']) ?><?php if ($s['notes']): ?><br><span class="text-muted"><?= e($s['notes']) ?></span><?php endif; ?></td>
            <td><?= status_badge($s['status'], 'kyc') ?></td>
            <td>
              <?php if ((int) $s['status'] === 1): ?>
                <form action="/admin/kyc/<?= (int) $s['id'] ?>/action" method="post" class="inline-form">
                  <?= csrf_field() ?>
                  <input type="text" name="feedback" placeholder="Note" class="form-control" style="padding:5px 8px; width:100px; font-size:12px;">
                  <button type="submit" name="action" value="approve" class="btn btn-primary btn-sm">Approve</button>
                  <button type="submit" name="action" value="reject" class="btn btn-danger btn-sm">Reject</button>
                </form>
              <?php else: ?>
                <span class="text-muted" style="font-size:12px;">Reviewed</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
