<div class="grid-2" style="align-items:start;">
  <div class="card">
    <div class="panel-header">
      <h3><?= e(__('Submit Verification (KYC)')) ?></h3>
      <?= status_badge($user['identity_verify'], 'kyc') ?>
    </div>
    <p class="text-muted" style="font-size:13.5px; margin:0 0 18px;"><?= e(__('Complete identity and residential address verification to unlock institutional withdrawal tiers.')) ?></p>

    <form action="/dashboard/kyc" method="post">
      <?= csrf_field() ?>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label"><?= e(__('Verification Type')) ?></label>
          <select name="kyc_type" class="form-control">
            <option value="identity"><?= e(__('Identity Verification')) ?></option>
            <option value="address"><?= e(__('Address Verification')) ?></option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label"><?= e(__('Document Type')) ?></label>
          <select name="document_type" class="form-control">
            <option value="Passport"><?= e(__('International Passport')) ?></option>
            <option value="National ID"><?= e(__('National ID Card')) ?></option>
            <option value="Driver License"><?= e(__("Driver's License")) ?></option>
            <option value="Utility Bill"><?= e(__('Utility Bill / Proof of Residence')) ?></option>
          </select>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label"><?= e(__('Document Number')) ?></label>
        <input type="text" name="document_number" required class="form-control mono" placeholder="e.g. P-UK-1234567">
      </div>
      <div class="form-group">
        <label class="form-label"><?= e(__('Full Residential Address')) ?></label>
        <input type="text" name="full_address" required class="form-control" placeholder="<?= e(__('Street, City, Postal Code, Country')) ?>">
      </div>
      <div class="form-group">
        <label class="form-label"><?= e(__('Notes / Document Reference')) ?></label>
        <textarea name="notes" class="form-control" placeholder="<?= e(__('Provide any verification notes for the compliance reviewer.')) ?>"></textarea>
      </div>
      <button type="submit" class="btn btn-primary btn-lg btn-block"><?= e(__('Submit for Compliance Review')) ?></button>
    </form>
  </div>

  <div class="card">
    <div class="panel-header"><h3><?= e(__('Submission History')) ?></h3></div>
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th><?= e(__('Type')) ?></th><th><?= e(__('Document')) ?></th><th><?= e(__('Status')) ?></th><th><?= e(__('Date')) ?></th></tr></thead>
        <tbody>
          <?php if (!$submissions): ?>
            <tr><td colspan="4" class="text-center text-muted"><?= e(__('No KYC submissions yet.')) ?></td></tr>
          <?php else: foreach ($submissions as $s): ?>
            <tr>
              <td><?= e(__(ucfirst($s['kyc_type']))) ?></td>
              <td><strong><?= e($s['document_type']) ?></strong><br><span class="mono text-muted" style="font-size:12px;"><?= e($s['document_number']) ?></span><?php if ($s['feedback']): ?><br><span class="text-muted" style="font-size:12px;"><?= e(__('Reviewer')) ?>: <?= e($s['feedback']) ?></span><?php endif; ?></td>
              <td><?= status_badge($s['status'], 'kyc') ?></td>
              <td class="text-muted"><?= e(time_ago($s['created_at'])) ?></td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
