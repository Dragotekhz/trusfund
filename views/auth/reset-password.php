<h2 style="font-size:1.7rem; margin-bottom:6px;">Choose a New Password</h2>
<p class="text-muted" style="margin:0 0 22px;">Enter your new password below for <strong><?= e($email) ?></strong>.</p>

<form action="/reset-password" method="post">
  <?= csrf_field() ?>
  <input type="hidden" name="token" value="<?= e($token) ?>">
  <div class="form-group">
    <label class="form-label">New Password</label>
    <input type="password" name="password" required minlength="8" class="form-control" placeholder="Min. 8 characters">
  </div>
  <div class="form-group">
    <label class="form-label">Confirm Password</label>
    <input type="password" name="password_confirmation" required minlength="8" class="form-control" placeholder="Repeat password">
  </div>
  <button type="submit" class="btn btn-primary btn-block btn-lg">Update Password</button>
</form>
