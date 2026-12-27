<div class="grid-2" style="align-items:start;">
  <div class="card">
    <div class="panel-header">
      <h3>Submit Verification (KYC)</h3>
      <?= status_badge($user['identity_verify'], 'kyc') ?>
    </div>
    <p class="text-muted" style="font-size:13.5px; margin:0 0 18px;">Complete identity and residential address verification to unlock institutional withdrawal tiers.</p>

    <form action="/dashboard/kyc" method="post">
      <?= csrf_field() ?>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Verification Type</label>
          <select name="kyc_type" class="form-control">
            <option value="identity">Identity Verification</option>
            <option value="address">Address Verification</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Document Type</label>
          <select name="document_type" class="form-control">
            <option value="Passport">International Passport</option>
            <option value="National ID">National ID Card</option>
            <option value="Driver License">Driver's License</option>
            <option value="Utility Bill">Utility Bill / Bank Statement</option>
          </select>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Document Number</label>
        <input type="text" name="document_number" required class="form-control mono" placeholder="e.g. P-UK-1234567">
      </div>
      <div class="form-group">
        <label class="form-label">Full Residential Address</label>
        <input type="text" name="full_address" required class="form-control" placeholder="Street, City, Postal Code, Country">
      </div>
      <div class="form-group">
        <label class="form-label">Notes / Document Reference</label>
        <textarea name="notes" class="form-control" placeholder="Provide any verification notes for the compliance reviewer."></textarea>
      </div>
      <button type="submit" class="btn btn-primary btn-lg btn-block">Submit for Compliance Review</button>
    </form>
  </div>

  <div class="card">
    <div class="panel-header"><h3>Submission History</h3></div>
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th>Type</th><th>Document</th><th>Status</th><th>Date</th></tr></thead>
        <tbody>
          <?php if (!$submissions): ?>
            <tr><td colspan="4" class="text-center text-muted">No KYC submissions yet.</td></tr>
          <?php else: foreach ($submissions as $s): ?>
            <tr>
              <td><?= e(ucfirst($s['kyc_type'])) ?></td>
              <td><strong><?= e($s['document_type']) ?></strong><br><span class="mono text-muted" style="font-size:12px;"><?= e($s['document_number']) ?></span><?php if ($s['feedback']): ?><br><span class="text-muted" style="font-size:12px;">Reviewer: <?= e($s['feedback']) ?></span><?php endif; ?></td>
              <td><?= status_badge($s['status'], 'kyc') ?></td>
              <td class="text-muted"><?= e(time_ago($s['created_at'])) ?></td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
