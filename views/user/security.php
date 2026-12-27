<div class="grid-2" style="align-items:start;">
  <div class="card">
    <div class="panel-header">
      <h3 style="color:#fff;">Two-Factor Authentication (2FA)</h3>
      <span class="badge <?= (int) $user['two_fa'] === 1 ? 'badge-success' : 'badge-neutral' ?>">
        <?= (int) $user['two_fa'] === 1 ? 'Enabled' : 'Disabled' ?>
      </span>
    </div>
    <p class="text-muted" style="font-size:14px;">
      Protect your <?= e(setting('site_title', 'TrustedFundsLtd')) ?> Command Center with time-based 6-digit verification codes (compatible with Google Authenticator, Authy, and 1Password).
    </p>

    <?php if ((int) $user['two_fa'] === 1): ?>
      <form action="/dashboard/security/disable" method="post" style="margin-top:18px;">
        <?= csrf_field() ?>
        <div class="form-group">
          <label class="form-label">Enter Current 6-Digit Code to Disable</label>
          <input type="text" name="code" required pattern="\d{6}" maxlength="6" class="form-control mono" placeholder="000000">
        </div>
        <button type="submit" class="btn btn-danger">Disable 2FA</button>
      </form>
    <?php else: ?>
      <div style="margin:18px 0; padding:16px; border-radius:14px; background:rgba(255,255,255,0.04); border:1px solid rgba(148,163,184,0.18);">
        <div style="font-size:12px; color:#94a3b8; margin-bottom:6px; text-transform:uppercase; letter-spacing:0.06em;">Manual Setup Key (TOTP)</div>
        <div class="copy-box">
          <input id="totp-secret" type="text" readonly value="<?= e($pendingSecret) ?>">
          <button type="button" class="btn btn-primary btn-sm" data-copy-target="#totp-secret">Copy</button>
        </div>
        <div class="text-muted" style="font-size:12px; margin-top:8px;">
          Add this key in your Authenticator app under <strong>TrustedFundsLtd (<?= e($user['email']) ?>)</strong>.
        </div>
      </div>

      <form action="/dashboard/security/enable" method="post">
        <?= csrf_field() ?>
        <div class="form-group">
          <label class="form-label">Enter 6-Digit Code from App to Activate</label>
          <input type="text" name="code" required pattern="\d{6}" maxlength="6" class="form-control mono" placeholder="123456">
        </div>
        <button type="submit" class="btn btn-primary">Enable 2FA Protection</button>
      </form>
    <?php endif; ?>
  </div>

  <div class="card">
    <h3 style="color:#fff; margin-bottom:12px;">Account Security Checklist</h3>
    <ul style="padding-left:18px; color:#cbd5e1; display:grid; gap:10px; margin:0;">
      <li>Bcrypt password hashing &amp; CSRF token protection on every request</li>
      <li>Identity verification (KYC): <?= status_badge($user['identity_verify'], 'kyc') ?></li>
      <li>2FA Login Gate: <?= (int) $user['two_fa'] === 1 ? '<span class="badge badge-success">Active</span>' : '<span class="badge badge-pending">Recommended</span>' ?></li>
      <li>Last sign-in: <span class="mono"><?= e($user['last_login'] ?: 'Current session') ?></span></li>
    </ul>
  </div>
</div>
