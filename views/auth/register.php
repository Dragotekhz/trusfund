<h2 style="font-size:1.7rem; margin-bottom:6px;"><?= e(__('Create Your Account')) ?></h2>
<p class="text-muted" style="margin:0 0 22px;"><?= e(__('Join')) ?> <?= e(setting('site_title', 'TrustedFundsLtd')) ?> <?= e(__('in under a minute.')) ?></p>
<?php if ($loggedUser = current_user()): ?>
  <div class="alert alert-info" style="font-size:13px; margin-bottom:16px;">
    You are currently signed in as <strong>@<?= e($loggedUser['username']) ?></strong>.
    Registering below will switch to the new account, or <a href="/logout" style="text-decoration:underline; font-weight:700;">sign out first</a>.
  </div>
<?php endif; ?>

<form action="/register" method="post">
  <?= csrf_field() ?>
  <div class="form-row">
    <div class="form-group">
      <label class="form-label"><?= e(__('First Name')) ?></label>
      <input type="text" name="firstname" required class="form-control" value="<?= e(old('firstname')) ?>" placeholder="Jordan">
    </div>
    <div class="form-group">
      <label class="form-label"><?= e(__('Last Name')) ?></label>
      <input type="text" name="lastname" required class="form-control" value="<?= e(old('lastname')) ?>" placeholder="Blake">
    </div>
  </div>
  <div class="form-row">
    <div class="form-group">
      <label class="form-label"><?= e(__('Username')) ?></label>
      <input type="text" name="username" required class="form-control" value="<?= e(old('username')) ?>" placeholder="jordan_b">
    </div>
    <div class="form-group">
      <label class="form-label"><?= e(__('Country')) ?></label>
      <input type="text" name="country" class="form-control" value="<?= e(old('country', 'France')) ?>">
    </div>
  </div>
  <div class="form-group">
    <label class="form-label"><?= e(__('Email Address')) ?></label>
    <input type="email" name="email" required class="form-control" value="<?= e(old('email')) ?>" placeholder="jordan@example.com">
  </div>
  <div class="form-row">
    <div class="form-group">
      <label class="form-label"><?= e(__('Password')) ?></label>
      <input type="password" name="password" required minlength="8" class="form-control" placeholder="<?= e(__('Min. 8 characters')) ?>">
    </div>
    <div class="form-group">
      <label class="form-label"><?= e(__('Confirm Password')) ?></label>
      <input type="password" name="password_confirmation" required minlength="8" class="form-control" placeholder="<?= e(__('Repeat password')) ?>">
    </div>
  </div>
  <div class="form-group">
    <label class="form-label"><?= e(__('Referral Code (Optional)')) ?></label>
    <?php
      $prefillRef = (string) ($ref ?? old('referral'));
      $hasAutoRef = $prefillRef !== '';
    ?>
    <input
      type="text"
      name="referral"
      class="form-control"
      value="<?= e($prefillRef) ?>"
      placeholder="<?= e(__('Enter sponsor username if you have one')) ?>"
      <?= !empty($sponsor) ? 'readonly style="opacity:0.9; border-color:var(--accent);"' : '' ?>>
    <?php if (!empty($sponsor)): ?>
      <div style="margin-top:6px; font-size:12.5px; color:#059669; font-weight:600;">
        &#10003; <?= e(__('Referred by')) ?> @<?= e($sponsor['username']) ?> — <?= e(__('applied automatically')) ?>
      </div>
    <?php elseif ($hasAutoRef): ?>
      <div style="margin-top:6px; font-size:12px; color:var(--text-muted);">
        <?= e(__('Referral code pre-filled from your invite link.')) ?>
      </div>
    <?php else: ?>
      <div style="margin-top:6px; font-size:12px; color:var(--text-muted);">
        <?= e(__('Leave blank if you joined directly, or enter the username of the person who referred you.')) ?>
      </div>
    <?php endif; ?>
  </div>
  <button type="submit" class="btn btn-primary btn-block btn-lg"><?= e(__('Create Free Account')) ?></button>
</form>

<p class="text-center text-muted" style="font-size:14px; margin:18px 0 0;">
  <?= e(__('Already registered?')) ?> <a href="/login" class="text-accent"><strong><?= e(__('Sign in here')) ?></strong></a>
</p>
