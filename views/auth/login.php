<h2 style="font-size:1.7rem; margin-bottom:6px;">Client Sign In</h2>
<p class="text-muted" style="margin:0 0 24px;">Access your <?= e(setting('site_title', 'TrustedFundsLtd')) ?> portfolio workspace.</p>

<form action="/login" method="post">
  <?= csrf_field() ?>
  <div class="form-group">
    <label class="form-label">Email or Username</label>
    <input type="text" name="login" required class="form-control" value="<?= e(old('login')) ?>" placeholder="demo@trustedfundsltd.com">
  </div>
  <div class="form-group">
    <label class="form-label">Password</label>
    <input type="password" name="password" required class="form-control" placeholder="Enter password">
  </div>
  <div style="text-align:right; margin:-8px 0 14px; font-size:13px;">
    <a href="/forgot-password" class="text-accent">Forgot password?</a>
  </div>
  <button type="submit" class="btn btn-primary btn-block btn-lg" style="margin-top:8px;">Sign In</button>
</form>

<p class="text-center text-muted" style="font-size:14px; margin:20px 0 0;">
  New to <?= e(setting('site_domain', 'trustedfundsltd.com')) ?>? <a href="/register" class="text-accent"><strong>Create an account</strong></a>
</p>
<p class="text-center text-muted" style="font-size:13.5px; margin:10px 0 0;">
  Administrator? <a href="/admin/login" style="text-decoration:underline; font-weight:600;">Admin Console Login &rarr;</a>
</p>

<?php if (app_config('env') === 'local'): ?>
  <div class="demo-box">
    <strong>Local Test Client Account</strong><br>
    Email: <code>demo@trustedfundsltd.com</code><br>
    Password: <code>Trusted@2026!</code><br>
    <a href="/admin/login" style="text-decoration:underline; font-weight:600; display:inline-block; margin-top:6px;">Switch to Admin Console &rarr;</a>
  </div>
<?php endif; ?>
