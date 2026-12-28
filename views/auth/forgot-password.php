<h2 style="font-size:1.7rem; margin-bottom:6px;"><?= e(__('Reset Password')) ?></h2>
<p class="text-muted" style="margin:0 0 22px;"><?= e(__('Enter your registered email address and we will send you a password reset link.')) ?></p>

<form action="/forgot-password" method="post">
  <?= csrf_field() ?>
  <div class="form-group">
    <label class="form-label"><?= e(__('Email Address')) ?></label>
    <input type="email" name="email" required class="form-control" value="<?= e(old('email')) ?>" placeholder="you@domain.com">
  </div>
  <button type="submit" class="btn btn-primary btn-block btn-lg"><?= e(__('Send Reset Link')) ?></button>
</form>

<p class="text-center text-muted" style="font-size:14px; margin:18px 0 0;">
  <a href="/login" class="text-accent"><strong>&larr; <?= e(__('Back to Sign In')) ?></strong></a>
</p>
