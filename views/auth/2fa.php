<span class="badge badge-info" style="margin-bottom:10px;"><?= e(__('Two-Factor Security')) ?></span>
<h2 style="font-size:1.7rem; margin-bottom:6px;"><?= e(__('Verify 2FA Code')) ?></h2>
<p class="text-muted" style="margin:0 0 22px;"><?= e(__('Enter the 6-digit code from Google Authenticator or Authy to unlock your Command Center.')) ?></p>

<form action="/2fa-verify" method="post">
  <?= csrf_field() ?>
  <div class="form-group">
    <label class="form-label"><?= e(__('6-Digit Authenticator Code')) ?></label>
    <input type="text" name="code" required pattern="\d{6}" maxlength="6" autofocus class="form-control mono" style="font-size:22px; text-align:center; letter-spacing:0.25em;" placeholder="000000">
  </div>
  <button type="submit" class="btn btn-primary btn-block btn-lg"><?= e(__('Verify & Continue')) ?></button>
</form>

<p class="text-center text-muted" style="font-size:13.5px; margin:18px 0 0;">
  <a href="/logout" style="text-decoration:underline;"><?= e(__('Cancel & Sign Out')) ?></a>
</p>
