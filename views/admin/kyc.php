<div class="card">
  <div class="panel-header"><h3>KYC Verification Submissions</h3></div>
  <div class="table-wrap">
    <table class="data-table">
      <thead><tr><th>Client</th><th>Photo</th><th>Phone &amp; Address</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
        <?php if (!$submissions): ?>
          <tr><td colspan="5" class="text-center text-muted">No KYC submissions.</td></tr>
        <?php else: foreach ($submissions as $s): ?>
          <tr>
            <td><strong>@<?= e($s['username']) ?></strong><br><span class="text-muted" style="font-size:12px;"><?= e($s['email']) ?></span></td>
            <td>
              <?php if (!empty($s['photo_data'])): ?>
                <a href="/kyc/photo/<?= (int) $s['id'] ?>" target="_blank" rel="noopener" style="display:inline-flex; align-items:center; gap:6px; padding:4px 8px; border-radius:8px; border:1px solid rgba(148,163,184,0.28); background:rgba(15,23,42,0.04); font-size:11.5px; font-weight:600;">
                  <img src="/kyc/photo/<?= (int) $s['id'] ?>" alt="KYC Photo" style="width:32px; height:32px; object-fit:cover; border-radius:6px;">
                  <span>View Photo</span>
                </a>
              <?php else: ?>
                <span class="text-muted" style="font-size:12px;"><?= e($s['document_type']) ?></span>
              <?php endif; ?>
            </td>
            <td style="font-size:12.5px; max-width:260px;">
              <strong><?= e($s['phone'] ?: $s['document_number']) ?></strong><br>
              <?= e($s['full_address']) ?>
              <?php if ($s['notes']): ?><br><span class="text-muted"><?= e($s['notes']) ?></span><?php endif; ?>
            </td>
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
