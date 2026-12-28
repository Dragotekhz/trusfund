<div class="card" style="max-width:780px;">
  <h3 style="margin-bottom:18px;">Platform Brand &amp; Operating Settings</h3>
  <form action="/admin/settings" method="post">
    <?= csrf_field() ?>
    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Platform Name</label>
        <input type="text" name="site_title" required class="form-control" value="<?= e($settings['site_title']) ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Primary Domain</label>
        <input type="text" name="site_domain" required class="form-control" value="<?= e($settings['site_domain']) ?>">
      </div>
    </div>
    <div class="form-group">
      <label class="form-label">Platform Tagline</label>
      <input type="text" name="tagline" class="form-control" value="<?= e($settings['tagline']) ?>">
    </div>
    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Support Email</label>
        <input type="email" name="support_email" required class="form-control" value="<?= e($settings['support_email']) ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Support Phone</label>
        <input type="text" name="support_phone" class="form-control" value="<?= e($settings['support_phone']) ?>">
      </div>
    </div>
    <div class="form-group">
      <label class="form-label">Registered Office Address</label>
      <input type="text" name="office_address" class="form-control" value="<?= e($settings['office_address']) ?>">
    </div>
    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Currency Code</label>
        <input type="text" name="currency" class="form-control" value="<?= e($settings['currency']) ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Currency Symbol</label>
        <input type="text" name="currency_symbol" class="form-control" value="<?= e($settings['currency_symbol']) ?>">
      </div>
    </div>
    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Min Transfer (USD)</label>
        <input type="number" step="0.01" name="min_transfer" class="form-control mono" value="<?= e($settings['min_transfer']) ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Max Transfer (USD)</label>
        <input type="number" step="0.01" name="max_transfer" class="form-control mono" value="<?= e($settings['max_transfer']) ?>">
      </div>
    </div>
    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Transfer Fee (%)</label>
        <input type="number" step="0.01" name="transfer_charge" class="form-control mono" value="<?= e($settings['transfer_charge']) ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Joining Bonus (USD)</label>
        <input type="number" step="0.01" name="joining_bonus" class="form-control mono" value="<?= e($settings['joining_bonus']) ?>">
      </div>
    </div>
    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Payout Days</label>
        <input type="text" name="payout_days" class="form-control" value="<?= e($settings['payout_days']) ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Default Site Language</label>
        <select name="default_lang" class="form-control">
          <option value="auto" <?= ($settings['default_lang'] ?? 'auto') === 'auto' ? 'selected' : '' ?>>Auto-detect Browser Language (Fallback: EN)</option>
          <?php foreach (available_languages() as $code => $langInfo): ?>
            <option value="<?= e($code) ?>" <?= ($settings['default_lang'] ?? 'auto') === $code ? 'selected' : '' ?>>
              <?= e($langInfo['native']) ?> (<?= e($langInfo['name']) ?>)
            </option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
    <div style="display:flex; gap:20px; flex-wrap:wrap; margin-bottom:20px; font-size:14px;">
      <label><input type="checkbox" name="joining_bonus_enabled" value="1" <?= (int) $settings['joining_bonus_enabled'] === 1 ? 'checked' : '' ?>> Enable Joining Bonus</label>
      <label><input type="checkbox" name="investment_commission" value="1" <?= (int) $settings['investment_commission'] === 1 ? 'checked' : '' ?>> Strategy Referral Commissions</label>
      <label><input type="checkbox" name="registration_enabled" value="1" <?= (int) $settings['registration_enabled'] === 1 ? 'checked' : '' ?>> Allow New Registrations</label>
    </div>
    <button type="submit" class="btn btn-primary btn-lg">Save Platform Settings</button>
  </form>
</div>
