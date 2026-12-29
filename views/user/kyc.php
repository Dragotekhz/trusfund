<div class="grid-2" style="align-items:start;">
  <div class="card">
    <div class="panel-header">
      <h3><?= e(__('Simple Verification (KYC)')) ?></h3>
      <?= status_badge($user['identity_verify'], 'kyc') ?>
    </div>
    <p class="text-muted" style="font-size:13.5px; margin:0 0 18px;">
      <?= e(__('No passport or ID number required. Just upload a clear picture, enter your address, and add your phone number to verify your account.')) ?>
    </p>

    <form action="/dashboard/kyc" method="post" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <div class="form-group">
        <label class="form-label" for="kyc-photo-input"><?= e(__('Your Picture')) ?> <span style="color:#f87171;">*</span></label>
        <label for="kyc-photo-input" class="proof-upload-box" id="kyc-dropzone">
          <input id="kyc-photo-input" type="file" name="kyc_photo" accept="image/png,image/jpeg,image/webp" required class="proof-file-input">
          <div id="kyc-empty-state" class="proof-empty-state">
            <div class="proof-upload-icon" aria-hidden="true">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 20a8 8 0 0 1 16 0"/></svg>
            </div>
            <div>
              <strong style="display:block; font-size:13.5px;"><?= e(__('Upload a clear photo')) ?></strong>
              <span class="text-muted" style="font-size:12px;"><?= e(__('PNG, JPG or WEBP · Max 5 MB')) ?></span>
            </div>
          </div>
          <div id="kyc-preview-wrap" class="proof-preview-wrap" hidden>
            <img id="kyc-preview-img" src="" alt="<?= e(__('Photo preview')) ?>" class="proof-preview-img">
            <div class="proof-preview-meta">
              <strong id="kyc-preview-name" style="display:block; font-size:13px; word-break:break-all;"></strong>
              <span class="text-accent" style="font-size:12px; font-weight:600;"><?= e(__('Click to change photo')) ?></span>
            </div>
          </div>
        </label>
      </div>

      <div class="form-group">
        <label class="form-label" for="kyc-phone"><?= e(__('Phone Number')) ?> <span style="color:#f87171;">*</span></label>
        <input id="kyc-phone" type="tel" name="phone" required class="form-control" value="<?= e($user['phone'] ?? '') ?>" placeholder="+33 6 12 34 56 78">
      </div>

      <div class="form-group">
        <label class="form-label" for="kyc-address"><?= e(__('Address')) ?> <span style="color:#f87171;">*</span></label>
        <input id="kyc-address" type="text" name="full_address" required class="form-control" placeholder="<?= e(__('Street, City, Postal Code, Country')) ?>">
      </div>

      <div class="form-group">
        <label class="form-label" for="kyc-notes"><?= e(__('Notes (Optional)')) ?></label>
        <textarea id="kyc-notes" name="notes" class="form-control" style="min-height:70px;" placeholder="<?= e(__('Anything else you would like us to know?')) ?>"></textarea>
      </div>

      <button type="submit" class="btn btn-primary btn-lg btn-block"><?= e(__('Submit Verification')) ?></button>
    </form>
  </div>

  <div class="card">
    <div class="panel-header"><h3><?= e(__('Submission History')) ?></h3></div>
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th><?= e(__('Photo')) ?></th><th><?= e(__('Phone & Address')) ?></th><th><?= e(__('Status')) ?></th><th><?= e(__('Date')) ?></th></tr></thead>
        <tbody>
          <?php if (!$submissions): ?>
            <tr><td colspan="4" class="text-center text-muted"><?= e(__('No KYC submissions yet.')) ?></td></tr>
          <?php else: foreach ($submissions as $s): ?>
            <tr>
              <td>
                <?php if (!empty($s['photo_data'])): ?>
                  <a href="/kyc/photo/<?= (int) $s['id'] ?>" target="_blank" rel="noopener" class="proof-pill-link">
                    <img src="/kyc/photo/<?= (int) $s['id'] ?>" alt="<?= e(__('Photo')) ?>" class="proof-mini-thumb">
                    <span><?= e(__('View')) ?></span>
                  </a>
                <?php else: ?>
                  <span class="text-muted">—</span>
                <?php endif; ?>
              </td>
              <td style="font-size:12.5px;">
                <strong><?= e($s['phone'] ?: $s['document_number']) ?></strong><br>
                <span class="text-muted"><?= e($s['full_address']) ?></span>
                <?php if ($s['feedback']): ?><br><span class="text-muted"><?= e(__('Reviewer')) ?>: <?= e($s['feedback']) ?></span><?php endif; ?>
              </td>
              <td><?= status_badge($s['status'], 'kyc') ?></td>
              <td class="text-muted"><?= e(time_ago($s['created_at'])) ?></td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
