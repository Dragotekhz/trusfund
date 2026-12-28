<h2 style="font-size:1.7rem; margin-bottom:6px;"><?= e(__('Create Your Account')) ?></h2>
<p class="text-muted" style="margin:0 0 22px;"><?= e(__('Join')) ?> <?= e(setting('site_title', 'TrustedFundsLtd')) ?> <?= e(__('in under a minute.')) ?></p>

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
    <input type="text" name="referral" class="form-control" value="<?= e($ref ?? old('referral')) ?>" placeholder="<?= e(__('Sponsor username')) ?>">
  </div>
  <button type="submit" class="btn btn-primary btn-block btn-lg"><?= e(__('Create Free Account')) ?></button>
</form>

<p class="text-center text-muted" style="font-size:14px; margin:18px 0 0;">
  <?= e(__('Already registered?')) ?> <a href="/login" class="text-accent"><strong><?= e(__('Sign in here')) ?></strong></a>
</p>
