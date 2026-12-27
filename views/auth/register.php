<h2 style="font-size:1.7rem; margin-bottom:6px;">Create Your Account</h2>
<p class="text-muted" style="margin:0 0 22px;">Join <?= e(setting('site_title', 'TrustedFundsLtd')) ?> in under a minute.</p>

<form action="/register" method="post">
  <?= csrf_field() ?>
  <div class="form-row">
    <div class="form-group">
      <label class="form-label">First Name</label>
      <input type="text" name="firstname" required class="form-control" value="<?= e(old('firstname')) ?>" placeholder="Jordan">
    </div>
    <div class="form-group">
      <label class="form-label">Last Name</label>
      <input type="text" name="lastname" required class="form-control" value="<?= e(old('lastname')) ?>" placeholder="Blake">
    </div>
  </div>
  <div class="form-row">
    <div class="form-group">
      <label class="form-label">Username</label>
      <input type="text" name="username" required class="form-control" value="<?= e(old('username')) ?>" placeholder="jordan_b">
    </div>
    <div class="form-group">
      <label class="form-label">Country</label>
      <input type="text" name="country" class="form-control" value="<?= e(old('country', 'United Kingdom')) ?>">
    </div>
  </div>
  <div class="form-group">
    <label class="form-label">Email Address</label>
    <input type="email" name="email" required class="form-control" value="<?= e(old('email')) ?>" placeholder="jordan@example.com">
  </div>
  <div class="form-row">
    <div class="form-group">
      <label class="form-label">Password</label>
      <input type="password" name="password" required minlength="8" class="form-control" placeholder="Min. 8 characters">
    </div>
    <div class="form-group">
      <label class="form-label">Confirm Password</label>
      <input type="password" name="password_confirmation" required minlength="8" class="form-control" placeholder="Repeat password">
    </div>
  </div>
  <div class="form-group">
    <label class="form-label">Referral Code (Optional)</label>
    <input type="text" name="referral" class="form-control" value="<?= e($ref ?? old('referral')) ?>" placeholder="Sponsor username">
  </div>
  <button type="submit" class="btn btn-primary btn-block btn-lg">Create Free Account</button>
</form>

<p class="text-center text-muted" style="font-size:14px; margin:18px 0 0;">
  Already registered? <a href="/login" class="text-accent"><strong>Sign in here</strong></a>
</p>
