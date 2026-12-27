<span class="badge badge-pending" style="margin-bottom:10px;">Restricted Area</span>
<h2 style="font-size:1.7rem; margin-bottom:6px;">Admin Console Sign In</h2>
<p class="text-muted" style="margin:0 0 24px;">Operations &amp; treasury access for <?= e(setting('site_domain', 'trustedfundsltd.com')) ?>.</p>

<form action="/admin/login" method="post">
  <?= csrf_field() ?>
  <div class="form-group">
    <label class="form-label">Admin Username or Email</label>
    <input type="text" name="login" required class="form-control" value="<?= e(old('login')) ?>" placeholder="admin">
  </div>
  <div class="form-group">
    <label class="form-label">Password</label>
    <input type="password" name="password" required class="form-control" placeholder="Enter password">
  </div>
  <button type="submit" class="btn btn-dark btn-block btn-lg">Sign In to Console</button>
</form>

<p class="text-center text-muted" style="font-size:13.5px; margin:18px 0 0;">
  <a href="/login" style="text-decoration:underline; font-weight:600;">&larr; Back to Client Sign In</a>
</p>

<?php if (app_config('env') === 'local'): ?>
  <div class="demo-box" style="background:#fffbeb; border-color:#fcd34d; color:#92400e;">
    <strong>Local Test Admin Account</strong><br>
    Username / Email: <code>admin</code> / <code>admin@trustedfundsltd.com</code><br>
    Password: <code>Trusted@2026!</code><br>
    <a href="/login" style="text-decoration:underline; font-weight:600; display:inline-block; margin-top:6px;">&larr; Back to Client Sign In</a>
  </div>
<?php endif; ?>
