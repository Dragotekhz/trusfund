<div class="grid-2" style="align-items:start;">
  <div class="card">
    <h3 style="margin-bottom:16px;"><?= e(__('Profile & Payout Wallets')) ?></h3>
    <form action="/dashboard/settings/profile" method="post">
      <?= csrf_field() ?>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label"><?= e(__('First Name')) ?></label>
          <input type="text" name="firstname" required class="form-control" value="<?= e($user['firstname']) ?>">
        </div>
        <div class="form-group">
          <label class="form-label"><?= e(__('Last Name')) ?></label>
          <input type="text" name="lastname" required class="form-control" value="<?= e($user['lastname']) ?>">
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label"><?= e(__('Phone')) ?></label>
          <input type="text" name="phone" class="form-control" value="<?= e($user['phone']) ?>">
        </div>
        <div class="form-group">
          <label class="form-label"><?= e(__('Country')) ?></label>
          <input type="text" name="country" class="form-control" value="<?= e($user['country']) ?>">
        </div>
      </div>
      <div class="form-group">
        <label class="form-label"><?= e(__('Saved USDT (TRC20) Address')) ?></label>
        <input type="text" name="wallet_trc20" class="form-control mono" value="<?= e($user['wallet_trc20']) ?>">
      </div>
      <div class="form-group">
        <label class="form-label"><?= e(__('Saved Bitcoin (BTC) Address')) ?></label>
        <input type="text" name="wallet_btc" class="form-control mono" value="<?= e($user['wallet_btc']) ?>">
      </div>
      <div class="form-group">
        <label class="form-label"><?= e(__('Saved Ethereum (ETH) Address')) ?></label>
        <input type="text" name="wallet_eth" class="form-control mono" value="<?= e($user['wallet_eth']) ?>">
      </div>
      <button type="submit" class="btn btn-primary"><?= e(__('Save Profile Changes')) ?></button>
    </form>
  </div>

  <div class="card">
    <h3 style="margin-bottom:16px;"><?= e(__('Security & Password')) ?></h3>
    <form action="/dashboard/settings/password" method="post">
      <?= csrf_field() ?>
      <div class="form-group">
        <label class="form-label"><?= e(__('Current Password')) ?></label>
        <input type="password" name="current_password" required class="form-control">
      </div>
      <div class="form-group">
        <label class="form-label"><?= e(__('New Password')) ?></label>
        <input type="password" name="new_password" required minlength="8" class="form-control">
      </div>
      <div class="form-group">
        <label class="form-label"><?= e(__('Confirm New Password')) ?></label>
        <input type="password" name="new_password_confirmation" required minlength="8" class="form-control">
      </div>
      <button type="submit" class="btn btn-dark"><?= e(__('Update Password')) ?></button>
    </form>
  </div>
</div>
