<h2 style="font-size:1.7rem; margin-bottom:6px;"><?= e(__('Choose a New Password')) ?></h2>
<p class="text-muted" style="margin:0 0 22px;"><?= e(__('Enter your new password below for')) ?> <strong><?= e($email) ?></strong>.</p>

<form action="/reset-password" method="post">
  <?= csrf_field() ?>
  <input type="hidden" name="token" value="<?= e($token) ?>">
  <div class="form-group">
    <label class="form-label"><?= e(__('New Password')) ?></label>
    <input type="password" name="password" required minlength="8" class="form-control" placeholder="<?= e(__('Min. 8 characters')) ?>">
  </div>
  <div class="form-group">
    <label class="form-label"><?= e(__('Confirm Password')) ?></label>
    <input type="password" name="password_confirmation" required minlength="8" class="form-control" placeholder="<?= e(__('Repeat password')) ?>">
  </div>
  <button type="submit" class="btn btn-primary btn-block btn-lg"><?= e(__('Update Password')) ?></button>
</form>
