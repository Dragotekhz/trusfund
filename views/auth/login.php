<h2 style="font-size:1.7rem; margin-bottom:6px;"><?= e(__('Client Sign In')) ?></h2>
<p class="text-muted" style="margin:0 0 24px;"><?= e(__('Access your')) ?> <?= e(setting('site_title', 'TrustedFundsLtd')) ?> <?= e(__('portfolio workspace.')) ?></p>

<form action="/login" method="post">
  <?= csrf_field() ?>
  <div class="form-group">
    <label class="form-label"><?= e(__('Email or Username')) ?></label>
    <input type="text" name="login" required class="form-control" value="<?= e(old('login')) ?>" placeholder="demo@trustedfundsltd.com">
  </div>
  <div class="form-group">
    <label class="form-label"><?= e(__('Password')) ?></label>
    <input type="password" name="password" required class="form-control" placeholder="<?= e(__('Enter password')) ?>">
  </div>
  <div style="text-align:right; margin:-8px 0 14px; font-size:13px;">
    <a href="/forgot-password" class="text-accent"><?= e(__('Forgot password?')) ?></a>
  </div>
  <button type="submit" class="btn btn-primary btn-block btn-lg" style="margin-top:8px;"><?= e(__('Sign In')) ?></button>
</form>

<p class="text-center text-muted" style="font-size:14px; margin:20px 0 0;">
  <?= e(__('New to')) ?> <?= e(setting('site_domain', 'trustedfundsltd.com')) ?>? <a href="/register" class="text-accent"><strong><?= e(__('Create an account')) ?></strong></a>
</p>

<?php if (app_config('env') === 'local'): ?>
  <div class="demo-box">
    <strong>Local Test Client Account</strong><br>
    Email: <code>demo@trustedfundsltd.com</code><br>
    Password: <code>Trusted@2026!</code>
  </div>
<?php endif; ?>
